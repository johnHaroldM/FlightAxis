<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>Invoice #</th>
            <th>Client</th>
            <th>Date Issued</th>
            <th>Currency</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($deletedInvoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_no }}</td>
                <td>{{ $invoice->client->client_name }}</td>
                <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
                <td>{{ $invoice->currency }} </td>
                <td>{{ number_format($invoice->amount, 2) }}</td>
                <td>
                    @php
                        $statusClass = [
                            'draft' => 'bg-secondary',
                            'sent' => 'bg-primary',
                            'paid' => 'bg-success',
                            'overdue' => 'bg-danger',
                            'cancelled' => 'bg-warning'
                        ][$invoice->status] ?? 'bg-secondary';
                    @endphp
                    <span class="badge {{ $statusClass }}">{{ ucfirst($invoice->status) }}</span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-info restore-invoice" data-id="{{ $invoice->id }}">
                            <i class="bi bi-arrow-clockwise"></i> Restore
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


