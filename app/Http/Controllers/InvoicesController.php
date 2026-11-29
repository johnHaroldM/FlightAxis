<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\BankAccount;
use App\Models\Client;
use App\Models\CompanyAddress;
use App\Models\Invoice;
use App\Models\InvoiceSeries;
use App\Models\Receipt;
use App\Models\ReceiptFile;
use App\Models\ReceiptItem;
use App\Models\ReceiptMedia;
use App\Models\Task;
use App\Models\TaskInvoice;
use App\Services\CurrencyConversionService;
use App\Support\InvoiceAccess;
use App\Support\StoredFiles;
use Barryvdh\DomPDF\PDF;
use App\Traits\ChecksDynamicPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

    /**
     * Ownership rule for invoices (see InvoiceAccess): admins may act on any invoice,
     * everyone else only on invoices they created.
     */
    private function canAccessInvoice(?Invoice $invoice): bool
    {
        return InvoiceAccess::invoice(auth()->user(), $invoice);
    }

    private function authorizeInvoice(?Invoice $invoice): void
    {
        abort_unless($this->canAccessInvoice($invoice), 403, 'Unauthorized action.');
    }

    /** Receipts and their PDFs are authorized through the invoice they belong to. */
    private function canAccessReceipt($receiptId): bool
    {
        return InvoiceAccess::receipt(auth()->user(), $receiptId);
    }

    /** Restrict an invoice query to the current user's invoices unless they are an admin. */
    private function onlyOwnInvoices($query)
    {
        $user = auth()->user();

        return $user && $user->isAdmin() ? $query : $query->where('user_id', optional($user)->id);
    }

    /** Restrict a ReceiptFile query to files of the current user's invoices unless they are an admin. */
    private function onlyOwnReceiptFiles($query)
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return $query;
        }

        return $query->whereHas('receipt', function ($receipt) use ($user) {
            $receipt->whereHas('invoice', fn ($invoice) => $invoice->withTrashed()->where('user_id', optional($user)->id));
        });
    }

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

    // Filter by status (multiple selection)
    if ($request->has('statuses') && is_array($request->statuses) && count($request->statuses) > 0) {
        Log::info('Status filter detected:', ['statuses' => $request->statuses]);
        $query->whereIn('status', $request->statuses);
    } elseif ($request->has('status') && $request->status != '') {
        // Fallback for single status
        Log::info('Single status filter detected:', ['status' => $request->status]);
        $query->where('status', $request->status);
    }

    // Filter by currency
    if ($request->has('currency') && $request->currency != '') {
        Log::info('Currency filter detected:', ['currency' => $request->currency]);
        $query->where('currency', $request->currency);
    }

    // Filter by date issued (from date)
    if ($request->has('date_from') && $request->date_from != '') {
        Log::info('Date from filter detected:', ['date_from' => $request->date_from]);
        $query->whereDate('date_issued', '>=', $request->date_from);
    }

    // Filter by date issued (to date)
    if ($request->has('date_to') && $request->date_to != '') {
        Log::info('Date to filter detected:', ['date_to' => $request->date_to]);
        $query->whereDate('date_issued', '<=', $request->date_to);
    }

    // Filter by gross month
    if ($request->has('gross_month') && $request->gross_month != '') {
        Log::info('Gross month filter detected:', ['gross_month' => $request->gross_month]);
        $query->where('gross_month', $request->gross_month);
    }

    // Filter by amount range
    if ($request->has('amount_min') && $request->amount_min != '') {
        Log::info('Amount min filter detected:', ['amount_min' => $request->amount_min]);
        $query->where('amount', '>=', floatval($request->amount_min));
    }

    if ($request->has('amount_max') && $request->amount_max != '') {
        Log::info('Amount max filter detected:', ['amount_max' => $request->amount_max]);
        $query->where('amount', '<=', floatval($request->amount_max));
    }

    // Filter by expenses range
    if ($request->has('expenses_min') && $request->expenses_min != '') {
        Log::info('Expenses min filter detected:', ['expenses_min' => $request->expenses_min]);
        $query->where('expenses', '>=', floatval($request->expenses_min));
    }

    if ($request->has('expenses_max') && $request->expenses_max != '') {
        Log::info('Expenses max filter detected:', ['expenses_max' => $request->expenses_max]);
        $query->where('expenses', '<=', floatval($request->expenses_max));
    }

    // Filter by revenue range
    if ($request->has('revenue_min') && $request->revenue_min != '') {
        Log::info('Revenue min filter detected:', ['revenue_min' => $request->revenue_min]);
        $query->where('revenue', '>=', floatval($request->revenue_min));
    }

    // Handle sorting
    $sortBy = $request->get('sort_by', 'created_at'); // Default sort by created_at
    $sortDirection = $request->get('sort_direction', 'desc'); // Default descending
    
    // Validate sort parameters
    $allowedSortFields = ['created_at', 'invoice_no', 'client_name', 'status', 'amount', 'due_date', 'date_issued', 'currency', 'expenses', 'revenue'];
    $allowedDirections = ['asc', 'desc'];
    
    if (!in_array($sortBy, $allowedSortFields)) {
        $sortBy = 'created_at';
    }
    
    if (!in_array($sortDirection, $allowedDirections)) {
        $sortDirection = 'desc';
    }

    // Apply sorting
    if ($sortBy === 'client_name') {
        // Sort by related client name
        $query->leftJoin('client', 'invoices.client_id', '=', 'client.id')
              ->orderBy('client.client_name', $sortDirection)
              ->select('invoices.*');
    } else {
        // Sort by invoice fields
        $query->orderBy($sortBy, $sortDirection);
    }

    Log::info('Sorting applied:', ['sort_by' => $sortBy, 'direction' => $sortDirection]);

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
    public function createNew()
{
    // Generate a temporary session ID for the draft invoice
    $draftId = 'draft_' . uniqid();
    
    // Create draft invoice data in session
    $draftInvoice = [
        'id' => $draftId,
        'invoice_no' => $this->generateTempInvoiceNumber(),
        'date_issued' => now()->toDateString(),
        'user_id' => auth()->id(),
        'status' => 'draft',
        'currency' => 'USD', // default currency
        'amount' => 0,
        'is_draft' => true,
        'created_at' => now()->toISOString(),
    ];
    
    // Store in session
    session()->put("invoice_draft_{$draftId}", $draftInvoice);
    
    // Also keep track of all draft IDs for cleanup
    $draftIds = session()->get('invoice_draft_ids', []);
    $draftIds[] = $draftId;
    session()->put('invoice_draft_ids', $draftIds);
    // Test the checking method directly
//$exists = InvoiceSeries::isInvoiceNumberUsed('F', 1, 2025);
//dd($exists); // Should return true if F0012025 exists in your database

// Check what's actually in your invoices table
//$invoices = DB::table('invoices')->pluck('invoice_no');
//dd($invoices->toArray()); // See all invoice numbers
    // Redirect to the creation form with the draft ID
    return redirect()->route('invoices.create', ['draft_id' => $draftId]);
}
private function generateTempInvoiceNumber($series = null)
{
    $invoiceData = InvoiceSeries::getNextNumber($series);
    
    return $invoiceData['series'] . 
           str_pad($invoiceData['number'], 3, '0', STR_PAD_LEFT) . 
           $invoiceData['year'];
}


/**
 * Get draft invoice from session
 */
public function getDraftInvoice($draftId)
{
    $draft = session()->get("invoice_draft_{$draftId}");

    Log::info("Fetching draft invoice", [
        'draftId' => $draftId,
        'session_key' => "invoice_draft_{$draftId}",
        'draft' => $draft
    ]);

    return $draft;
}

/**
 * Update draft invoice in session
 */
public function updateDraftInvoice($draftId, $data)
{
    $draft = session()->get("invoice_draft_{$draftId}", []);
    $draft = array_merge($draft, $data);
    $draft['updated_at'] = now()->toISOString();
    
    session()->put("invoice_draft_{$draftId}", $draft);
    return $draft;
}

/**
 * Save draft invoice to database
 */
public function saveDraftInvoice(Request $request, $draftId)
{
    try {
        DB::beginTransaction();
        
        // Get draft from session
        $draftData = $this->getDraftInvoice($draftId);
        
        if (!$draftData) {
            throw new \Exception('Draft invoice not found in session');
        }
        
        // Validate the draft data
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'date_issued' => 'required|date',
            'status' => 'required|string',
            // Add other validation rules as needed
        ]);
        
        // Remove draft-specific fields and prepare for database
        $invoiceData = array_merge($draftData, $validated);
        unset($invoiceData['id'], $invoiceData['is_draft']);
        
        // Don't set invoice_no here - let the Invoice model's boot method handle it
        // Or if you want to be explicit:
        // $invoiceNumberData = InvoiceSeries::getNextAvailableNumber();
        // $invoiceData['invoice_no'] = $invoiceNumberData['formatted'];
        
        // Create the actual invoice (boot method will handle invoice_no generation)
        $invoice = Invoice::create($invoiceData);
        
        // Clean up session
        $this->cleanupDraft($draftId);
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Invoice saved successfully',
            'invoice' => $invoice,
            'redirect' => route('invoices.show', $invoice->id)
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saving draft invoice', [
            'draft_id' => $draftId,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => $this->errorMessage($e, 'Error saving invoice.')
        ], 500);
    }
}

/**
 * Clean up draft from session
 */
private function cleanupDraft($draftId)
{
    // Remove the draft data
    session()->forget("invoice_draft_{$draftId}");
    
    // Update the draft IDs list
    $draftIds = session()->get('invoice_draft_ids', []);
    $draftIds = array_filter($draftIds, function($id) use ($draftId) {
        return $id !== $draftId;
    });
    session()->put('invoice_draft_ids', $draftIds);
}

/**
 * Discard draft invoice
 */
public function discardDraft($draftId)
{
    $this->cleanupDraft($draftId);
    
    return response()->json([
        'success' => true,
        'message' => 'Draft discarded successfully',
        'redirect' => route('invoices.index')
    ]);
}

/**
 * Auto-save draft invoice (for periodic saves)
 */
public function autoSaveDraft(Request $request, $draftId)
{
    try {
        $data = $request->only([
            'client_id', 'description', 'amount', 'currency', 
            'date_issued', 'status', 'expenses', 'revenue',
            'special_mention', 'company_address_id'
        ]);
        
        $draft = $this->updateDraftInvoice($draftId, $data);
        
        return response()->json([
            'success' => true,
            'message' => 'Draft auto-saved',
            'draft' => $draft
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error auto-saving draft', [
            'draft_id' => $draftId,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error auto-saving draft'
        ], 500);
    }
}

/**
 * Clean up old drafts (call this periodically or on login)
 */
public function cleanupOldDrafts()
{
    $draftIds = session()->get('invoice_draft_ids', []);
    $cutoffTime = now()->subHours(24); // Remove drafts older than 24 hours
    
    foreach ($draftIds as $key => $draftId) {
        $draft = session()->get("invoice_draft_{$draftId}");
        
        if (!$draft) {
            unset($draftIds[$key]);
            continue;
        }
        
        $createdAt = \Carbon\Carbon::parse($draft['created_at']);
        
        if ($createdAt->lt($cutoffTime)) {
            session()->forget("invoice_draft_{$draftId}");
            unset($draftIds[$key]);
        }
    }
    
    session()->put('invoice_draft_ids', array_values($draftIds));
}

  public function create(Request $request)
{
    $invoiceId = $request->input('id');
    $draftId = $request->get('draft_id');

    $invoice = null;
    $receipt = null;
    $isDraft = false;

    if ($draftId) {
        $draftData = $this->getDraftInvoice($draftId);

        if ($draftData) {
            $isDraft = true;
            $invoice = (object) $draftData;
        } else {
            return redirect()->route('invoices.createNew');
        }
    }

    if (!$invoice && $invoiceId) {
        $invoice = Invoice::with(['client.address'])->find($invoiceId);

        if (!$invoice) {
            return redirect()->route('invoices.index')->with('error', 'Invoice not found');
        }

        $receipt = Receipt::with(['receiptItems', 'client.address', 'receiptMedia'])
            ->where('invoice_id', $invoiceId)
            ->latest('created_at')
            ->first();

        Log::info($receipt);
    }

    // ❗ Only redirect if neither a draft nor an invoice was loaded
    if (!$invoice) {
        return redirect()->route('invoices.createNew');
    }

    $clients = Client::all();
    $bankAccounts = BankAccount::all();
    $companyAddresses = CompanyAddress::all();

    return view('invoices.creation', compact(
        'clients',
        'invoice',
        'isDraft',
        'invoiceId',
        'receipt',
        'bankAccounts',
        'companyAddresses'
    ));
}

public function Modalcreate($task_id)
{
    // Validate task exists
    $task = Task::find($task_id);
    if (!$task) {
        abort(404, 'Task not found');
    }
    
    // Get the invoice linked to this task through the TaskInvoice pivot table
    $taskInvoice = TaskInvoice::where('task_id', $task_id)->first();
    
    $invoice = null;
    $invoiceId = null;
    $receipt = null;
    $isDraft = false;
    $invoiceTasks = collect();
    
    if ($taskInvoice) {
        // Task is linked to an invoice - load existing invoice data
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
                'tasks_count' => $invoiceTasks->count()
            ]);
        } else {
            Log::warning('TaskInvoice relationship exists but Invoice not found', [
                'task_id' => $task_id,
                'invoice_id' => $invoiceId
            ]);
        }
    } else {
        // Task is not linked to any invoice - create a new draft invoice object
        $tempInvoiceNumber = $this->generateTempInvoiceNumber();
        
        $invoice = (object) [
            'id' => null,
            'invoice_no' => $tempInvoiceNumber,
            'date_issued' => now()->toDateString(),
            'user_id' => auth()->id(),
            'status' => 'draft',
            'currency' => 'USD',
            'amount' => 0,
            'is_draft' => true,
        ];
        
        $isDraft = true;
        
        Log::info('Task is not linked to any invoice - creating new draft', [
            'task_id' => $task_id,
            'temp_invoice_number' => $tempInvoiceNumber
        ]);
    }
    
    // Only redirect if no invoice was loaded
    if (!$invoice) {
        return redirect()->route('invoices.createNew');
    }
    
    $clients = Client::all();
    $bankAccounts = BankAccount::all();
    $companyAddresses = CompanyAddress::all();
    
    // Use the same view as regular create, but pass task-specific data
    return view('invoices.creation', compact(
        'clients',
        'invoice',
        'isDraft',
        'invoiceId',
        'receipt',
        'bankAccounts',
        'companyAddresses',
        'task_id',
        'task',
        'invoiceTasks'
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
        $this->authorizeInvoice($invoice);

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

        if (! $this->canAccessInvoice($invoice)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $oldExpenses = $invoice->expenses;
        $newExpenses = $request->expenses ?? 0;
        
        // Get amount directly from the invoice
        $grandTotal = $invoice->amount ?? 0;
        \Log::info('Invoice amount: ' . $grandTotal);
       
        // Update expenses
        $invoice->expenses = $newExpenses;
        
        // Calculate new revenue (amount minus expenses)
        $invoice->revenue = $grandTotal - $newExpenses;
        
        
       
        \Log::info('New Revenue calculated: ' . $invoice->revenue);
        
        $invoice->save();
        
        // ✅ Log the activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => 'Invoice',
            'action' => 'Update Expenses',
            'description' => 'Updated expenses for Invoice #' . $invoice->invoice_no,
            'metadata' => [
                'invoice_id' => $invoice->id,
                'old_expenses' => $oldExpenses,
                'new_expenses' => $newExpenses,
                'invoice_amount' => $grandTotal,
                'updated_revenue' => $invoice->revenue,
            ],
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Expenses updated and invoice amount recalculated successfully',
            'data' => [
                'expenses' => $newExpenses,
                'amount' => $grandTotal,
                'revenue' => $invoice->revenue,
            ]
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Update expenses error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update expenses',
            'error' => $this->errorMessage($e)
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
        $this->authorizeInvoice($invoice);

        $validator = Validator::make($request->all(), [
            'invoice_no' => 'required|unique:invoices,invoice_no,' . $id,
            'date_issued' => 'required|date',
            'client_id' => 'required|exists:client,id',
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


// Add this method to your existing InvoiceController

public function bulkDelete(Request $request)
{
    try {
        // Validate the request
        $request->validate([
            'invoice_ids' => 'required|array|min:1',
            'invoice_ids.*' => 'required|integer|exists:invoices,id'
        ]);

        $invoiceIds = $request->input('invoice_ids');
        
        // Check if user has permission to delete invoices
        // Uncomment this if you want to check permissions
        // if (!userHasPermission('delete_invoice')) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'You do not have permission to delete invoices.'
        //     ], 403);
        // }

        // Get invoices to be deleted (for logging purposes if needed).
        // Non-admins can only delete their own invoices; other IDs are ignored.
        $invoices = $this->onlyOwnInvoices(Invoice::whereIn('id', $invoiceIds))->get();

        if ($invoices->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No invoices found to delete.'
            ], 404);
        }

        // Delete the invoices
        $deletedCount = Invoice::whereIn('id', $invoices->pluck('id'))->delete();

        // Log the bulk deletion if you have logging enabled
        // Log::info('Bulk invoice deletion', [
        //     'user_id' => auth()->id(),
        //     'deleted_count' => $deletedCount,
        //     'invoice_ids' => $invoiceIds
        // ]);

        return response()->json([
            'success' => true,
            'message' => $deletedCount . ' invoice(s) deleted successfully.',
            'deleted_count' => $deletedCount
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid data provided.',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        // Log the error
        \Log::error('Bulk invoice deletion failed: ' . $e->getMessage(), [
            'invoice_ids' => $request->input('invoice_ids'),
            'user_id' => auth()->id() ?? 'unknown'
        ]);

        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting invoices. Please try again.'
        ], 500);
    }
}

// Keep your existing destroy method as is
public function destroy($id)
{
    $invoice = Invoice::findOrFail($id);
    $this->authorizeInvoice($invoice);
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

    // Return the filtered table using consolidated component
    $tableRows = view('invoices.table', compact('invoices'))->render();
    $pagination = $invoices->links();

    return response()->json([
        'tableRows' => $tableRows,
        'pagination' => $pagination
    ]);
}

  public function getDeletedInvoices(Request $request)
{
    // Get the search query and page number
    $search = $request->get('search', '');
    $page = $request->get('page', 1);
    
    // Build the query for soft-deleted invoices (non-admins only see their own, like the main list)
    $query = $this->onlyOwnInvoices(Invoice::onlyTrashed()->with('client'));
    
    // Apply search filter if provided
    if (!empty($search)) {
        $query->where(function($q) use ($search) {
            $q->where('invoice_no', 'like', "%{$search}%")
              ->orWhere('amount', 'like', "%{$search}%")
              ->orWhere('status', 'like', "%{$search}%")
              ->orWhere('currency', 'like', "%{$search}%")
              ->orWhereHas('client', function($clientQuery) use ($search) {
                  $clientQuery->where('client_name', 'like', "%{$search}%");
              });
        });
    }
    
    // Apply pagination (10 items per page)
    $deletedInvoices = $query->orderBy('created_at', 'desc')->paginate(10);
    
    // If it's an AJAX request, return JSON with HTML
    if ($request->ajax()) {
        return response()->json([
            'html' => view('invoices.deleted-table', [
                'deletedInvoices' => $deletedInvoices,
                'search' => $search
            ])->render()
        ]);
    }
    
    // For non-AJAX requests, return the view directly
    return view('invoices.deleted-table', [
        'deletedInvoices' => $deletedInvoices,
        'search' => $search
    ]);
}
    
    public function restore($id)
    {
        $invoice = Invoice::onlyTrashed()->findOrFail($id);
        $this->authorizeInvoice($invoice);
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
        $this->authorizeInvoice($invoice);

        // Update the status
        $invoice->status = $request->status;
        $invoice->save();
    
        return response()->json(['success' => true, 'message' => 'Invoice status updated successfully.']);
    }
    public function filterInvoices(Request $request)
    {
        // Non-admins only see their own invoices, like the main list.
        $query = $this->onlyOwnInvoices(Invoice::with('client'));
        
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
        
        $invoices = $query->paginate(10);
        
        return view('invoices.table', compact('invoices'))->render();
    }
    public function storeReceipt(Request $request)
{
    Log::info('File upload check', [
        'hasFile' => $request->hasFile('receipt_media'),
        'allFiles' => $request->allFiles(),
        'fileCount' => $request->file('receipt_media') ? count($request->file('receipt_media')) : 0
    ]);

    try {
        $validated = $this->validateReceiptRequest($request);
    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors(),
        ], 422);
    }

    // Check authentication
    if (!Auth::check()) {
        Log::warning('User not authenticated for receipt operation');
        return response()->json([
            'success' => false,
            'message' => 'User not authenticated',
        ], 401);
    }

    // Check if this is a draft invoice
    $draftId = $request->get('draft_id');
    
    if ($draftId) {
        // Handle draft invoice - store receipt data in session
        return $this->storeReceiptForDraft($request, $draftId, $validated);
    }

    // Original flow for existing invoices
    $invoice = $this->findExistingInvoice($request);
    
    if ($invoice) {
        Log::info('Found existing invoice - proceeding with update', [
            'invoice_id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no
        ]);
        return $this->updateInvoiceWithReceipt($request, $invoice, $validated);
    } else {
        Log::info('No existing invoice found - proceeding with create', [
            'invoice_no' => $request->invoice_no,
            'user_id' => Auth::id()
        ]);
        return $this->createInvoiceWithReceipt($request, $validated);
    }
}
private function storeReceiptForDraft(Request $request, $draftId, $validated)
{
    try {
        // Get existing draft
        $draft = $this->getDraftInvoice($draftId);
        
        if (!$draft) {
            throw new \Exception('Draft invoice not found');
        }
        
        // Prepare receipt data for session storage
        $receiptData = [
            'client_id' => $request->client_id,
            'trip_reference' => $request->trip_reference,
            'operator' => $request->operator,
            'aircraft_type' => $request->aircraft_type,
            'aircraft_registry' => $request->aircraft_registry,
            'remarks' => $request->remarks,
            'payment_terms' => $request->payment_terms,
            'currency' => $request->currency,
            'grand_total' => $request->grand_total,
            'bank_account_id' => $request->bank_account_id,
            'items' => []
        ];
        
        // Add receipt items
        for ($i = 0; $i < count($request->descriptions); $i++) {
            $receiptData['items'][] = [
                'description' => $request->descriptions[$i],
                'currency' => $request->item_currencies[$i],
                'unit_price' => $request->unit_prices[$i],
                'quantity' => $request->units[$i],
                'rate' => $request->rates[$i],
            ];
        }
        
        // Update draft with receipt data
        $draft['receipt'] = $receiptData;
        $this->updateDraftInvoice($draftId, $draft);
        
        return response()->json([
            'success' => true,
            'message' => 'Receipt data saved to draft',
            'is_draft' => true
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error storing receipt for draft', [
            'draft_id' => $draftId,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => $this->errorMessage($e, 'Error saving receipt data.')
        ], 500);
    }
}
/**
 * Validate the receipt request data
 */
private function validateReceiptRequest(Request $request)
{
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
        'receipt_media.*' => 'Image is too large',
    ];

    return $request->validate([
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
        'receipt_media.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        'media_descriptions' => 'nullable|array',
        'media_descriptions.*' => 'nullable|string|max:255',
        'existing_media' => 'nullable|array',
        'existing_media.*' => 'nullable|integer|exists:receipt_media,id',
        'existing_media_desc' => 'nullable|array',
        'existing_media_desc.*' => 'nullable|string|max:255',
        'deleted_media' => 'nullable|array',
        'deleted_media.*' => 'nullable|integer|exists:receipt_media,id',
        'bank_account_id' => 'required|exists:bank_accounts,id',
        'task_id' => 'nullable|integer|exists:tasks,id',
        'company_address_id' => 'required|exists:company_addresses,id'
    ], $customMessages);
}

/**
 * Find existing invoice based on request data
 */
private function findExistingInvoice(Request $request)
{
    Log::info('Looking for existing invoice', [
        'invoice_no' => $request->invoice_no,
        'user_id' => Auth::id()
    ]);

    $invoice = null;

    // First, try to find by invoice_no if provided
    if (!empty($request->invoice_no)) {
        $invoice = Invoice::where('invoice_no', $request->invoice_no)
                         ->where('user_id', Auth::id())
                         ->first();
    }

    // If still not found and we have an invoice ID, try by ID
    if (!$invoice && $request->filled('invoice_id')) {
        $invoice = Invoice::where('id', $request->invoice_id)
                         ->where('user_id', Auth::id())
                         ->first();
    }

    Log::info('Invoice search result', [
        'found' => $invoice ? 'yes' : 'no',
        'invoice_id' => $invoice ? $invoice->id : null,
        'invoice_no' => $invoice ? $invoice->invoice_no : null,
        'existing_user_id' => $invoice ? $invoice->user_id : null,
        'current_user_id' => Auth::id()
    ]);

    return $invoice;
}

/**
 * Create new invoice with receipt
 */
private function createInvoiceWithReceipt(Request $request, array $validated)
{
    DB::beginTransaction();

    try {
        Log::info('Creating new invoice and receipt');

        // Create new invoice
        $invoice = $this->createNewInvoice($request);
        
        // Handle task linking for new invoice
        $this->handleTaskLinking($request, $invoice, true);
        
        // Create receipt and process all related data
        $receipt = $this->createReceiptWithItems($request, $invoice);
        
        // Process currency conversion and update invoice
        $conversionResult = $this->processCurrencyConversion($request, $invoice, $receipt);
        
        // Handle media files
        $mediaResult = $this->handleMediaFiles($request, $receipt);
        
        DB::commit();
        
        Log::info("Transaction committed successfully - new invoice and receipt created");
        
        return $this->buildSuccessResponse($invoice, $receipt, $conversionResult, $mediaResult, true, false, $request);
        
    } catch (\Exception $e) {
        return $this->handleTransactionError($e, $request, 'create');
    }
}

/**
 * Update existing invoice with new receipt
 */
private function updateInvoiceWithReceipt(Request $request, Invoice $invoice, array $validated)
{
    DB::beginTransaction();

    try {
        Log::info('Updating existing invoice with new receipt', [
            'invoice_id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no
        ]);

        // Store original values for activity logging
        $originalValues = $this->captureOriginalInvoiceValues($invoice);
        
        // Deactivate existing receipt items
        $this->deactivateExistingReceiptItems($invoice);
        
        // Update invoice with new data
        $this->updateExistingInvoice($request, $invoice);
        
        // Handle task linking for existing invoice
        $this->handleTaskLinking($request, $invoice, false);
        
        // Create new receipt with items
        $receipt = $this->createReceiptWithItems($request, $invoice);
        
        // Process currency conversion and update invoice
        $conversionResult = $this->processCurrencyConversion($request, $invoice, $receipt);
        
        // Handle media files
        $mediaResult = $this->handleMediaFiles($request, $receipt);
        
        // Log detailed changes
        $this->logInvoiceChanges($originalValues, $invoice, $receipt);
        
        DB::commit();
        
        Log::info("Transaction committed successfully - invoice updated with new receipt");
        
        return $this->buildSuccessResponse($invoice, $receipt, $conversionResult, $mediaResult, false, true, $request);
        
    } catch (\Exception $e) {
        return $this->handleTransactionError($e, $request, 'update');
    }
}

/**
 * Create a new invoice record
 */
private function createNewInvoice(Request $request)
{
    $invoice = new Invoice();
    
    if (!empty($request->invoice_no)) {
        $invoice->invoice_no = $request->invoice_no;
    }
    
    $invoice->client_id = $request->client_id;
    $invoice->company_address_id = $request->company_address_id;
    $invoice->date_issued = $request->date_issued;
    $invoice->currency = $request->currency;
    
    // Enhanced VAT support
    $invoice->subtotal = $request->subtotal ?? $request->grand_total;
    $invoice->vat_amount = $request->vat_amount ?? 0;
    $invoice->include_vat = $request->include_vat ?? false;
    $invoice->amount = $request->grand_total;
    $invoice->status = 'billed';
    $invoice->expenses = 0;
    $invoice->special_mention = $request->input('special_mention');
    $invoice->user_id = Auth::id();
    $invoice->save();

    Log::info('Created new invoice', [
        'invoice_id' => $invoice->id,
        'invoice_no' => $invoice->invoice_no,
        'client_id' => $invoice->client_id,
        'user_id' => $invoice->user_id,
        'include_vat' => $invoice->include_vat,
        'vat_amount' => $invoice->vat_amount
    ]);

    // Enhanced activity log
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'invoice',
        'action' => 'created',
        'description' => "Created new invoice #{$invoice->id} for client ID {$request->client_id}",
        'metadata' => [
            'invoice_id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no,
            'client_id' => $request->client_id,
            'subtotal' => $invoice->subtotal,
            'vat_amount' => $invoice->vat_amount,
            'include_vat' => $invoice->include_vat,
            'amount' => $request->grand_total,
            'currency' => $request->currency,
            'date_issued' => $request->date_issued,
            'company_address_id' => $request->company_address_id,
            'special_mention' => $request->input('special_mention'),
        ]
    ]);

    return $invoice;
}
/**
 * Update existing invoice with new data
 */
private function updateExistingInvoice(Request $request, Invoice $invoice)
{
    if (!empty($request->invoice_no)) {
        $invoice->invoice_no = $request->invoice_no;
    }
    
    $invoice->client_id = $request->client_id;
    $invoice->company_address_id = $request->company_address_id;
    $invoice->date_issued = $request->date_issued;
    $invoice->currency = $request->currency;
    
    // Add VAT support for updates
    $invoice->subtotal = $request->subtotal ?? $request->grand_total;
    $invoice->vat_amount = $request->vat_amount ?? 0;
    $invoice->include_vat = $request->include_vat ?? false;
    $invoice->amount = $request->grand_total;
    
    $invoice->special_mention = $request->input('special_mention');
    $invoice->save();

    Log::info('Updated existing invoice', [
        'invoice_id' => $invoice->id,
        'invoice_no' => $invoice->invoice_no,
        'include_vat' => $invoice->include_vat,
        'vat_amount' => $invoice->vat_amount
    ]);

    // Log activity for update
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'invoice',
        'action' => 'updated',
        'description' => "Updated invoice #{$invoice->id}",
        'metadata' => [
            'invoice_id' => $invoice->id,
            'invoice_no' => $invoice->invoice_no,
            'client_id' => $request->client_id,
            'subtotal' => $invoice->subtotal,
            'vat_amount' => $invoice->vat_amount,
            'include_vat' => $invoice->include_vat,
            'amount' => $request->grand_total,
            'currency' => $request->currency,
            'date_issued' => $request->date_issued,
        ]
    ]);
}

/**
 * Capture original invoice values for change tracking
 */
private function captureOriginalInvoiceValues(Invoice $invoice)
{
    return [
        'invoice_no' => $invoice->invoice_no,
        'client_id' => $invoice->client_id,
        'amount' => $invoice->amount,
        'currency' => $invoice->currency,
        'date_issued' => $invoice->date_issued,
        'company_address_id' => $invoice->company_address_id,
        'special_mention' => $invoice->special_mention,
    ];
}

/**
 * Deactivate existing receipt items for the invoice
 */
private function deactivateExistingReceiptItems(Invoice $invoice)
{
    $receiptIds = Receipt::where('invoice_id', $invoice->id)->pluck('id');
    
    if (count($receiptIds) > 0) {
        ReceiptItem::whereIn('receipt_id', $receiptIds)
            ->update(['active_flag' => false]);
        
        Log::info('Marked previous receipt items as inactive', ['invoice_id' => $invoice->id]);
    }
}

/**
 * Handle task-invoice relationship
 */
private function handleTaskLinking(Request $request, Invoice $invoice, bool $isNewInvoice)
{
    if (!$request->filled('task_id')) {
        return;
    }

    $task = Task::find($request->task_id);
    
    if (!$task) {
        Log::warning('Task not found for linking', ['task_id' => $request->task_id]);
        return;
    }

    // Check if relationship already exists
    $existingRelation = TaskInvoice::where('task_id', $request->task_id)
                                 ->where('invoice_id', $invoice->id)
                                 ->first();
    
    if ($existingRelation) {
        Log::info('Task-invoice relationship already exists', [
            'task_id' => $request->task_id,
            'invoice_id' => $invoice->id
        ]);
        return;
    }

    TaskInvoice::create([
        'task_id' => $request->task_id,
        'invoice_id' => $invoice->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    Log::info('Created task-invoice relationship', [
        'task_id' => $request->task_id,
        'invoice_id' => $invoice->id,
        'is_new_invoice' => $isNewInvoice
    ]);
    
    // Log activity
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'invoice',
        'action' => 'task_linked',
        'description' => "Linked invoice #{$invoice->id} to task #{$request->task_id}",
        'metadata' => [
            'invoice_id' => $invoice->id,
            'task_id' => $request->task_id,
            'is_new_invoice' => $isNewInvoice
        ]
    ]);
}

/**
 * Create receipt with items
 */
private function createReceiptWithItems(Request $request, Invoice $invoice)
{
    // Get bank account
    $bankAccount = DB::table('bank_accounts')->where('id', $request->bank_account_id)->first();
    
    if (!$bankAccount) {
        throw new \Exception("Invalid bank account ID: {$request->bank_account_id}");
    }

    // Create receipt
    $receipt = new Receipt();
    $receipt->invoice_id = $invoice->id;
    $receipt->client_id = $request->client_id;
    $receipt->trip_reference = $request->trip_reference;
    $receipt->operator = $request->operator;
    $receipt->aircraft_type = $request->aircraft_type;
    $receipt->aircraft_registry = $request->aircraft_registry;
    $receipt->remarks = $request->remarks;
    $receipt->payment_terms = $request->payment_terms;
    $receipt->currency = $request->currency;
    
    // Add VAT support
    $receipt->subtotal = $request->subtotal ?? $request->grand_total;
    $receipt->vat_amount = $request->vat_amount ?? 0;
    $receipt->include_vat = $request->include_vat ?? false;
    $receipt->grand_total = $request->grand_total;
    
    $receipt->bank_account_id = $bankAccount->id;
    $receipt->save();

    Log::info('Created new receipt', ['receipt_id' => $receipt->id]);

    // Enhanced activity log with VAT info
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
            'subtotal' => $receipt->subtotal,
            'vat_amount' => $receipt->vat_amount,
            'include_vat' => $receipt->include_vat,
            'grand_total' => $request->grand_total,
            'currency' => $request->currency,
            'bank_account_id' => $bankAccount->id,
        ]
    ]);

    // Create receipt items
    $this->createReceiptItems($request, $receipt);

    return $receipt;
}

/**
 * Create receipt items
 */
private function createReceiptItems(Request $request, Receipt $receipt)
{
    $receiptItemsData = [];
    
    for ($i = 0; $i < count($request->descriptions); $i++) {
        $item = new ReceiptItem();
        $item->receipt_id = $receipt->id;
        $item->description = $request->descriptions[$i];
        $item->currency = $request->item_currencies[$i];
        $item->unit_price = $request->unit_prices[$i];
        $item->quantity = $request->units[$i];
        $item->rate = $request->rates[$i];
        $item->active_flag = true;
        $item->save();
        
        $receiptItemsData[] = [
            'description' => $item->description,
            'currency' => $item->currency,
            'unit_price' => $item->unit_price,
            'quantity' => $item->quantity,
            'rate' => $item->rate,
        ];
        
        Log::info('Saved receipt item', [
            'index' => $i, 
            'description' => $item->description,
            'price' => $item->unit_price,
            'currency' => $item->currency
        ]);
    }
    
    // Log activity for receipt items
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'receipt',
        'action' => 'items_created',
        'description' => "Added " . count($receiptItemsData) . " items to receipt #{$receipt->id}",
        'metadata' => [
            'receipt_id' => $receipt->id,
            'items_count' => count($receiptItemsData),
            'items' => $receiptItemsData,
        ]
    ]);
}

/**
 * Process currency conversion and update invoice
 */
private function processCurrencyConversion(Request $request, Invoice $invoice, Receipt $receipt)
{
    $currencyService = app(CurrencyConversionService::class);
    $currency = $request->currency;
    $grandTotal = $request->grand_total;
    
    // Convert grand total to USD
    $grandTotalConversionResult = $currencyService->convert($grandTotal, $currency, 'USD');
    $totalUsdEquivalent = $grandTotalConversionResult['converted_amount'];
    
    // Store currency conversion record
    $receipt->currencyConversions()->create([
        'from_currency' => $currency,
        'original_amount' => $grandTotal,
        'to_currency' => 'USD',
        'converted_amount' => $totalUsdEquivalent,
        'exchange_rate' => $grandTotalConversionResult['exchange_rate'],
        'converted_at' => now(),
    ]);
    
    Log::info('Currency conversion completed', [
        'from_currency' => $currency,
        'amount' => $grandTotal,
        'usd_equivalent' => $totalUsdEquivalent,
        'exchange_rate' => $grandTotalConversionResult['exchange_rate'],
    ]);

    // Update invoice with USD calculations
    $grandTotalInUsd = ($currency !== 'USD') ? $totalUsdEquivalent : $grandTotal;
    $revenue = $grandTotalInUsd - $invoice->expenses;
    
    $invoice->revenue = $revenue;
    $invoice->save();
    
    Log::info('Invoice updated with revenue calculation', [
        'invoice_id' => $invoice->id,
        'revenue_usd' => $revenue,
        'expenses_usd' => $invoice->expenses,
        'total_usd' => $grandTotalInUsd
    ]);

    return [
        'total_usd_equivalent' => $totalUsdEquivalent,
        'exchange_rate' => $grandTotalConversionResult['exchange_rate']
    ];
}

/**
 * Handle media files (both existing and new)
 */
private function handleMediaFiles(Request $request, Receipt $receipt)
{
    $result = [
        'existing_updated' => 0,
        'new_uploaded' => 0,
        'new_files' => [],
        'deleted_count' => 0
    ];

    // Handle deleted media first
    if ($request->has('deleted_media') && is_array($request->deleted_media)) {
        foreach ($request->deleted_media as $mediaId) {
            $media = ReceiptMedia::find($mediaId);
            
            if ($media && $media->receipt_id === $receipt->id) {
                // Delete the file from storage
                if ($media->receipt_media && StoredFiles::exists($media->receipt_media)) {
                    StoredFiles::delete($media->receipt_media);
                    
                    Log::info('Deleted media file from storage', [
                        'media_id' => $mediaId,
                        'path' => $media->receipt_media
                    ]);
                }
                
                // Delete the database record
                $media->delete();
                $result['deleted_count']++;
                
                Log::info('Deleted receipt media record', [
                    'media_id' => $mediaId,
                    'receipt_id' => $receipt->id
                ]);
                
                // Log activity
                Activity::create([
                    'user_id' => Auth::id(),
                    'type' => 'receipt',
                    'action' => 'media_deleted',
                    'description' => "Deleted receipt media #{$mediaId}",
                    'metadata' => [
                        'receipt_id' => $receipt->id,
                        'media_id' => $mediaId,
                        'file_path' => $media->receipt_media,
                    ]
                ]);
            }
        }
    }

    // Handle existing media updates
    if ($request->has('existing_media') && is_array($request->existing_media)) {
        foreach ($request->existing_media as $mediaId) {
            $existingMedia = ReceiptMedia::find($mediaId);
            
            if ($existingMedia && $request->has('existing_media_desc') && 
                isset($request->existing_media_desc[$mediaId])) {
                
                $oldDescription = $existingMedia->description;
                $existingMedia->description = $request->existing_media_desc[$mediaId];
                $existingMedia->save();
                
                $result['existing_updated']++;
                
                Log::info('Updated existing media description', [
                    'media_id' => $mediaId,
                    'old_description' => $oldDescription,
                    'new_description' => $request->existing_media_desc[$mediaId]
                ]);
                
                // Log activity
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

    // Handle new media uploads
    if ($request->hasFile('receipt_media')) {
        $uploadBatchId = uniqid('batch_', true);
        
        Log::info('Starting media upload batch', [
            'receipt_id' => $receipt->id,
            'batch_id' => $uploadBatchId,
            'file_count' => count($request->file('receipt_media'))
        ]);
        
        foreach ($request->file('receipt_media') as $index => $file) {
            try {
                $mediaData = $this->processNewMediaFile($file, $index, $request, $receipt, $uploadBatchId);
                if ($mediaData) {
                    $result['new_files'][] = $mediaData;
                    $result['new_uploaded']++;
                }
            } catch (\Exception $e) {
                Log::error('Failed to process media file', [
                    'receipt_id' => $receipt->id,
                    'index' => $index,
                    'error' => $e->getMessage(),
                    'batch_id' => $uploadBatchId
                ]);
            }
        }
        
        // Log activity for new uploads
        if ($result['new_uploaded'] > 0) {
            Activity::create([
                'user_id' => Auth::id(),
                'type' => 'receipt',
                'action' => 'media_uploaded',
                'description' => "Uploaded {$result['new_uploaded']} media file(s) for receipt #{$receipt->id}",
                'metadata' => [
                    'receipt_id' => $receipt->id,
                    'files_count' => $result['new_uploaded'],
                    'files' => $result['new_files'],
                    'upload_batch_id' => $uploadBatchId
                ]
            ]);
        }
    }

    return $result;
}

/**
 * Process a single new media file
 */
private function processNewMediaFile($file, $index, Request $request, Receipt $receipt, $uploadBatchId)
{
    // Generate unique filename. The extension comes from the file's real content (validation limits it
    // to jpeg/png/pdf): the client-supplied one let image data be stored as e.g. .html on the public disk.
    $extension = $file->extension();
    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    $filename = $originalName . '_' . uniqid() . '_' . microtime(true) . '.' . $extension;
    
    // Store the file on the private disk; it is served through an authorized route (StoredFileController).
    $path = $file->storeAs('receipt_media', $filename, StoredFiles::DISK);
    
    // Check for duplicates
    if ($this->isDuplicateMedia($receipt, $path, $originalName)) {
        Log::warning('Duplicate media detected, skipping', [
            'receipt_id' => $receipt->id,
            'original_name' => $originalName,
            'batch_id' => $uploadBatchId
        ]);
        return null;
    }
    
    // Create media record
    $media = new ReceiptMedia();
    $media->receipt_media = $path;
    $media->receipt_id = $receipt->id;
    
    if ($request->has('media_descriptions') && isset($request->media_descriptions[$index])) {
        $media->description = $request->media_descriptions[$index];
    }
    
    $media->save();
    
    Log::info('Saved new receipt media', [
        'media_id' => $media->id,
        'filename' => $filename,
        'path' => $path,
        'batch_id' => $uploadBatchId
    ]);
    
    return [
        'filename' => $filename,
        'path' => $path,
        'description' => $media->description ?? null,
        'media_id' => $media->id,
    ];
}

/**
 * Check if media file is duplicate
 */
private function isDuplicateMedia(Receipt $receipt, $path, $originalName)
{
    // Check exact path
    $existingByPath = ReceiptMedia::where('receipt_id', $receipt->id)
        ->where('receipt_media', $path)
        ->exists();
        
    if ($existingByPath) {
        return true;
    }
    
    // Check recent similar names
    $recentDuplicate = ReceiptMedia::where('receipt_id', $receipt->id)
        ->where('receipt_media', 'like', '%' . $originalName . '%')
        ->where('created_at', '>', now()->subMinutes(5))
        ->exists();
        
    return $recentDuplicate;
}

/**
 * Log detailed invoice changes
 */
private function logInvoiceChanges(array $originalValues, Invoice $invoice, Receipt $receipt)
{
    $changes = [];
    
    foreach ($originalValues as $field => $originalValue) {
        $currentValue = $invoice->$field;
        if ($originalValue !== $currentValue) {
            $changes[$field] = [
                'from' => $originalValue,
                'to' => $currentValue
            ];
        }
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
                'revenue_usd' => $invoice->revenue,
            ]
        ]);
    }
}

/**
 * Build success response
 */
private function buildSuccessResponse(Invoice $invoice, Receipt $receipt, array $conversionResult, array $mediaResult, bool $isNewInvoice, bool $isEditingInvoice, Request $request)
{
    $response = [
        'success' => true,
        'message' => $isNewInvoice ? "Receipt and new invoice created successfully" : "Receipt created and invoice updated successfully",
        'receipt_id' => $receipt->id,
        'invoice_id' => $invoice->id,
        'is_new_invoice' => $isNewInvoice,
        'is_editing_invoice' => $isEditingInvoice,
        'original_amount' => $request->grand_total,
        'currency' => $request->currency,
        'usd_equivalent' => $conversionResult['total_usd_equivalent'],
        'exchange_rate' => $conversionResult['exchange_rate'],
        'media_uploaded' => $mediaResult['new_uploaded'],
        'existing_media_updated' => $mediaResult['existing_updated']
    ];
    
    // Add task linking info if applicable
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
}

/**
 * Handle transaction errors
 */
private function handleTransactionError(\Exception $e, Request $request, string $operation)
{
    DB::rollBack();
    
    Log::error("Transaction failed during {$operation}", [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
        'task_id' => $request->input('task_id'),
        'invoice_no' => $request->input('invoice_no'),
    ]);

    // Log activity for failed operation
    Activity::create([
        'user_id' => Auth::id(),
        'type' => 'invoice',
        'action' => $operation . '_failed',
        'description' => "Failed to {$operation} invoice/receipt: " . $e->getMessage(),
        'metadata' => [
            'error_message' => $e->getMessage(),
            'operation' => $operation,
            'task_id' => $request->input('task_id'),
            'client_id' => $request->input('client_id'),
            'invoice_no' => $request->input('invoice_no'),
        ]
    ]);

    return response()->json([
        'success' => false,
        'message' => "Failed to {$operation} receipt",
        'error' => $this->errorMessage($e)
    ], 500);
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

    abort_unless($this->canAccessReceipt($receipt->id), 403, 'Unauthorized action.');

    // Log media info for debugging
    Log::info("Receipt Media Count: " . $receipt->receiptMedia->count());
    foreach ($receipt->receiptMedia as $index => $media) {
        Log::info("Media {$index}: {$media->receipt_media}, Exists: " . (StoredFiles::exists($media->receipt_media) ? 'YES' : 'NO'));
    }

    // Log only IDs: full bank-account records (account numbers) must not end up in log files.
    if ($receipt->bankAccount) {
        Log::info('Bank account used for receipt PDF', ['bank_account_id' => $receipt->bankAccount->id]);
    } else {
        Log::info('No bank account info found for this receipt.');
    }

    if ($receipt->invoice && $receipt->invoice->companyAddress) {
        Log::info('Company address used for receipt PDF', ['company_address_id' => $receipt->invoice->companyAddress->id]);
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
            $fullStoragePath = StoredFiles::newPath($relativePath);

            Log::info("Generating NEW PDF version {$nextVersion} for invoice {$invoiceNo}");

            // Pre-process media to avoid issues during PDF generation
            $processedMedia = [];
            foreach ($receipt->receiptMedia as $index => $media) {
                $fullPath = StoredFiles::absolutePath($media->receipt_media);
                $isImage = $this->isImageFile($media->receipt_media);
                $exists = $fullPath !== null;
                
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
            $pdf->getDomPDF()->getOptions()->set('isPhpEnabled', false); // no template uses inline PHP; keep DomPDF from ever executing it
            $pdf->getDomPDF()->getOptions()->set('debugKeepTemp', false);
            
            // Load view with processed data
            $pdf->loadView('pdf.invoice', $viewData);
            
            // Generate PDF output
            $pdfOutput = $pdf->output();
            
            // Save to private storage (served through StoredFileController, never as a public file)
            StoredFiles::put($relativePath, $pdfOutput);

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
        
        return abort(500, $this->errorMessage($e, 'PDF generation failed.'));
    }
}
private function getNextVersionNumber($invoiceNo, $existingFiles)
{
    $maxVersion = 0;
    foreach ($existingFiles as $file) {
        if (preg_match('/ver_(\d+)\.pdf$/', $file->file_path, $matches)) {
            $version = (int) $matches[1];
            if ($version > $maxVersion) {
                $maxVersion = $version;
            }
        }
    }

    // $existingFiles skips trashed versions, whose files are still on disk (and can be restored).
    // Never reuse a filename that exists, or generating a PDF would overwrite that version.
    $next = $maxVersion + 1;
    while (StoredFiles::exists("receipts/{$invoiceNo}_ver_{$next}.pdf")) {
        $next++;
    }

    return $next;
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
        $pdf->getDomPDF()->getOptions()->set('isPhpEnabled', false); // no template uses inline PHP; keep DomPDF from ever executing it
        $pdf->getDomPDF()->getOptions()->set('debugKeepTemp', false);
        
        $pdf->loadView('pdf.invoice', $viewData);
        $pdfOutput = $pdf->output();
        
        StoredFiles::put($relativePath, $pdfOutput);

        // Save a new entry
        $newFile = ReceiptFile::create([
            'receipt_id' => $targetReceipt->id,
            'file_path' => 'storage/' . $relativePath,
        ]);
        $pdfUrl = route('files.invoice-pdf', $newFile);

        Log::info("Generated new PDF version {$nextVersion} for invoice with filename: {$fileName}, media count: " . count($processedMedia));
        
        // Get updated file list for the view (including the new file)
        $allFiles = ReceiptFile::whereIn('receipt_id', $receiptIds)
                            ->orderByDesc('created_at')
                            ->get();
        
        return view('pdf.invoicepdfview', [
            'pdfPath' => $pdfUrl,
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
            'error' => $this->errorMessage($e, 'PDF generation failed.')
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

        if (! $this->canAccessReceipt($receiptFile->receipt_id)) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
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

        if (! $this->canAccessReceipt($receiptFile->receipt_id)) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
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
public function bulkPermanentDelete(Request $request)
{
    try {
        $invoiceIds = $request->input('invoice_ids', []);
        
        if (empty($invoiceIds) || !is_array($invoiceIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No invoices selected for deletion.'
            ], 400);
        }
        
        Log::info("Attempting bulk permanent delete for invoices: " . implode(', ', $invoiceIds));
        
        // Validate invoice IDs
        $invoiceIds = array_filter($invoiceIds, 'is_numeric');
        
        if (empty($invoiceIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid invoice IDs provided.'
            ], 400);
        }
        
        // Find all soft-deleted invoices that belong to the user
        $invoices = Invoice::onlyTrashed()
            ->with(['client' => function($query) {
                $query->withTrashed(); // Include soft-deleted clients
            }])
            ->whereIn('id', $invoiceIds)
            ->where(function($query) {
                // Only allow user's own invoices or admin can delete all
                if (!auth()->user()->isAdmin()) {
                    $query->where('user_id', auth()->user()->id);
                }
            })
            ->get();
            
        if ($invoices->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No eligible invoices found for deletion.'
            ], 404);
        }
        
        $deletedCount = 0;
        $errors = [];
        
        foreach ($invoices as $invoice) {
            try {
                Log::info("Processing bulk deletion for invoice: {$invoice->invoice_no}");
                
                // Clean up related records
                $this->cleanupRelatedRecords($invoice);
                
                // Perform permanent deletion
                if ($invoice->forceDelete()) {
                    $deletedCount++;
                    Log::info("Successfully deleted invoice: {$invoice->invoice_no}");
                } else {
                    $errors[] = "Failed to delete invoice: {$invoice->invoice_no}";
                }
                
            } catch (\Exception $e) {
                Log::error("Error deleting invoice {$invoice->invoice_no}: " . $e->getMessage());
                $errors[] = $this->errorMessage($e, "Error deleting invoice {$invoice->invoice_no}.");
            }
        }
        
        // Prepare response message
        $message = "Successfully deleted {$deletedCount} invoice(s).";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', array_slice($errors, 0, 3));
            if (count($errors) > 3) {
                $message .= " and " . (count($errors) - 3) . " more.";
            }
        }
        
        return response()->json([
            'success' => $deletedCount > 0,
            'message' => $message,
            'deleted_count' => $deletedCount,
            'errors' => $errors
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error in bulk permanent delete: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred during bulk deletion.'
        ], 500);
    }
}
public function bulkRestore(Request $request)
{
    try {
        $invoiceIds = $request->input('invoice_ids', []);
        
        if (empty($invoiceIds) || !is_array($invoiceIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No invoices selected for restoration.'
            ], 400);
        }
        
        Log::info("Attempting bulk restore for invoices: " . implode(', ', $invoiceIds));
        
        // Validate invoice IDs
        $invoiceIds = array_filter($invoiceIds, 'is_numeric');
        
        if (empty($invoiceIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid invoice IDs provided.'
            ], 400);
        }
        
        // Find all soft-deleted invoices that belong to the user
        $invoices = Invoice::onlyTrashed()
            ->whereIn('id', $invoiceIds)
            ->where(function($query) {
                // Only allow user's own invoices or admin can restore all
                if (!auth()->user()->isAdmin()) {
                    $query->where('user_id', auth()->user()->id);
                }
            })
            ->get();
            
        if ($invoices->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No eligible invoices found for restoration.'
            ], 404);
        }
        
        $restoredCount = 0;
        $errors = [];
        
        foreach ($invoices as $invoice) {
            try {
                Log::info("Processing bulk restore for invoice: {$invoice->invoice_no}");
                
                // Restore the invoice
                if ($invoice->restore()) {
                    $restoredCount++;
                    Log::info("Successfully restored invoice: {$invoice->invoice_no}");
                    
                    // Log activity (optional)
                    if (class_exists('App\Models\Activity')) {
                        Activity::create([
                            'user_id' => auth()->id(),
                            'type' => 'invoice',
                            'action' => 'bulk_restore',
                            'description' => 'Bulk restored invoice: ' . $invoice->invoice_no,
                            'metadata' => [
                                'invoice_id' => $invoice->id,
                                'invoice_no' => $invoice->invoice_no
                            ]
                        ]);
                    }
                } else {
                    $errors[] = "Failed to restore invoice: {$invoice->invoice_no}";
                }
                
            } catch (\Exception $e) {
                Log::error("Error restoring invoice {$invoice->invoice_no}: " . $e->getMessage());
                $errors[] = $this->errorMessage($e, "Error restoring invoice {$invoice->invoice_no}.");
            }
        }
        
        // Prepare response message
        $message = "Successfully restored {$restoredCount} invoice(s).";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', array_slice($errors, 0, 3));
            if (count($errors) > 3) {
                $message .= " and " . (count($errors) - 3) . " more.";
            }
        }
        
        return response()->json([
            'success' => $restoredCount > 0,
            'message' => $message,
            'restored_count' => $restoredCount,
            'errors' => $errors
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error in bulk restore: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred during bulk restoration.'
        ], 500);
    }
}
/**
 * Permanently delete a PDF file (also removes physical file)
 */
public function emptyTrash(Request $request)
{
    try {
        // Non-admins only empty the trash of their own invoices' PDFs.
        $trashedFiles = $this->onlyOwnReceiptFiles(ReceiptFile::onlyTrashed())->get();
        $count = 0;
        
        foreach ($trashedFiles as $receiptFile) {
            // Delete physical file
            StoredFiles::delete($receiptFile->file_path);
            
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
        // Non-admins can only trash PDFs of their own invoices; other IDs are ignored.
        $count = $this->onlyOwnReceiptFiles(ReceiptFile::whereIn('id', $request->ids))->delete();
        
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

        if (! $this->canAccessReceipt($receiptFile->receipt_id)) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        // Get file path before deletion
        $filePath = $receiptFile->file_path;

        // Permanently delete the record
        $receiptFile->forceDelete();

        // Delete the physical file
        StoredFiles::delete($filePath);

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
    abort_unless($this->canAccessReceipt($receiptId), 403, 'Unauthorized action.');

    $query = ReceiptFile::where('receipt_id', $receiptId);
    
    if ($includeTrashed) {
        $query->withTrashed();
    }
    
    return $query->orderByDesc('created_at')->get();
}


public function getTrashedPDFs($receiptId)
{
    try {
        if (! $this->canAccessReceipt($receiptId)) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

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

                // Store info before deletion
                $deletedFiles[] = [
                    'id' => $receiptFileId,
                    'path' => $filePath,
                    'receipt_id' => $receiptFile->receipt_id
                ];
                
                // Permanently delete the record
                $receiptFile->forceDelete();
                
                // Delete physical file
                StoredFiles::delete($filePath);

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
            // Delete physical file
            StoredFiles::delete($file->file_path);
            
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
            $fullPath = StoredFiles::absolutePath($file->file_path);

            if ($fullPath !== null) {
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
    $this->authorizeInvoice(Invoice::withTrashed()->find($invoiceId));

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
    
    if ($existingPdf && StoredFiles::exists($existingPdf->file_path)) {
        // Use existing PDF
        Log::info("Using existing PDF for invoice_id: {$invoiceId}, file: {$existingPdf->file_path}");
        return view('pdf.invoicepdfview', [
            'pdfPath' => route('files.invoice-pdf', $existingPdf),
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
        
        // FIXED: Make sure generateNewPdf returns an array, not a View
        $pdfData = $this->generateNewPdf($receipts->first(), $invoiceNo, $receiptIds, $allPdfs);
        
        // Ensure $pdfData is an array (handle case where generateNewPdf might return a View)
        if ($pdfData instanceof \Illuminate\View\View) {
            // If generateNewPdf returns a View, extract the data or create a default array
            $pdfData = [
                'pdfPath' => null,
                'fileName' => null,
                'noData' => true,
                'allPdfs' => collect(),
            ];
        }
        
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
        
        // FIXED: Now safely add pagination data to the array
        $pdfData['activePaginatedPdfs'] = $activePaginatedPdfs;
        $pdfData['trashedPaginatedPdfs'] = $trashedPaginatedPdfs;
        $pdfData['totalPdfs'] = $allPdfs->count();
        $pdfData['activePdfs'] = $activePdfs->count();
        $pdfData['trashedPdfs'] = $trashedPdfs->count();
        
        return view('pdf.invoicepdfview', $pdfData);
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
        
        $uniqueMedia = $receipt->receiptMedia->unique('receipt_media');
        
        Log::info("Original media count: {$receipt->receiptMedia->count()}, Unique media count: {$uniqueMedia->count()}");
        
        foreach ($uniqueMedia as $index => $media) {
            $fullPath = StoredFiles::absolutePath($media->receipt_media);
            $isImage = $this->isImageFile($media->receipt_media);
            $exists = $fullPath !== null;
            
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

    private function isImageFile($filename)
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        return in_array($extension, $imageExtensions);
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
            'error' => $this->errorMessage($e)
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

        if (! $this->canAccessInvoice($invoice)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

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
public function permanentDelete($id)
{
    try {
        Log::info("Attempting to permanently delete invoice with ID: {$id}");
        
        // Find the soft-deleted invoice
// In your permanentDelete method:
$invoice = Invoice::onlyTrashed()
    ->with(['client' => function($query) {
        $query->withTrashed(); // Include soft-deleted clients
    }])
    ->findOrFail($id);
        Log::info("Found soft-deleted invoice: {$invoice->invoice_no}");
        
        // Check if user has permission to delete this invoice
        if (auth()->user()->id !== $invoice->user_id && !auth()->user()->isAdmin()) {
            Log::warning("User " . auth()->user()->id . " attempted to delete invoice {$invoice->id} without permission");
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to permanently delete this invoice.'
            ], 403);
        }
        
        // Store invoice details for response
          $invoiceNo = $invoice->invoice_no;
        $clientName = optional($invoice->client)->client_name ?? 'Unknown Client';
        
        Log::info("Starting cleanup of related records for invoice {$invoiceNo}");
        
        // Clean up related records step by step with error handling
        try {
            // Delete receipts
            $receiptsCount = $invoice->receipts()->count();
            if ($receiptsCount > 0) {
                Log::info("Deleting {$receiptsCount} receipts for invoice {$invoiceNo}");
                $invoice->receipts()->forceDelete();
            }
            
            // Delete currency conversions
            $conversionsCount = $invoice->currencyConversions()->count();
            if ($conversionsCount > 0) {
                Log::info("Deleting {$conversionsCount} currency conversions for invoice {$invoiceNo}");
                $invoice->currencyConversions()->forceDelete();
            }
            
            // Detach tasks
            $tasksCount = $invoice->tasks()->count();
            if ($tasksCount > 0) {
                Log::info("Detaching {$tasksCount} tasks for invoice {$invoiceNo}");
                $invoice->tasks()->detach();
            }
            
        } catch (\Exception $e) {
            Log::error("Error cleaning up related records for invoice {$invoiceNo}: " . $e->getMessage());
            // Continue with deletion even if cleanup fails
        }
        
        Log::info("Attempting to permanently delete invoice {$invoiceNo}");
        
        // Use the parent's forceDelete method directly to avoid potential issues
    $deleted = $invoice->forceDelete();
        
        if ($deleted) {
            Log::info("Successfully permanently deleted invoice {$invoiceNo}");
            return response()->json([
                'success' => true,
                'message' => "Invoice {$invoiceNo} for {$clientName} has been permanently deleted."
            ]);
        } else {
            Log::error("Failed to permanently delete invoice {$invoiceNo}");
            return response()->json([
                'success' => false,
                'message' => 'Failed to permanently delete the invoice.'
            ], 500);
        }
        
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        Log::error("Invoice not found for permanent deletion: ID {$id}");
        return response()->json([
            'success' => false,
            'message' => 'Invoice not found or already permanently deleted.'
        ], 404);
        
    } catch (\Exception $e) {
        Log::error('Error permanently deleting invoice: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while trying to permanently delete the invoice.'
        ], 500);
    }
}
private function cleanupRelatedRecords($invoice)
{
    try {
        // Delete receipts
        $receiptsCount = $invoice->receipts()->count();
        if ($receiptsCount > 0) {
            Log::info("Deleting {$receiptsCount} receipts for invoice {$invoice->invoice_no}");
            $invoice->receipts()->forceDelete();
        }
        
        // Delete currency conversions
        $conversionsCount = $invoice->currencyConversions()->count();
        if ($conversionsCount > 0) {
            Log::info("Deleting {$conversionsCount} currency conversions for invoice {$invoice->invoice_no}");
            $invoice->currencyConversions()->forceDelete();
        }
        
        // Detach tasks
        $tasksCount = $invoice->tasks()->count();
        if ($tasksCount > 0) {
            Log::info("Detaching {$tasksCount} tasks for invoice {$invoice->invoice_no}");
            $invoice->tasks()->detach();
        }
        
    } catch (\Exception $e) {
        Log::error("Error cleaning up related records for invoice {$invoice->invoice_no}: " . $e->getMessage());
        // Don't throw - continue with deletion
    }
}
}
