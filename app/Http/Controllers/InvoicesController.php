<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\ReceiptItem;
use App\Models\ReceiptMedia;
use Barryvdh\DomPDF\PDF;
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
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'user']);
        
        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('client', function($subq) use ($search) {
                      $subq->where('client_name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Default ordering
        $query->orderBy('date_issued', 'desc');
        
        $invoices = $query->paginate(10);
        
        if ($request->ajax()) {
            return view('invoices.table', compact('invoices'))->render();
        }
        
        $clients = Client::all();
        return view('invoices.index', compact('invoices', 'clients'));
    }
    public function create(Request $request)
    {
        $invoiceId = $request->input('id');
    
        // Get the invoice record including its related client (optional)
        $invoice = Invoice::with('client')->find($invoiceId);
    
        // Get all clients (for the dropdown)
        $clients = Client::all();
    
        // Pass the data to the view
        return view('invoices.creation', compact('clients', 'invoice', 'invoiceId'));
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

        // Filter invoices by status if provided
        $invoices = Invoice::when($status, function ($query) use ($status) {
            return $query->where('status', $status);
        })->paginate(10); // Adjust the pagination as needed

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
                'invoice_id.required' => 'The invoice ID is required.',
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
        
            // Validate the request data - removed 'unique' constraint from invoice_id
            $validated = $request->validate([
                'client_id' => 'required|exists:client,id',
                'invoice_id' => 'required|string|max:255',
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
            
            // Check if receipt with this invoice_id already exists
            $receipt = Receipt::where('invoice_id', $request->invoice_id)->first();
            $isUpdate = false;
            
            if ($receipt) {
                // Receipt exists - update it
                $isUpdate = true;
                Log::info('Updating existing receipt', ['receipt_id' => $receipt->id]);
                
                // Update receipt details
                $receipt->client_id = $request->client_id;
                $receipt->trip_reference = $request->trip_reference;
                $receipt->operator = $request->operator;
                $receipt->aircraft_type = $request->aircraft_type;
                $receipt->aircraft_registry = $request->aircraft_registry;
                $receipt->remarks = $request->remarks;
                $receipt->payment_terms = $request->payment_terms;
                $receipt->currency = $request->currency;
                $receipt->grand_total = $request->grand_total;
                $receipt->save();
                
                // Delete existing receipt items to replace with new ones
                ReceiptItem::where('receipt_id', $receipt->id)->delete();
                Log::info('Deleted existing receipt items');
            } else {
                // Create new receipt
                $receipt = new Receipt();
                $receipt->invoice_id = $request->invoice_id;
                $receipt->client_id = $request->client_id;
                $receipt->trip_reference = $request->trip_reference;
                $receipt->operator = $request->operator;
                $receipt->aircraft_type = $request->aircraft_type;
                $receipt->aircraft_registry = $request->aircraft_registry;
                $receipt->remarks = $request->remarks;
                $receipt->payment_terms = $request->payment_terms;
                $receipt->currency = $request->currency;
                $receipt->grand_total = $request->grand_total;
                $receipt->save();
                Log::info('New receipt saved', ['receipt_id' => $receipt->id]);
            }
        
            // Save receipt items (same for both new and update)
            for ($i = 0; $i < count($request->descriptions); $i++) {
                $item = new ReceiptItem();
                $item->receipt_id = $receipt->id;
                $item->description = $request->descriptions[$i];
                $item->currency = $request->item_currencies[$i];
                $item->unit_price = $request->unit_prices[$i];
                $item->quantity = $request->units[$i];
                $item->rate = $request->rates[$i];
                $item->save();
                Log::info('Saved receipt item', ['index' => $i, 'description' => $item->description]);
            }
            
            // Handle receipt media files
            if ($request->hasFile('receipt_media')) {
                if ($isUpdate) {
                    // Just soft delete the records, don't remove the files
                    $oldMedia = ReceiptMedia::where('receipt_id', $receipt->id)->get();
                    foreach ($oldMedia as $media) {
                        $media->delete(); // Soft delete
                    }
                    Log::info('Soft deleted old receipt media');
                }
            
                // Process new media files
                foreach ($request->file('receipt_media') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('receipt_media', $filename, 'public');
            
                    $media = new ReceiptMedia();
                    $media->receipt_media = $path;
                    $media->receipt_id = $receipt->id;
                    $media->save();
            
                    Log::info('Saved receipt media', ['filename' => $filename, 'path' => $path]);
                }
            }
            
        
            // Update the invoice table
            $invoice = Invoice::find($request->invoice_id);
            if ($invoice) {
                $grandTotal = $request->grand_total;
                $expenses = $invoice->expenses ?? 0;
                $revenue = $grandTotal - $expenses;
            
                $invoice->amount = $grandTotal;
                $invoice->revenue = $revenue;
                $invoice->currency = $request->currency;
                $invoice->save();
            
                Log::info('Invoice updated via Eloquent', [
                    'invoice_id' => $invoice->id,
                    'amount' => $grandTotal,
                    'expenses' => $expenses,
                    'revenue' => $revenue,
                ]);
            } else {
                Log::warning('Invoice not found via Eloquent', ['invoice_id' => $request->invoice_id]);
            }
        
            DB::commit();
            $actionMsg = $isUpdate ? 'updated' : 'created';
            Log::info("Transaction committed successfully - receipt {$actionMsg}");
        
            return response()->json([
                'success' => true,
                'message' => "Receipt {$actionMsg} successfully",
                'receipt_id' => $receipt->id,
                'updated' => $isUpdate
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Transaction failed', ['error' => $e->getMessage()]);
        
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
        $receipt = Receipt::with(['receiptItems', 'client', 'receiptMedia'])->find($receiptId);
    
        if (!$receipt) {
            return abort(404, 'Receipt not found');
        }
    
        $fileName = 'invoice_' . $receiptId . '.pdf';
        $relativePath = 'receipts/' . $fileName;
        $fullStoragePath = storage_path('app/public/' . $relativePath);
    
        // Generate the PDF using the receipt data
        $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', ['receipt' => $receipt]);
    
        // Always overwrite the PDF file in storage
        Storage::disk('public')->put($relativePath, $pdf->output());
    
        // Update or create the file record in the database
        ReceiptFile::updateOrCreate(
            ['receipt_id' => $receipt->id],
            ['file_path' => 'storage/' . $relativePath]
        );
    
        Log::info("PDF (re)generated and saved for receipt ID: $receiptId");
    
        return response()->download($fullStoragePath);
    }


   public function getPdf($invoiceId)
{
    // Fetch the receipt using invoice_id
    $receipt = Receipt::with(['receiptItems', 'client', 'receiptMedia'])
                      ->where('invoice_id', $invoiceId)
                      ->first();

    if (!$receipt) {
        return response()->view('errors.404', [], 404);
    }

    $fileName = 'invoice_' . $invoiceId . '.pdf';
    $relativePath = 'receipts/' . $fileName;
    $fullStoragePath = storage_path('app/public/' . $relativePath);
    $publicUrl = asset('storage/' . $relativePath);

    // Generate the PDF only if it doesn't exist
    if (!Storage::disk('public')->exists($relativePath)) {
        $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', ['receipt' => $receipt]);

        // Save the PDF
        Storage::disk('public')->put($relativePath, $pdf->output());

        Log::info("PDF generated and saved for invoice ID: $invoiceId");
    } else {
        Log::info("PDF already exists for invoice ID: $invoiceId");
    }

    // Update or create the record in receipt_files table
    ReceiptFile::updateOrCreate(
        ['receipt_id' => $receipt->id],
        ['file_path' => 'storage/' . $relativePath]
    );

    // Return a Blade view to display the PDF in an iframe
    return view('pdf.invoicepdfview', [
        'pdfPath' => $publicUrl,
        'fileName' => $fileName,
    ]);
}

    

}
