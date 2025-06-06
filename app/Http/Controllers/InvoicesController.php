<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Client;
use App\Models\CompanyAddress;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\ReceiptItem;
use App\Models\ReceiptMedia;
use App\Models\Task;
use App\Services\CurrencyConversionService;
use Barryvdh\DomPDF\PDF;
use App\Traits\ChecksDynamicPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the invoices.
     *
     * @return \Illuminate\Http\Response
     */
    use ChecksDynamicPermissions;
    public function index(Request $request)
    {
        // Debug request data
        Log::info('Request data:', $request->all());
    
        // Get the current user using your custom trait method
        $user = $this->getCurrentUser();  // Assuming getCurrentUser() is available via the trait
        
        if (!$user) {
            abort(403, 'User not found');
        }
    
        // Check if the user is an admin using your custom logic
         $isAdmin = $user->isAdmin(); // Use the proper isAdmin() method
        
        // Start query
        $query = Invoice::with(['client', 'user']);
    
        // If the user is not an admin, filter invoices based on the user's ID
        if (!$isAdmin) {
            Log::info('Non-admin user detected, filtering invoices based on user client_id');
            $query->where('user_id', $user->id);  // Assuming each invoice is associated with a user
        }
    
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            Log::info('Search term detected:', ['term' => $search]);
    
            $query->where(function($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('client', function($subq) use ($search) {
                      $subq->where('client_name', 'like', "%{$search}%");
                  });
            });
    
            // Debug search query
            Log::info('Search query SQL:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);
        } else {
            Log::info('No search term found in request');
        }
    
        // Filter by client
        if ($request->has('client_id') && $request->client_id != '') {
            Log::info('Client filter detected:', ['client_id' => $request->client_id]);
            $query->where('client_id', $request->client_id);
        }
    
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            Log::info('Status filter detected:', ['status' => $request->status]);
            $query->where('status', $request->status);
        }
    
        // Default ordering
        $query->orderBy('date_issued', 'desc');
    
        // Debug final query before pagination
        Log::info('Final query SQL:', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);
    
        $invoices = $query->paginate(10);
        Log::info('Invoices count:', ['count' => $invoices->count(), 'total' => $invoices->total()]);
    
        if ($request->ajax()) {
            Log::info('Returning AJAX response');
            return view('invoices.table', compact('invoices'))->render();
        }
    
        $clients = Client::all();
        
        $bankAccounts = BankAccount::all();
        $companyAddresses = CompanyAddress::all();
        Log::info('Returning full page view');
        return view('invoices.index', compact('invoices', 'clients','bankAccounts','companyAddresses'));
    }
    
    public function create(Request $request)
    {
        $invoiceId = $request->input('id');
        
        // Get the invoice record (optional: with client and address)
        $invoice = Invoice::with(['client.address'])->find($invoiceId);
    
        // Get the latest receipt for the given invoice ID
        $receipt = Receipt::with(['receiptItems', 'client.address', 'receiptMedia'])
            ->where('invoice_id', $invoiceId)
            ->latest('created_at') // get the latest receipt by creation date
            ->first(); // get the latest (or null if none exists)
    
        // Log the latest receipt to see what's being retrieved
        Log::info($receipt);
    
        // Get all clients (for the dropdown)
        $clients = Client::all();
    
        // Get all bank accounts
        $bankAccounts = BankAccount::all();
        $companyAddresses = CompanyAddress::all();
        // Pass the data to the view
        return view('invoices.creation', compact('clients', 'invoice', 'invoiceId', 'receipt', 'bankAccounts','companyAddresses'));
    }
     public function Modalcreate(Request $request)
    {
        $invoiceId = $request->input('id');
        
        // Get the invoice record (optional: with client and address)
        $invoice = Invoice::with(['client.address'])->find($invoiceId);
    
        // Get the latest receipt for the given invoice ID
        $receipt = Receipt::with(['receiptItems', 'client.address', 'receiptMedia'])
            ->where('invoice_id', $invoiceId)
            ->latest('created_at') // get the latest receipt by creation date
            ->first(); // get the latest (or null if none exists)
    
        // Log the latest receipt to see what's being retrieved
        Log::info($receipt);
    
        // Get all clients (for the dropdown)
        $clients = Client::all();
    
        // Get all bank accounts
        $bankAccounts = BankAccount::all();
        $companyAddresses = CompanyAddress::all();
        // Pass the data to the view
        return view('invoices.creation-modal', compact('clients', 'invoice', 'invoiceId', 'receipt', 'bankAccounts','companyAddresses'));
    }
    /**
     * Store a newly created invoice in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invoice_no' => 'required|unique:invoices',
            'date_issued' => 'required|date',
            'client_id' => 'required|exists:client,id',
            'status' => 'required|in:Done,Offset,Revised,Billed,Cancelled',
            'expenses' => 'nullable|numeric|min:0',
            'gross_month' => 'required|in:January,February,March,April,May,June,July,August,September,October,November,December',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $invoice = new Invoice();
        $invoice->invoice_no = $request->invoice_no;
        $invoice->date_issued = $request->date_issued;
        $invoice->client_id = $request->client_id;
        $invoice->status = $request->status;
        $invoice->expenses = $request->expenses ?? 0;
        $invoice->gross_month = $request->gross_month;
        $invoice->user_id = Auth::id();
        $invoice->save();
        
        return response()->json(['success' => true, 'message' => 'Invoice created successfully']);
    }

    /**
     * Display the specified invoice.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
public function show($id)
{
    $invoice = Invoice::with(['client', 'user'])->findOrFail($id);
    $user = auth()->user();

    // Use isAdmin() method for cleaner logic
    if (!$user->isAdmin() && $invoice->user_id !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    if (request()->ajax()) {
        return response()->json($invoice);
    }

    return view('invoices.show', compact('invoice'));
}



    /**
     * Show the form for editing the specified invoice.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        if (request()->ajax()) {
            return response()->json($invoice);
        }
        
        $clients = Client::all();
        return view('invoices.edit', compact('invoice', 'clients'));
    }
public function updateExpenses(Request $request, $id)
{
    try {
        $invoice = Invoice::findOrFail($id);
        $invoice->expenses = $request->expenses ?? 0;
        $invoice->save();

        return response()->json([
            'success' => true,
            'message' => 'Expenses updated successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update expenses',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Update the specified invoice in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'invoice_no' => 'required|unique:invoices,invoice_no,' . $id,
            'date_issued' => 'required|date',
            'client_id' => 'required|exists:clients,id',
            'currency' => 'required|string|max:3',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:Done,Offset,Revised,Billed,Cancelled',
            'expenses' => 'nullable|numeric|min:0',
            'revenue' => 'nullable|numeric|min:0',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $invoice->invoice_no = $request->invoice_no;
        $invoice->date_issued = $request->date_issued;
        $invoice->client_id = $request->client_id;
        $invoice->currency = $request->currency;
        $invoice->amount = $request->amount;
        $invoice->status = $request->status;
        $invoice->expenses = $request->expenses ?? 0;
        $invoice->revenue = $request->revenue ?? 0;
        $invoice->description = $request->description;
        $invoice->save();
        
        return response()->json(['success' => true, 'message' => 'Invoice updated successfully']);
    }

    /**
     * Remove the specified invoice from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();
        
        return response()->json(['success' => true, 'message' => 'Invoice deleted successfully']);
    }
   public function filter(Request $request)
{
    $status = $request->status;
    $user = auth()->user();

    $invoices = Invoice::query()
        ->when(!$user->isAdmin(), function ($query) use ($user) {
            $query->where('user_id', $user->id); // Only invoices created by the user
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->paginate(10); // Adjust pagination as needed

    // Return the filtered table rows and pagination links
    $tableRows = view('invoices.table_rows', compact('invoices'))->render();
    $pagination = $invoices->links();

    return response()->json([
        'tableRows' => $tableRows,
        'pagination' => $pagination
    ]);
}

    public function getDeletedInvoices(Request $request)
    {
        // Get soft-deleted invoices with related client
        $deletedInvoices = Invoice::onlyTrashed()->with('client')->get();
        
        // Return the rendered view as part of the JSON response
        return response()->json([
            'html' => view('invoices.deleted-table', ['deletedInvoices' => $deletedInvoices])->render()
        ]);
    }
    
    public function restore($id)
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $invoice->restore();
    
        return response()->json(['success' => true, 'message' => 'Invoice restored successfully.']);
    }
    public function updateStatus(Request $request, $id)
    {
        // Validate the request data
        $request->validate([
            'status' => 'required|in:Done,Offset,Revised,Billed,Cancelled',
        ]);
    
        // Find the invoice
        $invoice = Invoice::findOrFail($id);
    
        // Update the status
        $invoice->status = $request->status;
        $invoice->save();
    
        return response()->json(['success' => true, 'message' => 'Invoice status updated successfully.']);
    }
    public function filterInvoices(Request $request)
    {
        $query = Invoice::with('client');
        
        if ($request->client_id) {
            $query->where('client_id', $request->client_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_no', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        $invoices = $query->get();
        
        return view('invoices.invoices-table-body', compact('invoices'))->render();
    }
    public function storeReceipt(Request $request)
{
    // Validate the request data
    Log::info('File upload check', [
        'hasFile' => $request->hasFile('receipt_media'),
        'allFiles' => $request->allFiles(),
        'fileCount' => $request->file('receipt_media') ? count($request->file('receipt_media')) : 0
    ]);
    try {
        // Define custom validation messages
        $customMessages = [
            'client_id.required' => 'The client ID is required.',
            'client_id.exists' => 'The selected client does not exist.',
            'invoice_no.required' => 'The invoice number is required.',
            'date_issued.required' => 'The date issued is required.',
            'date_issued.date' => 'The date issued must be a valid date.',
            'currency.required' => 'The currency is required.',
            'currency.max' => 'The currency must be at most 10 characters.',
            'grand_total.required' => 'The grand total is required.',
            'grand_total.numeric' => 'The grand total must be a valid number.',
            'grand_total.min' => 'The grand total must be at least 0.',
            'descriptions.required' => 'The descriptions are required.',
            'descriptions.array' => 'The descriptions must be an array.',
            'descriptions.*.required' => 'Each description is required.',
            'descriptions.*.string' => 'Each description must be a string.',
            'item_currencies.required' => 'The item currencies are required.',
            'item_currencies.*.required' => 'Each item currency is required.',
            'item_currencies.*.string' => 'Each item currency must be a string.',
            'unit_prices.required' => 'The unit prices are required.',
            'unit_prices.*.required' => 'Each unit price is required.',
            'unit_prices.*.numeric' => 'Each unit price must be a number.',
            'units.required' => 'The units are required.',
            'units.*.required' => 'Each unit is required.',
            'units.*.numeric' => 'Each unit must be a number.',
            'rates.required' => 'The rates are required.',
            'rates.*.required' => 'Each rate is required.',
            'rates.*.numeric' => 'Each rate must be a number.',
            'receipt_media.*' => 'Image is too large', // 2MB max
        ];
    
        // Validate the request data - changed from invoice_id to invoice_number
        $validated = $request->validate([
            'client_id' => 'required|exists:client,id',
            'invoice_no' => 'required|string|max:255',
            'date_issued' => 'required|date',
            'trip_reference' => 'nullable|string|max:255',
            'operator' => 'nullable|string|max:255',
            'aircraft_type' => 'nullable|string|max:255',
            'aircraft_registry' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
            'payment_terms' => 'nullable|string',
            'currency' => 'required|string|max:10',
            'grand_total' => 'required|numeric|min:0',
            'descriptions' => 'required|array',
            'descriptions.*' => 'required|string',
            'item_currencies' => 'required|array',
            'item_currencies.*' => 'required|string|max:10',
            'unit_prices' => 'required|array',
            'unit_prices.*' => 'required|numeric|min:0',
            'units' => 'required|array',
            'units.*' => 'required|numeric|min:0',
            'rates' => 'required|array',
            'rates.*' => 'required|numeric|min:0',
            'receipt_media.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048', // 2MB max
            'media_descriptions' => 'nullable|array',
            'media_descriptions.*' => 'nullable|string|max:255',
            'existing_media' => 'nullable|array',
            'existing_media.*' => 'nullable|integer|exists:receipt_media,id',
            'existing_media_desc' => 'nullable|array',
            'existing_media_desc.*' => 'nullable|string|max:255',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'company_address_id' => 'required|exists:company_addresses,id'
        ], $customMessages);
    
    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors(), // Return detailed field errors
        ], 422);
    }


    // Start a database transaction
    DB::beginTransaction();

    try {
        Log::info('Transaction started for receipt creation/update');
        
        // Check if invoice exists, if not create it
        $invoice = Invoice::where('id', $request->invoice_no)->first();
        
        if (!$invoice) {
            // Create new invoice record
            $invoice = new Invoice();
            $invoice->invoice_no = $request->invoice_no; // Use invoice_number as the ID
            $invoice->client_id = $request->client_id;
            $invoice->company_address_id = $request->company_address_id;
            $invoice->date_issued = $request->date_issued;
            $invoice->currency = $request->currency;
            $invoice->amount = $request->grand_total;
            $invoice->expenses = 0; // Default to 0 for new invoices
            $invoice->special_mention = $request->input('special_mention');
$invoice->user_id = Auth::id(); // ← This is the key part
            $invoice->save();
            if (!Auth::check()) {
    return response()->json([
        'success' => false,
        'message' => 'User not authenticated',
    ]);
}

            Log::info('Created new invoice', [
                'invoice_id' => $invoice->id,
                'client_id' => $invoice->client_id
            ]);
        } else {
            // If invoice exists, find all receipt IDs associated with this invoice
            $receiptIds = Receipt::where('invoice_id', $invoice->id)->pluck('id');
            
            // Mark all items for these receipts as inactive
            if (count($receiptIds) > 0) {
                ReceiptItem::whereIn('receipt_id', $receiptIds)
                    ->update(['active_flag' => false]);
                
                Log::info('Marked previous receipt items as inactive', ['invoice_id' => $invoice->id]);
            }
        }
        
        // Get currency converter service
        $currencyService = app(CurrencyConversionService::class);
        
        // Convert grand total to USD for expense tracking
        $currency = $request->currency;
        $grandTotal = $request->grand_total;
        
        // Get the bank account from the request
        $bankAccount = DB::table('bank_accounts')->where('id', $request->bank_account_id)->first();

        if (!$bankAccount) {
            throw new \Exception("Invalid bank account ID: {$request->bank_account_id}");
        }

        // Create new receipt
        $receipt = new Receipt();
        $receipt->invoice_id = $invoice->id; // Use the invoice ID (either existing or newly created)
        $receipt->client_id = $request->client_id;
        $receipt->trip_reference = $request->trip_reference;
        $receipt->operator = $request->operator;
        $receipt->aircraft_type = $request->aircraft_type;
        $receipt->aircraft_registry = $request->aircraft_registry;
        $receipt->remarks = $request->remarks;
        $receipt->payment_terms = $request->payment_terms;
        $receipt->currency = $currency;
        $receipt->grand_total = $grandTotal;
        $receipt->bank_account_id = $bankAccount->id;
        $receipt->save();

        Log::info('Created new receipt', ['receipt_id' => $receipt->id]);
        
        // Calculate the total USD equivalent for expense tracking
        $totalUsdEquivalent = 0;
        
        // Convert grand total to USD
        $grandTotalConversionResult = $currencyService->convert($grandTotal, $currency, 'USD');
        $totalUsdEquivalent = $grandTotalConversionResult['converted_amount'];
        
        // Store the currency conversion record
        $receipt->currencyConversions()->create([
            'from_currency' => $currency,
            'original_amount' => $grandTotal,
            'to_currency' => 'USD',
            'converted_amount' => $totalUsdEquivalent,
            'exchange_rate' => $grandTotalConversionResult['exchange_rate'],
            'converted_at' => now(),
        ]);
        
        Log::info('Currency conversion for grand total', [
            'from_currency' => $currency,
            'amount' => $grandTotal,
            'usd_equivalent' => $totalUsdEquivalent,
            'exchange_rate' => $grandTotalConversionResult['exchange_rate'],
        ]);
    
        // Save receipt items
        for ($i = 0; $i < count($request->descriptions); $i++) {
            $itemCurrency = $request->item_currencies[$i];
            $unitPrice = $request->unit_prices[$i];
            $quantity = $request->units[$i];
            $rate = $request->rates[$i];
            
            $item = new ReceiptItem();
            $item->receipt_id = $receipt->id;
            $item->description = $request->descriptions[$i];
            $item->currency = $itemCurrency;
            $item->unit_price = $unitPrice;
            $item->quantity = $quantity;
            $item->rate = $rate;
            $item->active_flag = true;  // Set new items as active
            
            $item->save();
            
            Log::info('Saved receipt item', [
                'index' => $i, 
                'description' => $item->description,
                'price' => $unitPrice,
                'currency' => $itemCurrency
            ]);
        }
        
        // Handle receipt media files
        if ($request->has('existing_media') && is_array($request->existing_media)) {
            foreach ($request->existing_media as $mediaId) {
                // Find the media record
                $existingMedia = ReceiptMedia::find($mediaId);
                
                if ($existingMedia && $request->has('existing_media_desc') && 
                    isset($request->existing_media_desc[$mediaId])) {
                    
                    // Update the description
                    $existingMedia->description = $request->existing_media_desc[$mediaId];
                    $existingMedia->save();
                    
                    Log::info('Updated existing media description', [
                        'media_id' => $mediaId,
                        'description' => $request->existing_media_desc[$mediaId]
                    ]);
                }
            }
        }
        
        // Handle new receipt media files
        if ($request->hasFile('receipt_media')) {
            // Process new media files
            foreach ($request->file('receipt_media') as $index => $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('receipt_media', $filename, 'public');
                
                $media = new ReceiptMedia();
                $media->receipt_media = $path;
                $media->receipt_id = $receipt->id;
                
                // Handle descriptions for new media
                if ($request->has('media_descriptions') && isset($request->media_descriptions[$index])) {
                    $media->description = $request->media_descriptions[$index];
                    Log::info('Media description saved for new upload', [
                        'index' => $index,
                        'description' => $request->media_descriptions[$index]
                    ]);
                }
                
                $media->save();
                
                Log::info('Saved new receipt media', [
                    'filename' => $filename, 
                    'path' => $path,
                    'has_description' => isset($media->description)
                ]);
            }
        }
        
        // Update the invoice table with receipt information
        $invoice->client_id = $receipt->client_id;
        $invoice->company_address_id = $request->company_address_id;
        
        // Set default to grandTotal (assumed to be in USD unless converted)
        $grandTotalInUsd = $grandTotal;
        $invoice->special_mention = $request->input('special_mention');
        
        // Convert grandTotal to USD if needed
        if ($currency !== 'USD') {
            $conversionResult = $currencyService->convert(
                $grandTotal,
                $currency,
                'USD'
            );
    
            // Check if conversion is valid
            if (isset($conversionResult['converted_amount']) && is_numeric($conversionResult['converted_amount'])) {
                $grandTotalInUsd = $conversionResult['converted_amount'];
    
                // Optional sanity check: Log extreme cases
                if ($grandTotalInUsd > 10000 || $grandTotalInUsd < 0) {
                    Log::warning('Suspicious conversion value', [
                        'original_amount' => $grandTotal,
                        'from_currency' => $currency,
                        'converted_usd' => $grandTotalInUsd,
                    ]);
                }
            } else {
                Log::error('Currency conversion failed', [
                    'invoice_id' => $invoice->id,
                    'amount' => $grandTotal,
                    'from_currency' => $currency,
                ]);
                return response()->json(['error' => 'Currency conversion failed'], 500);
            }
        }
    
        // Calculate revenue: converted total - expenses (both in USD now)
        $revenue = $grandTotalInUsd - $invoice->expenses;
    
        // Save updated values to the invoice
        $invoice->amount = $grandTotal;       // original value in original currency
        $invoice->currency = $currency;       // original currency
        $invoice->revenue = $revenue;         // USD
        $invoice->save();
    
        // Log the update
        Log::info('Invoice updated', [
            'invoice_id' => $invoice->id,
            'original_amount' => $grandTotal,
            'currency' => $currency,
            'converted_to_usd' => $grandTotalInUsd,
            'expenses_usd' => $invoice->expenses,
            'revenue_usd' => $revenue,
        ]);
       
        DB::commit();
        Log::info("Transaction committed successfully - receipt created with currency conversion");
        
        return response()->json([
            'success' => true,
            'message' => "Receipt created successfully",
            'receipt_id' => $receipt->id,
            'invoice_id' => $invoice->id,
            'original_amount' => $grandTotal,
            'currency' => $currency,
            'usd_equivalent' => $totalUsdEquivalent,
            'exchange_rate' => $grandTotalConversionResult['exchange_rate']
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Transaction failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
    
        return response()->json([
            'success' => false,
            'message' => 'Failed to process receipt',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function generatePDF($receiptId)
    {
        // Retrieve the receipt along with its related items, client, and receipt media
        $receipt = Receipt::with([
            'receiptItems', 
            'client', 
            'receiptMedia', 
            'bankAccount',
                'invoice.client.address'
        ])->find($receiptId);
        
        
        if (!$receipt) {
            return abort(404, 'Receipt not found');
        }
        
        // Safe to log now
        if ($receipt->bankAccount) {
            Log::info('Bank account info:', $receipt->bankAccount->toArray());
        } else {
            Log::info('No bank account info found for this receipt.');
        }
        
        
        

        // Generate a unique filename for each PDF
        $timestamp = now()->format('Ymd_His');
        $fileName = "invoice_{$receiptId}_{$timestamp}.pdf";
        $relativePath = 'receipts/' . $fileName;
        $fullStoragePath = storage_path('app/public/' . $relativePath);

        // Generate the PDF
        $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', ['receipt' => $receipt]);

        // Save the PDF file
        Storage::disk('public')->put($relativePath, $pdf->output());

        // Always create a new record in the ReceiptFile table
        ReceiptFile::create([
            'receipt_id' => $receipt->id,
            'file_path' => 'storage/' . $relativePath,
        ]);

        Log::info("PDF generated and new record saved for receipt ID: $receiptId, file: $fileName");

        return response()->download($fullStoragePath);
    }


    public function getPdf($invoiceId)
    {
        // Log the invoice_id we're searching for
        Log::info("Attempting to get receipts for invoice_id: {$invoiceId}");

        // Step 1: Get all receipts for the given invoice_id
        $receipts = Receipt::with(['receiptItems', 'client', 'receiptMedia'])
                        ->where('invoice_id', $invoiceId)
                        ->orderByDesc('created_at') // Order by the creation date to get the most recent one
                        ->get();

        if ($receipts->isEmpty()) {
            Log::info("No receipts found for invoice_id: {$invoiceId}");
            return view('pdf.invoicepdfview', [
                'pdfPath' => null,
                'fileName' => null,
                'noData' => true,
            ]);
        }

        // Get all receipt IDs associated with this invoice
        $receiptIds = $receipts->pluck('id');  // Get an array of all receipt_ids for this invoice_id
        Log::info("Found receipts for invoice_id: {$invoiceId}, receipt_ids: " . implode(', ', $receiptIds->toArray()));

        // Step 2: Get all files associated with these receipts
        $receiptFiles = ReceiptFile::whereIn('receipt_id', $receiptIds)
                                ->orderByDesc('created_at') // Ensure ordering by created_at descending
                                ->get();

        Log::info("Found " . $receiptFiles->count() . " files for receipt_ids: " . implode(', ', $receiptIds->toArray()));

        // Check if there are multiple files and log them
        Log::info("All files for receipt_ids: " . implode(', ', $receiptIds->toArray()) . ": " . $receiptFiles->pluck('file_path')->implode(', '));

        // If no files are found, log and return empty response
        if ($receiptFiles->isEmpty()) {
            Log::info("No files found for receipt_ids: " . implode(', ', $receiptIds->toArray()));
            return view('pdf.invoicepdfview', [
                'pdfPath' => null,
                'fileName' => null,
                'noData' => true,
            ]);
        }

        // For simplicity, we'll use the most recent file found
        $latestFile = $receiptFiles->first(); // This will now be the most recent one
        Log::info("Found latest file for receipt_id: {$latestFile->receipt_id}, file: {$latestFile->file_path}");

        // Check if the file exists in storage
        if (!Storage::disk('public')->exists(str_replace('storage/', '', $latestFile->file_path))) {
            // If the file doesn't exist, we can regenerate it
            $timestamp = now()->format('Ymd_His');
            $fileName = "invoice_{$invoiceId}_{$timestamp}.pdf"; // Use invoiceId in the file name
            $relativePath = 'receipts/' . $fileName;
            $publicUrl = asset('storage/' . $relativePath);

            // Generate the PDF
            $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', ['receipt' => $receipts->first()]);
            Storage::disk('public')->put($relativePath, $pdf->output());

            // Save a new entry
            ReceiptFile::create([
                'receipt_id' => $receipts->first()->id, // Use the first receipt's id for association
                'file_path' => 'storage/' . $relativePath,
            ]);

            Log::info("Generated new PDF for invoice ID: {$invoiceId}");
        } else {
            // Use the latest existing file
            $fileName = basename($latestFile->file_path);
            $publicUrl = asset($latestFile->file_path);

            Log::info("Using existing latest PDF for invoice ID: {$invoiceId}, file: {$fileName}");
        }

        // Return the view with the generated or existing PDF details
        return view('pdf.invoicepdfview', [
            'pdfPath' => $publicUrl,
            'fileName' => $fileName,
            'noData' => false,
            'allPdfs' => $receiptFiles // Send all files associated with the receipt
        ]);
    }
   public function getMyInvoices()
{
    try {
        // Step 1: Get tasks assigned to the current user
        $tasks = Task::with('invoices')
            ->where('assigned_to', Auth::id())
            ->get();

        // Step 2: Collect all related invoices
        $invoices = $tasks->flatMap(function ($task) {
            return $task->invoices;
        })->unique('id')->values(); // remove duplicates

        return response()->json([
            'success' => true,
            'data' => $invoices,
            'message' => 'Invoices retrieved successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve invoices',
            'error' => $e->getMessage()
        ], 500);
    }
}
public function updateGrossMonth(Request $request, $id)
{
    try {
        $invoice = Invoice::findOrFail($id);
        $invoice->gross_month = $request->gross_month;
        $invoice->save();

        return response()->json(['success' => true, 'message' => 'Gross month updated successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to update gross month.'], 500);
    }
}

}
