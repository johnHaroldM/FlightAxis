<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Invoice #</th>
                <th>Client</th>
                <th>Date Issued</th>
                <th>Currency</th>
                <th>Amount</th>
                <th>Expenses</th>
                <th>Revenue</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="invoiceTableBody">
            @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_no }}</td>
                    <td>{{ $invoice->client->client_name }}</td>
                    <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
                    <td>{{ $invoice->currency }}</td>
                    <td>{{ number_format($invoice->amount, 2) }}</td>
                    <td> {{ $invoice->expenses }}</td>
                    <td> {{ $invoice->revenue }}</td>
                    <td>
                        <select class="form-select form-select-sm status-select fw-semibold rounded-pill shadow-sm"
                                data-id="{{ $invoice->id }}"
                                style="min-width: 100px; font-size: 0.85rem; padding: 0.25rem 0.5rem; height: auto;">
                            <option value="Done" {{ $invoice->status == 'Done' ? 'selected' : '' }}>Done</option>
                            <option value="Offset" {{ $invoice->status == 'Offset' ? 'selected' : '' }}>Offset</option>
                            <option value="Revised" {{ $invoice->status == 'Revised' ? 'selected' : '' }}>Revised</option>
                            <option value="Billed" {{ $invoice->status == 'Billed' ? 'selected' : '' }}>Billed</option>
                            <option value="Cancelled" {{ $invoice->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-info view-invoice" data-id="{{ $invoice->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-primary edit-invoice" data-id="{{ $invoice->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger delete-invoice" data-id="{{ $invoice->id }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
            <tr>
        <td colspan="7" class="text-center text-muted py-5">
            <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
            <strong>No data found</strong>
            <p class="mt-2 mb-0">There are no invoices available at the moment.</p>
        </td>
    </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $invoices->appends(['status' => request('status')])->links() }}
</div>
