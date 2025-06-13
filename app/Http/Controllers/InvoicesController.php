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
            'gross_month' => 'required|in:January,February,March,April,May,June,July,August,September,October,November,December',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $invoice = new Invoice();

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
            
            $newMediaFiles[] = [
                'filename' => $filename,
                'path' => $path,
                'description' => $media->description ?? null,
            ];
            
            Log::info('Saved new receipt media', [
                'filename' => $filename, 
                'path' => $path,
                'has_description' => isset($media->description)
            ]);
        }
        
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
    // Retrieve the receipt along with its related items, client, and receipt media
    $receipt = Receipt::with([
        'receiptItems', 
        'client', 
        'receiptMedia', 
        'bankAccount',
        'invoice.client.address',
        'invoice.companyAddress'  // Add this line to load company address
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
    
    // Log company address info for debugging
    if ($receipt->invoice && $receipt->invoice->companyAddress) {
        Log::info('Company address info:', $receipt->invoice->companyAddress->toArray());
    } else {
        Log::info('No company address found for this receipt.');
    }
    
    // Get invoice number for filename
    $invoiceNo = $receipt->invoice ? $receipt->invoice->invoice_no : "INV-{$receipt->invoice_id}";
    
    // Get all existing files for this receipt to determine version
    $existingFiles = ReceiptFile::where('receipt_id', $receiptId)
                                ->orderByDesc('created_at')
                                ->get();
    
    // Calculate the next version number
    $nextVersion = $this->getNextVersionNumber($invoiceNo, $existingFiles);
    
    // Generate filename with invoice number and version
    $fileName = "{$invoiceNo}_ver_{$nextVersion}.pdf";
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

/**
 * Get the next version number for the invoice
 */
private function getNextVersionNumber($invoiceNo, $existingFiles)
{
    $versions = [];
    
    // Extract version numbers from existing files
    foreach ($existingFiles as $file) {
        $fileName = basename($file->file_path);
        
        // Match pattern: {invoice_no}_ver_{version}.pdf
        if (preg_match('/' . preg_quote($invoiceNo, '/') . '_ver_(\d+\.\d+)\.pdf$/', $fileName, $matches)) {
            $versions[] = (float) $matches[1];
        }
    }
    
    // If no versions found, start with 1.0
    if (empty($versions)) {
        return '1.0';
    }
    
    // Get the highest version and increment
    $maxVersion = max($versions);
    $nextVersion = $maxVersion + 0.1;
    
    // Format to one decimal place
    return number_format($nextVersion, 1);
}


    public function getPdf($invoiceId)
{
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
        ]);
    }

    // Get the invoice to access invoice_no
    $invoice = $receipts->first()->invoice;
    $invoiceNo = $invoice ? $invoice->invoice_no : "INV-{$invoiceId}";

    // Get all receipt IDs associated with this invoice
    $receiptIds = $receipts->pluck('id');
    Log::info("Found receipts for invoice_id: {$invoiceId}, receipt_ids: " . implode(', ', $receiptIds->toArray()));

    // Step 2: Get all files associated with these receipts
    $receiptFiles = ReceiptFile::whereIn('receipt_id', $receiptIds)
                            ->orderByDesc('created_at')
                            ->get();

    Log::info("Found " . $receiptFiles->count() . " files for receipt_ids: " . implode(', ', $receiptIds->toArray()));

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
    $latestFile = $receiptFiles->first();
    Log::info("Found latest file for receipt_id: {$latestFile->receipt_id}, file: {$latestFile->file_path}");

    // Check if the file exists in storage
    if (!Storage::disk('public')->exists(str_replace('storage/', '', $latestFile->file_path))) {
        
        // Calculate the next version number
        $nextVersion = $this->getNextVersionNumber($invoiceNo, $receiptFiles);
        
        // Create filename with invoice number and version
        $fileName = "{$invoiceNo}_ver_{$nextVersion}.pdf";
        $relativePath = 'receipts/' . $fileName;
        $publicUrl = asset('storage/' . $relativePath);

        // Generate the PDF
        $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', ['receipt' => $receipts->first()]);
        Storage::disk('public')->put($relativePath, $pdf->output());

        // Save a new entry
        ReceiptFile::create([
            'receipt_id' => $receipts->first()->id,
            'file_path' => 'storage/' . $relativePath,
        ]);

        Log::info("Generated new PDF for invoice ID: {$invoiceId} with filename: {$fileName}");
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
        'allPdfs' => $receiptFiles
    ]);
}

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
        $invoice = Invoice::findOrFail($id);
        $invoice->gross_month = $request->gross_month;
        $invoice->save();

        // ✅ Log the activity
        Activity::create([
            'user_id' => auth()->id(), // Or session('id') if you're not using Laravel auth
            'type' => 'Invoice',
            'action' => 'Update Gross Month',
            'description' => 'Updated gross month for Invoice #' . $invoice->invoice_no,
            'metadata' => [
                'invoice_id' => $invoice->id,
                'new_gross_month' => $request->gross_month,
            ],
        ]);

        return response()->json(['success' => true, 'message' => 'Gross month updated successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Failed to update gross month.'], 500);
    }
}

}
