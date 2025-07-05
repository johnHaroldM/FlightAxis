<head>

<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
@forelse($invoices as $invoice)
    <tr>
<td>
@php
    $currentValue = $invoice->gross_month ? \Carbon\Carbon::parse($invoice->gross_month)->format('Y-m') : '';
    $currentYear = now()->year;
    $minDate = ($currentYear - 5) . '-01';
    $maxDate = ($currentYear + 1) . '-12';
@endphp

<div class="form-group">
    <label for="gross_month_{{ $invoice->id }}">Gross Month</label>
    <input 
        type="month" 
        id="gross_month_{{ $invoice->id }}"
        class="form-control gross-month-select" 
        data-id="{{ $invoice->id }}" 
        name="gross_month"
        value="{{ $currentValue }}"
        min="{{ $minDate }}"
        max="{{ $maxDate }}"
        title="Select gross month for invoice #{{ $invoice->invoice_no }}"
    >
    <small class="form-text text-muted">
        Current: {{ $invoice->gross_month ? \Carbon\Carbon::parse($invoice->gross_month)->format('M Y') : 'Not set' }}
    </small>
</div>


</td>

        <td>{{ $invoice->invoice_no }}</td>
        <td>{{ $invoice->client->client_name }}</td>
        <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
        <td>{{ $invoice->currency }}</td>
        <td> {{ number_format($invoice->amount, 2) }}</td>
<td>
  <div class="input-group input-group-sm" style="max-width: 120px;">

    <input type="number"
           step="0.01"
           class="form-control expenses-input border-start-0"
           data-id="{{ $invoice->id }}"
           value="{{ number_format($invoice->expenses, 2, '.', '') }}"
           />
  </div>
</td>


       <td>{{ number_format($invoice->revenue, 2) }}</td>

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
        <div class="btn-group action-buttons" role="group">
                        <button type="button" class="btn btn-sm action-btn view-btn" data-id="{{ $invoice->id }}" data-bs-toggle="tooltip" title="View Details">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm action-btn edit-btn" data-id="{{ $invoice->id }}" data-bs-toggle="tooltip" title="Edit Invoice">
                            <i class="bi bi-pencil"></i>
                        </button>
                        @if(userHasPermission('delete_invoice'))
                        <button type="button" class="btn btn-sm action-btn delete-btn" data-id="{{ $invoice->id }}" data-bs-toggle="tooltip" title="Delete Invoice">
                            <i class="bi bi-trash"></i>
                        </button>
                        @endif
                    </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center text-muted py-5">
            <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
            <strong>No invoices found</strong>
            <p class="mt-2 mb-0">There are no invoices with this status available at the moment.</p>
        </td>
    </tr>
    @push('styles')
<style>
    .action-buttons {
        gap: 4px;
    }
    
    .action-btn {
        background-color: transparent;
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        border-radius: 4px;
    }
    
    .view-btn {
        border: 1px solid #0891b2;
        color: #0891b2;
    }
    
    .view-btn:hover {
        background-color: #f0fdff;
        border-color: #066b82;
        color: #066b82;
    }
    
    .edit-btn {
        border: 1px solid #1e40af;
        color: #1e40af;
    }
    
    .edit-btn:hover {
        background-color: #f0f5ff;
        border-color: #1733a0;
        color: #1733a0;
    }
    
    .delete-btn {
        border: 1px solid #b91c1c;
        color: #b91c1c;
    }
    
    .delete-btn:hover {
        background-color: #fff5f5;
        border-color: #9b1515;
        color: #9b1515;
    }
</style>
@endpush
@endforelse

