<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\BankAccount;
use App\Models\Client;
use App\Models\CompanyAddress;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\ReceiptItem;
use App\Models\ReceiptMedia;
use App\Models\Task;
use App\Models\TaskInvoice;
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
 public function Modalcreate($task_id)
{
    $task = Task::find($task_id);

    if (!$task) {
        abort(404, 'Task not found');
    }

    // Get the invoice linked to this task through the TaskInvoice pivot table
    $taskInvoice = TaskInvoice::where('task_id', $task_id)->first();
    
    $invoice = null;
    $invoiceId = null;
    $receipt = null;
    $invoiceTasks = collect(); // Empty collection as default

    if ($taskInvoice) {
        // Task is linked to an invoice - populate the data
        $invoiceId = $taskInvoice->invoice_id;
        
        $invoice = Invoice::with(['client.address'])->find($invoiceId);
        
        if ($invoice) {
            // Get the most recent receipt for this invoice
            $receipt = Receipt::with(['receiptItems', 'client.address', 'receiptMedia'])
                ->where('invoice_id', $invoiceId)
                ->latest('created_at')
                ->first();

            // Get all tasks associated with this invoice
            $invoiceTasks = TaskInvoice::with(['task'])
                ->where('invoice_id', $invoiceId)
                ->get();

            Log::info('Task is linked to existing invoice', [
                'task_id' => $task_id,
                'invoice_id' => $invoiceId,
                'invoice_amount' => $invoice->amount,
                'invoice_currency' => $invoice->currency,
                'receipt_exists' => $receipt ? true : false,
                'tasks_count' => $invoiceTasks->count(),
                'tasks' => $invoiceTasks->map(fn($taskInvoice) => [
                    'task_id' => $taskInvoice->task_id,
                    'task_name' => $taskInvoice->task->name ?? 'N/A',
                    'task_status' => $taskInvoice->task->status ?? 'N/A',
                ])
            ]);
        } else {
            Log::warning('TaskInvoice relationship exists but Invoice not found', [
                'task_id' => $task_id,
                'invoice_id' => $invoiceId
            ]);
        }
    } else {
        Log::info('Task is not linked to any invoice - creating new', [
            'task_id' => $task_id
        ]);
    }

    $clients = Client::all();
    $bankAccounts = BankAccount::all();
    $companyAddresses = CompanyAddress::all();

    return view('invoices.creation-modal', compact(
        'clients', 
        'invoice', 
        'invoiceId', 
        'receipt', 
        'bankAccounts', 
        'companyAddresses',
        'invoiceTasks',
        'task_id',
        'task' // Also pass the task object in case you need it in the view
    ));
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
           
            'date_issued' => 'required|date',
            'client_id' => 'required|exists:client,id',
            'status' => 'required|in:Done,Offset,Revised,Billed,Cancelled',
            'expenses' => 'nullable|numeric|min:0',

        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $invoice = new Invoice();

        $invoice->date_issued = $request->date_issued;
        $invoice->client_id = $request->client_id;
        $invoice->status = $request->status;
        $invoice->expenses = $request->expenses ?? 0;
     $invoice->gross_month = $request->gross_month . '-01'; // Convert "2025-11" => "2025-11-01"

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
        $oldExpenses = $invoice->expenses;
        $newExpenses = $request->expenses ?? 0;

        $invoice->expenses = $newExpenses;
        $invoice->save();

        // ✅ Log the activity
        Activity::create([
            'user_id' => auth()->id(), // Or session('id') if not using Laravel Auth
            'type' => 'Invoice',
            'action' => 'Update Expenses',
            'description' => 'Updated expenses for Invoice #' . $invoice->invoice_no,
            'metadata' => [
                'invoice_id' => $invoice->id,
                'old_expenses' => $oldExpenses,
                'new_expenses' => $newExpenses,
            ],
        ]);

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
                'task_id' => 'nullable|integer|exists:tasks,id', // Only validate if provided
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
    
    $isNewInvoice = false;
    $isEditingInvoice = false;
    
    // DEBUG: Log what we're searching for
    Log::info('Looking for invoice', [
        'invoice_no' => $request->invoice_no,
        'type' => gettype($request->invoice_no)
    ]);
    
    // Check if invoice exists, if not create it
    // FIX: Changed from 'id' to 'invoice_number' - adjust this field name based on your actual database schema
    $invoice = Invoice::where('invoice_no', $request->invoice_no)->first();
    
    // Alternative options (uncomment the one that matches your schema):
    // $invoice = Invoice::find($request->invoice_no); // if invoice_no is the database ID
    // $invoice = Invoice::where('id', $request->invoice_no)->first(); // if invoice_no is the database ID
    
    // DEBUG: Log the result
    Log::info('Invoice search result', [
        'found' => $invoice ? 'yes' : 'no',
        'invoice_id' => $invoice ? $invoice->id : null,
        'invoice_no' => $invoice ? ($invoice->invoice_no ?? 'N/A') : null
    ]);
    
    if (!$invoice) {
        $isNewInvoice = true;
        
        // Create new invoice record
        $invoice = new Invoice();
        $invoice->invoice_no = $request->invoice_no; // Make sure to set the invoice number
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
            'invoice_no' => $invoice->invoice_no,
            'client_id' => $invoice->client_id
        ]);
        
        // Log activity for new invoice creation
        Activity::create([
            'user_id' => Auth::id(),
            'type' => 'invoice',
            'action' => 'created',
            'description' => "Created new invoice #{$invoice->id} for client ID {$request->client_id}",
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_no' => $invoice->invoice_no,
                'client_id' => $request->client_id,
                'amount' => $request->grand_total,
                'currency' => $request->currency,
                'date_issued' => $request->date_issued,
                'company_address_id' => $request->company_address_id,
                'special_mention' => $request->input('special_mention'),
            ]
        ]);
        
        // NEW: Create task-invoice relationship if task_id is provided
        if ($request->filled('task_id')) {
            $task = Task::find($request->task_id);
            
            if ($task) {
                TaskInvoice::create([
                    'task_id' => $request->task_id,
                    'invoice_id' => $invoice->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                Log::info('Created task-invoice relationship', [
                    'task_id' => $request->task_id,
                    'invoice_id' => $invoice->id
                ]);
                
                // Log activity for task linking
                Activity::create([
                    'user_id' => Auth::id(),
                    'type' => 'invoice',
                    'action' => 'task_linked',
                    'description' => "Linked invoice #{$invoice->id} to task #{$request->task_id}",
                    'metadata' => [
                        'invoice_id' => $invoice->id,
                        'task_id' => $request->task_id,
                    ]
                ]);
            } else {
                Log::warning('Task not found for linking', ['task_id' => $request->task_id]);
            }
        }
        
    } else {
        $isEditingInvoice = true;
        
        Log::info('Found existing invoice for update', [
            'invoice_id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no?? 'N/A'
        ]);
        
        // Store original values for activity logging
        $originalValues = [
            'client_id' => $invoice->client_id,
            'amount' => $invoice->amount,
            'currency' => $invoice->currency,
            'special_mention' => $invoice->special_mention,
        ];
        
        // If invoice exists, find all receipt IDs associated with this invoice
        $receiptIds = Receipt::where('invoice_id', $invoice->id)->pluck('id');
        
        // Mark all items for these receipts as inactive
        if (count($receiptIds) > 0) {
            ReceiptItem::whereIn('receipt_id', $receiptIds)
                ->update(['active_flag' => false]);
            
            Log::info('Marked previous receipt items as inactive', ['invoice_id' => $invoice->id]);
        }
        
        // NEW: Handle task linking for existing invoices
        if ($request->filled('task_id')) {
            $task = Task::find($request->task_id);
            
            if ($task) {
                // Check if relationship already exists
                $existingRelation = TaskInvoice::where('task_id', $request->task_id)
                    ->where('invoice_id', $invoice->id)
                    ->first();
                
                if (!$existingRelation) {
                    TaskInvoice::create([
                        'task_id' => $request->task_id,
                        'invoice_id' => $invoice->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    Log::info('Created task-invoice relationship for existing invoice', [
                        'task_id' => $request->task_id,
                        'invoice_id' => $invoice->id
                    ]);
                    
                    // Log activity for task linking to existing invoice
                    Activity::create([
                        'user_id' => Auth::id(),
                        'type' => 'invoice',
                        'action' => 'task_linked',
                        'description' => "Linked existing invoice #{$invoice->id} to task #{$request->task_id}",
                        'metadata' => [
                            'invoice_id' => $invoice->id,
                            'task_id' => $request->task_id,
                        ]
                    ]);
                } else {
                    Log::info('Task-invoice relationship already exists', [
                        'task_id' => $request->task_id,
                        'invoice_id' => $invoice->id
                    ]);
                }
            }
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
    
    // Log activity for receipt creation
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'receipt',
        'action' => 'created',
        'description' => "Created receipt #{$receipt->id} for invoice #{$invoice->id}",
        'metadata' => [
            'receipt_id' => $receipt->id,
            'invoice_id' => $invoice->id,
            'client_id' => $request->client_id,
            'trip_reference' => $request->trip_reference,
            'operator' => $request->operator,
            'aircraft_type' => $request->aircraft_type,
            'aircraft_registry' => $request->aircraft_registry,
            'grand_total' => $grandTotal,
            'currency' => $currency,
            'bank_account_id' => $bankAccount->id,
        ]
    ]);
    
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
    $receiptItemsData = [];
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
        
        // Collect item data for activity logging
        $receiptItemsData[] = [
            'description' => $item->description,
            'currency' => $itemCurrency,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'rate' => $rate,
        ];
        
        Log::info('Saved receipt item', [
            'index' => $i, 
            'description' => $item->description,
            'price' => $unitPrice,
            'currency' => $itemCurrency
        ]);
    }
    
    // Log activity for receipt items creation
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'receipt',
        'action' => 'items_created',
        'description' => "Added " . count($receiptItemsData) . " items to receipt #{$receipt->id}",
        'metadata' => [
            'receipt_id' => $receipt->id,
            'invoice_id' => $invoice->id,
            'items_count' => count($receiptItemsData),
            'items' => $receiptItemsData,
        ]
    ]);
    
  // Handle receipt media files
if ($request->has('existing_media') && is_array($request->existing_media)) {
    foreach ($request->existing_media as $mediaId) {
        // Find the media record
        $existingMedia = ReceiptMedia::find($mediaId);
        
        if ($existingMedia && $request->has('existing_media_desc') && 
            isset($request->existing_media_desc[$mediaId])) {
            
            $oldDescription = $existingMedia->description;
            
            // Update the description
            $existingMedia->description = $request->existing_media_desc[$mediaId];
            $existingMedia->save();
            
            Log::info('Updated existing media description', [
                'media_id' => $mediaId,
                'description' => $request->existing_media_desc[$mediaId]
            ]);
            
            // Log activity for media description update
            Activity::create([
                'user_id' => Auth::id(),
                'type' => 'receipt',
                'action' => 'media_updated',
                'description' => "Updated description for receipt media #{$mediaId}",
                'metadata' => [
                    'receipt_id' => $receipt->id,
                    'media_id' => $mediaId,
                    'old_description' => $oldDescription,
                    'new_description' => $request->existing_media_desc[$mediaId],
                ]
            ]);
        }
    }
}
// Handle new receipt media files
$newMediaFiles = [];
if ($request->hasFile('receipt_media')) {
    // Generate a unique batch ID for this upload session
    $uploadBatchId = uniqid('batch_', true);
    
    Log::info('Starting media upload batch', [
        'receipt_id' => $receipt->id,
        'batch_id' => $uploadBatchId,
        'file_count' => count($request->file('receipt_media'))
    ]);
    
    // Process new media files
    foreach ($request->file('receipt_media') as $index => $file) {
        // Generate unique filename using microtime and random string
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = $originalName . '_' . uniqid() . '_' . microtime(true) . '.' . $extension;
        
        // Store the file
        $path = $file->storeAs('receipt_media', $filename, 'public');
        
        // Multi-level duplicate checking
        // 1. Check if this exact path already exists for this receipt
        $existingMedia = ReceiptMedia::where('receipt_id', $receipt->id)
            ->where('receipt_media', $path)
            ->first();
            
        if ($existingMedia) {
            Log::warning('Duplicate media file detected by path, skipping', [
                'receipt_id' => $receipt->id,
                'path' => $path,
                'existing_id' => $existingMedia->id,
                'batch_id' => $uploadBatchId
            ]);
            continue; // Skip this file
        }
        
        // 2. Check if a file with the same original name was just uploaded in this batch
        $alreadyInBatch = false;
        foreach ($newMediaFiles as $existingFile) {
            if (strpos($existingFile['path'], $originalName) !== false) {
                $alreadyInBatch = true;
                break;
            }
        }
        
        if ($alreadyInBatch) {
            Log::warning('File with same name already processed in this batch, skipping', [
                'receipt_id' => $receipt->id,
                'original_name' => $originalName,
                'batch_id' => $uploadBatchId
            ]);
            continue;
        }
        
        // 3. Check if file with similar name exists in database (recent uploads)
        $recentDuplicate = ReceiptMedia::where('receipt_id', $receipt->id)
            ->where('receipt_media', 'like', '%' . $originalName . '%')
            ->where('created_at', '>', now()->subMinutes(5)) // Only check last 5 minutes
            ->exists();
            
        if ($recentDuplicate) {
            Log::warning('Recent file with similar name exists, skipping potential duplicate', [
                'receipt_id' => $receipt->id,
                'original_name' => $originalName,
                'batch_id' => $uploadBatchId
            ]);
            continue;
        }
        
        try {
            // Create new media record
            $media = new ReceiptMedia();
            $media->receipt_media = $path;
            $media->receipt_id = $receipt->id;
            
            // Handle descriptions for new media
            if ($request->has('media_descriptions') && isset($request->media_descriptions[$index])) {
                $media->description = $request->media_descriptions[$index];
                Log::info('Media description saved for new upload', [
                    'index' => $index,
                    'description' => $request->media_descriptions[$index],
                    'batch_id' => $uploadBatchId
                ]);
            }
            
            $media->save();
            
            $newMediaFiles[] = [
                'filename' => $filename,
                'path' => $path,
                'description' => $media->description ?? null,
                'media_id' => $media->id,
            ];
            
            Log::info('Saved new receipt media', [
                'media_id' => $media->id,
                'filename' => $filename, 
                'path' => $path,
                'has_description' => isset($media->description),
                'batch_id' => $uploadBatchId
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to save media file', [
                'receipt_id' => $receipt->id,
                'filename' => $filename,
                'error' => $e->getMessage(),
                'batch_id' => $uploadBatchId
            ]);
            
            // Clean up the uploaded file if database save failed
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
    
    Log::info('Completed media upload batch', [
        'receipt_id' => $receipt->id,
        'batch_id' => $uploadBatchId,
        'files_processed' => count($newMediaFiles),
        'files_attempted' => count($request->file('receipt_media'))
    ]);
    
    // Log activity for new media uploads
    if (!empty($newMediaFiles)) {
        Activity::create([
            'user_id' => Auth::id(),
            'type' => 'receipt',
            'action' => 'media_uploaded',
            'description' => "Uploaded " . count($newMediaFiles) . " media file(s) for receipt #{$receipt->id}",
            'metadata' => [
                'receipt_id' => $receipt->id,
                'invoice_id' => $invoice->id,
                'files_count' => count($newMediaFiles),
                'files' => $newMediaFiles,
                'upload_batch_id' => $uploadBatchId
            ]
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
        'is_new_invoice' => $isNewInvoice,
        'is_editing_invoice' => $isEditingInvoice
    ]);
    
    // Log activity for invoice editing (if it was an existing invoice)
    if ($isEditingInvoice && isset($originalValues)) {
        $changes = [];
        
        if ($originalValues['client_id'] != $request->client_id) {
            $changes['client_id'] = [
                'from' => $originalValues['client_id'],
                'to' => $request->client_id
            ];
        }
        
        if ($originalValues['amount'] != $grandTotal) {
            $changes['amount'] = [
                'from' => $originalValues['amount'],
                'to' => $grandTotal
            ];
        }
        
        if ($originalValues['currency'] != $currency) {
            $changes['currency'] = [
                'from' => $originalValues['currency'],
                'to' => $currency
            ];
        }
        
        if ($originalValues['special_mention'] != $request->input('special_mention')) {
            $changes['special_mention'] = [
                'from' => $originalValues['special_mention'],
                'to' => $request->input('special_mention')
            ];
        }
        
        if (!empty($changes)) {
            Activity::create([
                'user_id' => Auth::id(),
                'type' => 'invoice',
                'action' => 'updated',
                'description' => "Updated invoice #{$invoice->id} with new receipt data",
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'changes' => $changes,
                    'new_receipt_id' => $receipt->id,
                    'revenue_usd' => $revenue,
                    'converted_amount_usd' => $grandTotalInUsd,
                ]
            ]);
        }
    }
   
    DB::commit();
    Log::info("Transaction committed successfully - receipt created with currency conversion");
    

    $response = [
        'success' => true,
        'message' => $isNewInvoice ? "Receipt and new invoice created successfully" : "Receipt created and invoice updated successfully",
        'receipt_id' => $receipt->id,
        'invoice_id' => $invoice->id,
        'is_new_invoice' => $isNewInvoice,
        'is_editing_invoice' => $isEditingInvoice,
        'original_amount' => $grandTotal,
        'currency' => $currency,
        'usd_equivalent' => $totalUsdEquivalent,
        'exchange_rate' => $grandTotalConversionResult['exchange_rate']
    ];
    
    // Add task linking info if task was provided
    if ($request->filled('task_id')) {
        $taskLinked = TaskInvoice::where('task_id', $request->task_id)
            ->where('invoice_id', $invoice->id)
            ->exists();
            
        $response['task_linked'] = $taskLinked;
        $response['task_id'] = $request->task_id;
        
        if ($taskLinked) {
            $response['message'] = $isNewInvoice ? 
                "Receipt, new invoice created and linked to task successfully" : 
                "Receipt created, invoice updated and linked to task successfully";
        }
    }
    
    return response()->json($response);
    
} catch (\Exception $e) {
    DB::rollBack();
    Log::error('Transaction failed', [
        'error' => $e->getMessage(), 
        'trace' => $e->getTraceAsString(),
        'task_id' => $request->input('task_id'), // Log task_id for debugging
        'invoice_no' => $request->input('invoice_no'), // Log invoice_no for debugging
    ]);

    // Log activity for failed operation
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'invoice',
        'action' => 'creation_failed',
        'description' => "Failed to create/update invoice: " . $e->getMessage(),
        'metadata' => [
            'error_message' => $e->getMessage(),
            'task_id' => $request->input('task_id'),
            'client_id' => $request->input('client_id'),
            'invoice_no' => $request->input('invoice_no'),
        ]
    ]);

    return response()->json([
        'success' => false,
        'message' => 'Failed to process receipt',
        'error' => $e->getMessage()
    ], 500);
}
}
 public function generatePDF($receiptId)
{
    $receipt = Receipt::with([
        'receiptItems', 
        'client', 
        'receiptMedia', 
        'bankAccount',
        'invoice.client.address',
        'invoice.companyAddress'
    ])->find($receiptId);
    
    if (!$receipt) {
        return abort(404, 'Receipt not found');
    }

    // Log media info for debugging
    Log::info("Receipt Media Count: " . $receipt->receiptMedia->count());
    foreach ($receipt->receiptMedia as $index => $media) {
        $fullPath = storage_path('app/public/' . $media->receipt_media);
        Log::info("Media {$index}: {$media->receipt_media}, Exists: " . (file_exists($fullPath) ? 'YES' : 'NO'));
    }

    if ($receipt->bankAccount) {
        Log::info('Bank account info:', $receipt->bankAccount->toArray());
    } else {
        Log::info('No bank account info found for this receipt.');
    }

    if ($receipt->invoice && $receipt->invoice->companyAddress) {
        Log::info('Company address info:', $receipt->invoice->companyAddress->toArray());
    } else {
        Log::info('No company address found for this receipt.');
    }

    $invoiceNo = $receipt->invoice ? $receipt->invoice->invoice_no : "INV-{$receipt->invoice_id}";

    try {
        // Use database transaction to prevent race conditions
        return DB::transaction(function () use ($receipt, $receiptId, $invoiceNo) {
            
            // ALWAYS generate a new version - get ALL existing files for this invoice
            $existingFiles = ReceiptFile::whereHas('receipt', function($query) use ($invoiceNo) {
                $query->whereHas('invoice', function($subQuery) use ($invoiceNo) {
                    $subQuery->where('invoice_no', $invoiceNo);
                });
            })
            ->lockForUpdate()
            ->orderByDesc('created_at')
            ->get();

            // Always increment version - never reuse existing files
            $nextVersion = $this->getNextVersionNumber($invoiceNo, $existingFiles);

            $fileName = "{$invoiceNo}_ver_{$nextVersion}.pdf";
            $relativePath = 'receipts/' . $fileName;
            $fullStoragePath = storage_path('app/public/' . $relativePath);

            Log::info("Generating NEW PDF version {$nextVersion} for invoice {$invoiceNo}");

            // Pre-process media to avoid issues during PDF generation
            $processedMedia = [];
            foreach ($receipt->receiptMedia as $index => $media) {
                $fullPath = storage_path('app/public/' . $media->receipt_media);
                $isImage = $this->isImageFile($media->receipt_media);
                $exists = file_exists($fullPath);
                
                $processedMedia[] = [
                    'original' => $media,
                    'index' => $index,
                    'path' => $media->receipt_media,
                    'full_path' => $fullPath,
                    'is_image' => $isImage,
                    'exists' => $exists,
                    'filename' => basename($media->receipt_media),
                    'extension' => strtolower(pathinfo($media->receipt_media, PATHINFO_EXTENSION)),
                    'description' => $media->description ?? null,
                ];
                
                Log::info("Processed Media {$index}: Path={$media->receipt_media}, IsImage={$isImage}, Exists={$exists}, Description={$media->description}");
            }

            // Pass processed media to view
            $viewData = [
                'receipt' => $receipt,
                'processedMedia' => $processedMedia
            ];

            // Configure DomPDF options for better image handling
            $pdf = app('dompdf.wrapper');
            $pdf->getDomPDF()->getOptions()->set('isRemoteEnabled', false);
            $pdf->getDomPDF()->getOptions()->set('isPhpEnabled', true);
            $pdf->getDomPDF()->getOptions()->set('debugKeepTemp', false);
            
            // Load view with processed data
            $pdf->loadView('pdf.invoice', $viewData);
            
            // Generate PDF output
            $pdfOutput = $pdf->output();
            
            // Save to storage
            Storage::disk('public')->put($relativePath, $pdfOutput);

            // Create database record within the transaction
            ReceiptFile::create([
                'receipt_id' => $receipt->id,
                'file_path' => 'storage/' . $relativePath,
            ]);

            // Log the activity
            Activity::create([
                'user_id' => auth()->id(),
                'type' => 'receipt',
                'action' => 'generate_pdf',
                'description' => 'Generated PDF version ' . $nextVersion . ' for receipt #' . $receipt->id,
                'metadata' => [
                    'receipt_id' => $receipt->id,
                    'file_name' => $fileName,
                    'version' => $nextVersion,
                    'invoice_no' => $invoiceNo,
                    'media_count' => count($processedMedia)
                ]
            ]);

            Log::info("PDF generated successfully for receipt ID: $receiptId, file: $fileName, version: $nextVersion, media count: " . count($processedMedia));

            return response()->download($fullStoragePath);
        });

    } catch (\Exception $e) {
        Log::error("PDF generation failed for receipt ID: $receiptId", [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return abort(500, 'PDF generation failed: ' . $e->getMessage());
    }
}
/**
 * Helper method to check if file is an image
 */
private function isImageFile($filename)
{
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($extension, $imageExtensions);
}private function getNextVersionNumber($invoiceNo, $existingFiles)
{
    $versions = [];
    
    Log::info("=== VERSION CALCULATION START ===");
    Log::info("Invoice No: '{$invoiceNo}'");
    Log::info("Files to check: " . $existingFiles->count());
    
    foreach ($existingFiles as $index => $file) {
        // Extract just the filename from the full path
        $fileName = basename($file->file_path);
        Log::info("Checking file {$index}: '{$fileName}' (Full path: '{$file->file_path}')");
        
        // Simplified pattern to match integer versions only: {invoice_no}_ver_{version}.pdf
        $pattern = '/^' . preg_quote($invoiceNo, '/') . '_ver_(\d+)\.pdf$/i';
        
        if (preg_match($pattern, $fileName, $matches)) {
            $version = (int) $matches[1];
            $versions[] = $version;
            Log::info("Found version {$version} in file: {$fileName}");
        } else {
            Log::info("No version pattern match for: {$fileName} (Pattern: {$pattern})");
        }
    }
    
    Log::info("Extracted versions: " . json_encode($versions));
    
    if (empty($versions)) {
        Log::info("No versions found, returning 1");
        return 1;
    }
    
    // Remove duplicates and sort to ensure we get the highest version
    $versions = array_unique($versions);
    sort($versions);
    
    $maxVersion = max($versions);
    $nextVersion = $maxVersion + 1;
    
    Log::info("All versions: " . json_encode($versions));
    Log::info("Max version: {$maxVersion}, Next version: {$nextVersion}");
    Log::info("=== VERSION CALCULATION END ===");
    
    return $nextVersion;
}
private function generateNewPdf($targetReceipt, $invoiceNo, $receiptIds, $existingFiles)
{
    // ALWAYS generate new version - get ALL files for this invoice number
    $currentFiles = ReceiptFile::whereHas('receipt', function($query) use ($invoiceNo) {
        $query->whereHas('invoice', function($subQuery) use ($invoiceNo) {
            $subQuery->where('invoice_no', $invoiceNo);
        });
    })
    ->orderByDesc('created_at')
    ->get();
    
    // Calculate the next version number using ALL files for this invoice
    $nextVersion = $this->getNextVersionNumber($invoiceNo, $currentFiles);
    
    Log::info("Calculated next version: {$nextVersion} for invoice: {$invoiceNo}");
    
    // Create filename with invoice number and version
    $fileName = "{$invoiceNo}_ver_{$nextVersion}.pdf";
    $relativePath = 'receipts/' . $fileName;
    $publicUrl = asset('storage/' . $relativePath);

    // Pre-process media to avoid duplicates
    $processedMedia = $this->processReceiptMedia($targetReceipt);
    
    Log::info("Processing receipt ID: {$targetReceipt->id} with " . count($processedMedia) . " media files");

    // Generate the PDF with processed media
    $viewData = [
        'receipt' => $targetReceipt,
        'processedMedia' => $processedMedia
    ];

    try {
        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->getOptions()->set('isRemoteEnabled', false);
        $pdf->getDomPDF()->getOptions()->set('isPhpEnabled', true);
        $pdf->getDomPDF()->getOptions()->set('debugKeepTemp', false);
        
        $pdf->loadView('pdf.invoice', $viewData);
        $pdfOutput = $pdf->output();
        
        Storage::disk('public')->put($relativePath, $pdfOutput);

        // Save a new entry
        ReceiptFile::create([
            'receipt_id' => $targetReceipt->id,
            'file_path' => 'storage/' . $relativePath,
        ]);

        Log::info("Generated new PDF version {$nextVersion} for invoice with filename: {$fileName}, media count: " . count($processedMedia));
        
        // Get updated file list for the view (including the new file)
        $allFiles = ReceiptFile::whereIn('receipt_id', $receiptIds)
                            ->orderByDesc('created_at')
                            ->get();
        
        return view('pdf.invoicepdfview', [
            'pdfPath' => $publicUrl,
            'fileName' => $fileName,
            'noData' => false,
            'allPdfs' => $allFiles,
            'version' => $nextVersion
        ]);
        
    } catch (\Exception $e) {
        Log::error("PDF generation failed for invoice", [
            'error' => $e->getMessage(),
            'receipt_id' => $targetReceipt->id,
            'media_count' => count($processedMedia)
        ]);
        
        return view('pdf.invoicepdfview', [
            'pdfPath' => null,
            'fileName' => null,
            'noData' => true,
            'error' => 'PDF generation failed: ' . $e->getMessage()
        ]);
    }
}
public function deletePDF($receiptFileId)
{
    try {
        $receiptFile = ReceiptFile::find($receiptFileId);
        
        if (!$receiptFile) {
            return response()->json(['error' => 'PDF file not found'], 404);
        }

        // Soft delete the record
        $receiptFile->delete();

        // Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'receipt',
            'action' => 'delete_pdf',
            'description' => 'Soft deleted PDF file: ' . basename($receiptFile->file_path),
            'metadata' => [
                'receipt_id' => $receiptFile->receipt_id,
                'file_path' => $receiptFile->file_path,
                'receipt_file_id' => $receiptFileId
            ]
        ]);

        return response()->json(['message' => 'PDF file deleted successfully']);

    } catch (\Exception $e) {
        Log::error("Failed to delete PDF file ID: $receiptFileId", [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json(['error' => 'Failed to delete PDF file'], 500);
    }
}

/**
 * Restore a soft deleted PDF file
 */
public function restorePDF($receiptFileId)
{
    try {
        $receiptFile = ReceiptFile::withTrashed()->find($receiptFileId);
        
        if (!$receiptFile) {
            return response()->json(['error' => 'PDF file not found'], 404);
        }

        if (!$receiptFile->trashed()) {
            return response()->json(['error' => 'PDF file is not deleted'], 400);
        }

        // Restore the record
        $receiptFile->restore();

        // Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'receipt',
            'action' => 'restore_pdf',
            'description' => 'Restored PDF file: ' . basename($receiptFile->file_path),
            'metadata' => [
                'receipt_id' => $receiptFile->receipt_id,
                'file_path' => $receiptFile->file_path,
                'receipt_file_id' => $receiptFileId
            ]
        ]);

        return response()->json(['message' => 'PDF file restored successfully']);

    } catch (\Exception $e) {
        Log::error("Failed to restore PDF file ID: $receiptFileId", [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json(['error' => 'Failed to restore PDF file'], 500);
    }
}

/**
 * Permanently delete a PDF file (also removes physical file)
 */
public function emptyTrash(Request $request)
{
    try {
        $trashedFiles = ReceiptFile::onlyTrashed()->get();
        $count = 0;
        
        foreach ($trashedFiles as $receiptFile) {
            // Delete physical file
            $storagePath = str_replace('storage/', '', $receiptFile->file_path);
            if (\Storage::disk('public')->exists($storagePath)) {
                \Storage::disk('public')->delete($storagePath);
            }
            
            // Permanently delete record
            $receiptFile->forceDelete();
            $count++;
        }
        
        Log::info("Emptied trash - permanently deleted {$count} PDFs");
        
        return response()->json([
            'message' => "Trash emptied successfully. {$count} PDFs permanently deleted.",
            'success' => true
        ]);
        
    } catch (\Exception $e) {
        Log::error("Error emptying trash: " . $e->getMessage());
        
        return response()->json([
            'error' => 'Failed to empty trash.',
            'success' => false
        ], 500);
    }
}
public function bulkDeletePDFs(Request $request)
{
    $request->validate([
        'ids' => 'required|array',
        'ids.*' => 'exists:receipt_files,id'
    ]);
    
    try {
        $count = ReceiptFile::whereIn('id', $request->ids)->delete();
        
        Log::info("Bulk deleted {$count} PDFs");
        
        return response()->json([
            'message' => "{$count} PDFs have been moved to trash successfully.",
            'success' => true
        ]);
        
    } catch (\Exception $e) {
        Log::error("Error bulk deleting PDFs: " . $e->getMessage());
        
        return response()->json([
            'error' => 'Failed to delete selected PDFs.',
            'success' => false
        ], 500);
    }
}
public function forceDeletePDF($receiptFileId)
{
    try {
        $receiptFile = ReceiptFile::withTrashed()->find($receiptFileId);
        
        if (!$receiptFile) {
            return response()->json(['error' => 'PDF file not found'], 404);
        }

        // Get file path before deletion
        $filePath = $receiptFile->file_path;
        $physicalPath = str_replace('storage/', '', $filePath);

        // Permanently delete the record
        $receiptFile->forceDelete();

        // Optionally delete the physical file
        if (Storage::disk('public')->exists($physicalPath)) {
            Storage::disk('public')->delete($physicalPath);
        }

        // Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'receipt',
            'action' => 'force_delete_pdf',
            'description' => 'Permanently deleted PDF file: ' . basename($filePath),
            'metadata' => [
                'receipt_id' => $receiptFile->receipt_id,
                'file_path' => $filePath,
                'receipt_file_id' => $receiptFileId
            ]
        ]);

        return response()->json(['message' => 'PDF file permanently deleted']);

    } catch (\Exception $e) {
        Log::error("Failed to permanently delete PDF file ID: $receiptFileId", [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json(['error' => 'Failed to permanently delete PDF file'], 500);
    }
}
public function getAllPDFs($receiptId, $includeTrashed = false)
{
    $query = ReceiptFile::where('receipt_id', $receiptId);
    
    if ($includeTrashed) {
        $query->withTrashed();
    }
    
    return $query->orderByDesc('created_at')->get();
}


public function getTrashedPDFs($receiptId)
{
    try {
        $trashedPdfs = ReceiptFile::onlyTrashed()
            ->where('receipt_id', $receiptId)
            ->orderByDesc('deleted_at')
            ->get();

        return response()->json([
            'trashed_pdfs' => $trashedPdfs,
            'count' => $trashedPdfs->count()
        ]);

    } catch (\Exception $e) {
        Log::error("Failed to get trashed PDFs for receipt ID: $receiptId", [
            'error' => $e->getMessage()
        ]);
        
        return response()->json(['error' => 'Failed to get trashed PDFs'], 500);
    }
}

/**
 * Bulk restore multiple PDF files
 */
public function bulkRestorePDFs(Request $request)
{
    $request->validate([
        'receipt_file_ids' => 'required|array',
        'receipt_file_ids.*' => 'exists:receipt_files,id'
    ]);

    try {
        $restoredCount = 0;
        
        foreach ($request->receipt_file_ids as $receiptFileId) {
            $receiptFile = ReceiptFile::withTrashed()->find($receiptFileId);
            
            if ($receiptFile && $receiptFile->trashed()) {
                $receiptFile->restore();
                $restoredCount++;
            }
        }

        // Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'receipt',
            'action' => 'bulk_restore_pdf',
            'description' => "Bulk restored {$restoredCount} PDF files",
            'metadata' => [
                'receipt_file_ids' => $request->receipt_file_ids,
                'restored_count' => $restoredCount
            ]
        ]);

        return response()->json([
            'message' => "Successfully restored {$restoredCount} PDF files",
            'restored_count' => $restoredCount
        ]);

    } catch (\Exception $e) {
        Log::error("Failed to bulk restore PDFs", [
            'error' => $e->getMessage(),
            'receipt_file_ids' => $request->receipt_file_ids
        ]);
        
        return response()->json(['error' => 'Failed to restore PDF files'], 500);
    }
}

/**
 * Bulk permanently delete multiple PDF files
 */
public function bulkForceDeletePDFs(Request $request)
{
    $request->validate([
        'receipt_file_ids' => 'required|array',
        'receipt_file_ids.*' => 'exists:receipt_files,id'
    ]);

    try {
        $deletedCount = 0;
        $deletedFiles = [];
        
        foreach ($request->receipt_file_ids as $receiptFileId) {
            $receiptFile = ReceiptFile::withTrashed()->find($receiptFileId);
            
            if ($receiptFile) {
                $filePath = $receiptFile->file_path;
                $physicalPath = str_replace('storage/', '', $filePath);
                
                // Store info before deletion
                $deletedFiles[] = [
                    'id' => $receiptFileId,
                    'path' => $filePath,
                    'receipt_id' => $receiptFile->receipt_id
                ];
                
                // Permanently delete the record
                $receiptFile->forceDelete();
                
                // Delete physical file
                if (Storage::disk('public')->exists($physicalPath)) {
                    Storage::disk('public')->delete($physicalPath);
                }
                
                $deletedCount++;
            }
        }

        // Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'receipt',
            'action' => 'bulk_force_delete_pdf',
            'description' => "Bulk permanently deleted {$deletedCount} PDF files",
            'metadata' => [
                'deleted_files' => $deletedFiles,
                'deleted_count' => $deletedCount
            ]
        ]);

        return response()->json([
            'message' => "Successfully deleted {$deletedCount} PDF files permanently",
            'deleted_count' => $deletedCount
        ]);

    } catch (\Exception $e) {
        Log::error("Failed to bulk force delete PDFs", [
            'error' => $e->getMessage(),
            'receipt_file_ids' => $request->receipt_file_ids
        ]);
        
        return response()->json(['error' => 'Failed to delete PDF files'], 500);
    }
}

/**
 * Clean up old trashed files (can be run via cron job)
 */
public function cleanupOldTrashedPDFs($daysOld = 30)
{
    try {
        $cutoffDate = now()->subDays($daysOld);
        
        $oldTrashedFiles = ReceiptFile::onlyTrashed()
            ->where('deleted_at', '<', $cutoffDate)
            ->get();

        $deletedCount = 0;
        
        foreach ($oldTrashedFiles as $file) {
            $physicalPath = str_replace('storage/', '', $file->file_path);
            
            // Delete physical file
            if (Storage::disk('public')->exists($physicalPath)) {
                Storage::disk('public')->delete($physicalPath);
            }
            
            // Permanently delete record
            $file->forceDelete();
            $deletedCount++;
        }

        Log::info("Cleaned up {$deletedCount} old trashed PDF files older than {$daysOld} days");

        return response()->json([
            'message' => "Successfully cleaned up {$deletedCount} old trashed files",
            'deleted_count' => $deletedCount
        ]);

    } catch (\Exception $e) {
        Log::error("Failed to cleanup old trashed PDFs", [
            'error' => $e->getMessage()
        ]);
        
        return response()->json(['error' => 'Failed to cleanup old files'], 500);
    }
}

/**
 * Get PDF statistics
 */
public function getPDFStats($receiptId = null)
{
    try {
        $query = ReceiptFile::withTrashed();
        
        if ($receiptId) {
            $query->where('receipt_id', $receiptId);
        }
        
        $stats = [
            'total' => $query->count(),
            'active' => $query->whereNull('deleted_at')->count(),
            'trashed' => $query->whereNotNull('deleted_at')->count(),
            'disk_usage' => 0
        ];
        
        // Calculate disk usage for active files
        $activeFiles = $query->whereNull('deleted_at')->get();
        foreach ($activeFiles as $file) {
            $physicalPath = str_replace('storage/', '', $file->file_path);
            $fullPath = storage_path('app/public/' . $physicalPath);
            
            if (file_exists($fullPath)) {
                $stats['disk_usage'] += filesize($fullPath);
            }
        }
        
        // Convert bytes to MB
        $stats['disk_usage_mb'] = round($stats['disk_usage'] / 1024 / 1024, 2);
        
        return response()->json($stats);

    } catch (\Exception $e) {
        Log::error("Failed to get PDF statistics", [
            'error' => $e->getMessage(),
            'receipt_id' => $receiptId
        ]);
        
        return response()->json(['error' => 'Failed to get statistics'], 500);
    }
}

// Add this to your controller method (modify your existing getPdf method)
public function getPdf($invoiceId)
{
    // Your existing code remains the same until the return statements...
    
    // Log the invoice_id we're searching for
    Log::info("Attempting to get receipts for invoice_id: {$invoiceId}");

    // Step 1: Get all receipts for the given invoice_id
    $receipts = Receipt::with(['receiptItems', 'client', 'receiptMedia', 'invoice'])
                    ->where('invoice_id', $invoiceId)
                    ->orderByDesc('created_at')
                    ->get();

    if ($receipts->isEmpty()) {
        Log::info("No receipts found for invoice_id: {$invoiceId}");
        return view('pdf.invoicepdfview', [
            'pdfPath' => null,
            'fileName' => null,
            'noData' => true,
            'allPdfs' => collect(),
            'activePaginatedPdfs' => null,
            'trashedPaginatedPdfs' => null,
        ]);
    }

    // Get the invoice to access invoice_no
    $invoice = $receipts->first()->invoice;
    $invoiceNo = $invoice ? $invoice->invoice_no : "INV-{$invoiceId}";

    // Get all receipt IDs associated with this invoice
    $receiptIds = $receipts->pluck('id');
    Log::info("Found receipts for invoice_id: {$invoiceId}, receipt_ids: " . implode(', ', $receiptIds->toArray()));

    // Get all PDFs (including soft deleted ones)
    $allPdfs = ReceiptFile::withTrashed()
                    ->whereIn('receipt_id', $receiptIds)
                    ->orderByDesc('created_at')
                    ->get();

    // Separate active and trashed PDFs
    $activePdfs = $allPdfs->whereNull('deleted_at');
    $trashedPdfs = $allPdfs->whereNotNull('deleted_at');

    // Paginate separately for active and trashed PDFs
    $perPage = 10;
    $currentPage = request()->get('page', 1);
    $trashedPage = request()->get('trashed_page', 1);

    // Create paginated collection for active PDFs
    $activePaginatedPdfs = new \Illuminate\Pagination\LengthAwarePaginator(
        $activePdfs->forPage($currentPage, $perPage),
        $activePdfs->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'pageName' => 'page']
    );

    // Create paginated collection for trashed PDFs
    $trashedPaginatedPdfs = new \Illuminate\Pagination\LengthAwarePaginator(
        $trashedPdfs->forPage($trashedPage, $perPage),
        $trashedPdfs->count(),
        $perPage,
        $trashedPage,
        ['path' => request()->url(), 'pageName' => 'trashed_page']
    );

    // AJAX REQUEST HANDLING - Add this section
    if (request()->ajax()) {
        $ajaxType = request()->get('ajax');
        
        if ($ajaxType === 'active_pdfs') {
            return view('pdf.partials.active-pdfs', [
                'activePaginatedPdfs' => $activePaginatedPdfs,
                'activePdfs' => $activePdfs->count(),
                'fileName' => basename($allPdfs->first()->file_path ?? ''),
            ])->render();
        }
        
        if ($ajaxType === 'trashed_pdfs') {
            return view('pdf.partials.trashed-pdfs', [
                'trashedPaginatedPdfs' => $trashedPaginatedPdfs,
                'trashedPdfs' => $trashedPdfs->count(),
            ])->render();
        }
    }

    // Check if we need to generate a new PDF or use existing one
    $existingPdf = $activePdfs->first();
    
    if ($existingPdf && \Storage::disk('public')->exists(str_replace('storage/', '', $existingPdf->file_path))) {
        // Use existing PDF
        Log::info("Using existing PDF for invoice_id: {$invoiceId}, file: {$existingPdf->file_path}");
        return view('pdf.invoicepdfview', [
            'pdfPath' => asset($existingPdf->file_path),
            'fileName' => basename($existingPdf->file_path),
            'noData' => false,
            'allPdfs' => $allPdfs,
            'activePaginatedPdfs' => $activePaginatedPdfs,
            'trashedPaginatedPdfs' => $trashedPaginatedPdfs,
            'totalPdfs' => $allPdfs->count(),
            'activePdfs' => $activePdfs->count(),
            'trashedPdfs' => $trashedPdfs->count(),
        ]);
    } else {
        // Generate new PDF only if no existing PDF found or file doesn't exist
        Log::info("Generating NEW PDF for invoice_id: {$invoiceId} with invoice_no: {$invoiceNo}");
        $pdfResult = $this->generateNewPdf($receipts->first(), $invoiceNo, $receiptIds, $allPdfs);
        
        // Refresh the collections after PDF generation
        $allPdfs = ReceiptFile::withTrashed()
                        ->whereIn('receipt_id', $receiptIds)
                        ->orderByDesc('created_at')
                        ->get();
        
        $activePdfs = $allPdfs->whereNull('deleted_at');
        $trashedPdfs = $allPdfs->whereNotNull('deleted_at');

        // Recreate paginated collections with updated data
        $activePaginatedPdfs = new \Illuminate\Pagination\LengthAwarePaginator(
            $activePdfs->forPage($currentPage, $perPage),
            $activePdfs->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        $trashedPaginatedPdfs = new \Illuminate\Pagination\LengthAwarePaginator(
            $trashedPdfs->forPage($trashedPage, $perPage),
            $trashedPdfs->count(),
            $perPage,
            $trashedPage,
            ['path' => request()->url(), 'pageName' => 'trashed_page']
        );
        
        // Add pagination data to the view
        $pdfResult['activePaginatedPdfs'] = $activePaginatedPdfs;
        $pdfResult['trashedPaginatedPdfs'] = $trashedPaginatedPdfs;
        $pdfResult['totalPdfs'] = $allPdfs->count();
        $pdfResult['activePdfs'] = $activePdfs->count();
        $pdfResult['trashedPdfs'] = $trashedPdfs->count();
        
        return view('pdf.invoicepdfview', $pdfResult);
    }
}
/**
 * Process receipt media to avoid duplicates and handle errors
 */
private function processReceiptMedia($receipt)
{
    $processedMedia = [];
    
    if (!$receipt->receiptMedia || $receipt->receiptMedia->count() === 0) {
        Log::info("No media found for receipt ID: {$receipt->id}");
        return $processedMedia;
    }
    
    // Create a unique collection to avoid duplicates
    $uniqueMedia = $receipt->receiptMedia->unique('receipt_media');
    
    Log::info("Original media count: {$receipt->receiptMedia->count()}, Unique media count: {$uniqueMedia->count()}");
    
    foreach ($uniqueMedia as $index => $media) {
        $fullPath = storage_path('app/public/' . $media->receipt_media);
        $isImage = $this->isImageFile($media->receipt_media);
        $exists = file_exists($fullPath);
        
        // Skip if file doesn't exist or path is empty
        if (!$exists || empty($media->receipt_media)) {
            Log::warning("Skipping media - File not found or empty path: {$media->receipt_media}");
            continue;
        }
        
        $processedMedia[] = [
            'original' => $media,
            'index' => $index,
            'path' => $media->receipt_media,
            'full_path' => $fullPath,
            'is_image' => $isImage,
            'exists' => $exists,
            'filename' => basename($media->receipt_media),
            'extension' => strtolower(pathinfo($media->receipt_media, PATHINFO_EXTENSION))
        ];
        
        Log::info("Added media {$index}: Path={$media->receipt_media}, IsImage={$isImage}, Exists={$exists}");
    }
    
    Log::info("Final processed media count: " . count($processedMedia));
    return $processedMedia;
}

/**
 * Helper method to check if file is an image
 */


/**
 * Get the next version number for the invoice
 */
public function getMyInvoices()
{
    try {
        // Get invoice IDs from tasks assigned to current user
        $invoiceIds = Task::where('assigned_to', Auth::id())
            ->with('invoices')
            ->get()
            ->flatMap(function ($task) {
                return $task->invoices->pluck('id');
            })
            ->unique();

        // Get invoices with client relationship
        $invoices = Invoice::with('client')
            ->whereIn('id', $invoiceIds)
            ->get();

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
        // Validate the request
        $request->validate([
            'gross_month' => 'required|date_format:Y-m|before_or_equal:' . now()->addYear()->format('Y-m')
        ]);

        // Convert Y-m to Y-m-d format for database storage
        $grossMonthFormatted = $request->gross_month . '-01';

        $invoice = Invoice::findOrFail($id);
        $oldGrossMonth = $invoice->gross_month;
        $invoice->gross_month = $grossMonthFormatted; // Use the formatted date
        $invoice->save();

        // Enhanced activity logging
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'Invoice',
            'action' => 'Update Gross Month',
            'description' => 'Updated gross month for Invoice #' . $invoice->invoice_no . ' from ' . 
                           ($oldGrossMonth ? \Carbon\Carbon::parse($oldGrossMonth)->format('M Y') : 'N/A') . 
                           ' to ' . \Carbon\Carbon::parse($request->gross_month)->format('M Y'),
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_no' => $invoice->invoice_no,
                'old_gross_month' => $oldGrossMonth,
                'new_gross_month' => $grossMonthFormatted, // Use formatted date
                'input_value' => $request->gross_month, // Keep original input for reference
                'updated_at' => now()->toISOString(),
            ],
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Gross month updated successfully.',
            'data' => [
                'formatted_date' => \Carbon\Carbon::parse($grossMonthFormatted)->format('M Y'),
                'invoice_id' => $invoice->id
            ]
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Validation failed.',
            'errors' => $e->errors()
        ], 422);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Invoice not found.'
        ], 404);
    } catch (\Exception $e) {
        \Log::error('Failed to update gross month: ' . $e->getMessage(), [
            'invoice_id' => $id,
            'user_id' => auth()->id(),
            'gross_month' => $request->gross_month
        ]);
        
        return response()->json([
            'success' => false, 
            'message' => 'Failed to update gross month. Please try again.'
        ], 500);
    }
}


}
