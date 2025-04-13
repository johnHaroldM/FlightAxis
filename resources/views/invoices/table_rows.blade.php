<head>

<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
@foreach($invoices as $invoice)

    <tr>
        <td>{{ $invoice->invoice_no }}</td>
        <td>{{ $invoice->client->client_name }}</td>
        <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
        <td>{{ $invoice->currency }}</td>
           <td> {{ number_format($invoice->amount, 2) }}</td>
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
 
@endforeach
