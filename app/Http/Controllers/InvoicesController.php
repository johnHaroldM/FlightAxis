<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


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
        
        $invoice = new Invoice();
        $invoice->invoice_no = $request->invoice_no;
        $invoice->date_issued = $request->date_issued;
        $invoice->client_id = $request->client_id;
        $invoice->currency = $request->currency;
        $invoice->amount = $request->amount;
        $invoice->status = $request->status;
        $invoice->expenses = $request->expenses ?? 0;
        $invoice->revenue = $request->revenue ?? 0;
        $invoice->description = $request->description;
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
    $validated = $request->validate([
        'client_id' => 'required|exists:client,id',
        'invoice_no' => 'required|string|max:255|unique:receipts,invoice_id',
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
    ]);

    // Start a database transaction
    DB::beginTransaction();

    try {
        // Create the receipt
        $receipt = new Receipt();
        $receipt->invoice_id = $request->invoice_id; // not invoice_no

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

        // Save receipt items
        for ($i = 0; $i < count($request->descriptions); $i++) {
            $item = new ReceiptItem();
            $item->receipt_id = $receipt->id;
            $item->description = $request->descriptions[$i];
            $item->currency = $request->item_currencies[$i];
            $item->unit_price = $request->unit_prices[$i];
            $item->quantity = $request->units[$i];
            $item->rate = $request->rates[$i];
            $item->save();
        }

        // Commit the transaction
        DB::commit();

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Receipt created successfully',
            'receipt_id' => $receipt->id
        ]);
    } catch (\Exception $e) {
        // Rollback the transaction in case of error
        DB::rollBack();
        
        // Return error response
        return response()->json([
            'success' => false,
            'message' => 'Failed to create receipt',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function generatePDF($receiptId)
    {
        // Fetch the data needed for the receipt, including related items and client
        $receipt = Receipt::with(['receiptItems', 'client'])->find($receiptId);  // Eager load receiptItems and client

        if (!$receipt) {
            return abort(404, 'Receipt not found');
        }

    
        // Pass the receipt along with its related items and client to the view
        $pdf = app('dompdf.wrapper')->loadView('pdf.invoice', compact('receipt'));

        // Generate and return the PDF
        return $pdf->download('invoice_' . $receiptId . '.pdf');
    }

}
