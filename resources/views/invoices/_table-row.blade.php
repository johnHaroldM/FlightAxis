{{-- Reusable table row for active invoices --}}
@php
    $isDeleted = $isDeleted ?? false;
    $currentValue = $invoice->gross_month ? \Carbon\Carbon::parse($invoice->gross_month)->format('Y-m') : '';
    $currentYear = now()->year;
    $minDate = ($currentYear - 5) . '-01';
    $maxDate = ($currentYear + 1) . '-12';
@endphp

<tr>
    {{-- Checkbox --}}
    <td class="checkbox-cell">
        <div class="form-check">
            @if($isDeleted)
                <input class="form-check-input invoice-checkbox" 
                       type="checkbox" 
                       value="{{ $invoice->id }}" 
                       data-invoice-no="{{ $invoice->invoice_no }}"
                       data-client="{{ $invoice->client->client_name ?? 'Unknown Client' }}">
            @else
                <input class="form-check-input invoice-checkbox" 
                       type="checkbox" 
                       value="{{ $invoice->id }}" 
                       data-id="{{ $invoice->id }}">
            @endif
        </div>
    </td>
    
    {{-- Gross Month (Active only) --}}
    @if(!$isDeleted)
        <td>
            <div class="form-group">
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
    @endif
    
    {{-- Invoice Number --}}
    <td>{{ $invoice->invoice_no }}</td>
    
    {{-- Client Name --}}
    <td>{{ $invoice->client->client_name ?? 'Unknown Client' }}</td>
    
    {{-- Date Issued --}}
    <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
    
    {{-- Currency --}}
    <td>{{ $invoice->currency }}</td>
    
    {{-- Amount --}}
    <td>{{ number_format((float) $invoice->amount, 2) }}</td>
    
    {{-- Expenses (Active only) --}}
    @if(!$isDeleted)
        <td>
            <div class="input-group input-group-sm" style="max-width: 120px;">
                <input type="number"
                       step="0.01"
                       class="form-control expenses-input border-start-0"
                       data-id="{{ $invoice->id }}"
                       value="{{ number_format((float) $invoice->expenses, 2, '.', '') }}"
                />
            </div>
        </td>
    @endif
    
    {{-- Revenue (Active only) --}}
    @if(!$isDeleted)
        {{-- revenue is a varchar column; imported rows can hold remarks such as "REVISED" --}}
        <td>{{ is_numeric($invoice->revenue) ? number_format($invoice->revenue, 2) : ($invoice->revenue ?: '0.00') }}</td>
    @endif
    
    {{-- Status --}}
    <td>
        @if($isDeleted)
            {{-- Deleted invoice status badge --}}
            @php
                $statusClass = [
                    'draft' => 'bg-secondary',
                    'sent' => 'bg-primary',
                    'paid' => 'bg-success',
                    'overdue' => 'bg-danger',
                    'cancelled' => 'bg-warning',
                    'Done' => 'bg-success',
                    'Offset' => 'bg-info',
                    'Revised' => 'bg-warning',
                    'Billed' => 'bg-primary',
                    'Cancelled' => 'bg-danger'
                ][$invoice->status] ?? 'bg-secondary';
            @endphp
            <span class="badge {{ $statusClass }}">{{ ucfirst($invoice->status) }}</span>
        @else
            {{-- Active invoice status select --}}
            <select class="form-select form-select-sm status-select fw-semibold rounded-pill shadow-sm"
                    data-id="{{ $invoice->id }}"
                    style="min-width: 100px; font-size: 0.85rem; padding: 0.25rem 0.5rem; height: auto;">
                <option value="Done" {{ $invoice->status == 'Done' ? 'selected' : '' }}>Done</option>
                <option value="Offset" {{ $invoice->status == 'Offset' ? 'selected' : '' }}>Offset</option>
                <option value="Revised" {{ $invoice->status == 'Revised' ? 'selected' : '' }}>Revised</option>
                <option value="Billed" {{ $invoice->status == 'Billed' ? 'selected' : '' }}>Billed</option>
                <option value="Cancelled" {{ $invoice->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        @endif
    </td>
    
    {{-- Actions --}}
    <td>
        <div class="btn-group action-buttons" role="group">
            @if($isDeleted)
                {{-- Deleted invoice actions --}}
                <button type="button" class="btn btn-sm action-btn btn-info restore-invoice" 
                        data-id="{{ $invoice->id }}"
                        data-bs-toggle="tooltip" 
                        title="Restore Invoice">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
                @if(userHasPermission('delete_invoice'))
                    <button type="button" class="btn btn-sm action-btn delete-btn permanent-delete-invoice" 
                            data-id="{{ $invoice->id }}" 
                            data-invoice-no="{{ $invoice->invoice_no }}"
                            data-client="{{ $invoice->client->client_name ?? 'Unknown Client' }}"
                            data-bs-toggle="tooltip" 
                            title="Delete Permanently">
                        <i class="bi bi-trash3"></i>
                    </button>
                @endif
            @else
                {{-- Active invoice actions --}}
                <a href="{{ route('invoice.view', ['id' => $invoice->id]) }}" 
                   class="btn btn-sm action-btn view-btn" 
                   data-bs-toggle="tooltip" 
                   title="View Details">
                    <i class="bi bi-eye"></i>
                </a>
                <a href="{{ route('invoices.create', ['id' => $invoice->id]) }}" 
                   class="btn btn-sm action-btn edit-btn" 
                   data-bs-toggle="tooltip" 
                   title="Edit Invoice">
                    <i class="bi bi-pencil"></i>
                </a>
                @if(userHasPermission('delete_invoice'))
                    <button type="button" 
                            class="btn btn-sm action-btn delete-btn" 
                            data-id="{{ $invoice->id }}" 
                            data-bs-toggle="tooltip" 
                            title="Delete Invoice">
                        <i class="bi bi-trash"></i>
                    </button>
                @endif
            @endif
        </div>
    </td>
</tr>
