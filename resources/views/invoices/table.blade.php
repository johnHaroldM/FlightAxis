<head>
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
    
    /* Bulk actions styling */
    .bulk-actions {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 0.75rem;
        margin-bottom: 1rem;
        display: none;
    }
    
    .bulk-actions.show {
        display: block;
    }
    
    .bulk-delete-btn {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    .bulk-delete-btn:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }
    
    .selected-count {
        font-weight: 600;
        color: #495057;
    }
    
    /* Checkbox styling */
    .checkbox-cell {
        width: 40px;
        text-align: center;
    }
    
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .pagination-compact {
        margin: 1rem 0 0 0;
    }
    
    .pagination-compact .pagination {
        margin-bottom: 0;
        gap: 2px;
    }
    
    .pagination-compact .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        line-height: 1.25;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        color: #6c757d;
        background-color: #fff;
        transition: all 0.15s ease-in-out;
        min-width: 38px;
        text-align: center;
    }
    
    .pagination-compact .page-link:hover {
        background-color: #f8f9fa;
        border-color: #adb5bd;
        color: #495057;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .pagination-compact .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(13,110,253,0.25);
    }
    
    .pagination-compact .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: #fff;
        border-color: #dee2e6;
        cursor: not-allowed;
    }
    
    .pagination-compact .page-item:first-child .page-link,
    .pagination-compact .page-item:last-child .page-link {
        padding: 0.375rem 0.5rem;
        font-weight: 600;
    }
    
    /* Alternative: Minimal Style */
    .pagination-minimal {
        margin: 1rem 0 0 0;
    }
    
    .pagination-minimal .pagination {
        margin-bottom: 0;
        gap: 1px;
    }
    
    .pagination-minimal .page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
        border: none;
        border-radius: 4px;
        color: #6c757d;
        background-color: transparent;
        transition: all 0.2s ease;
        min-width: 32px;
        text-align: center;
    }
    
    .pagination-minimal .page-link:hover {
        background-color: #e9ecef;
        color: #495057;
    }
    
    .pagination-minimal .page-item.active .page-link {
        background-color: #0d6efd;
        color: #fff;
        font-weight: 600;
    }
    
    .pagination-minimal .page-item.disabled .page-link {
        color: #adb5bd;
        cursor: not-allowed;
    }
    
    /* Info text styling */
    .pagination-info {
        font-size: 0.875rem;
        color: #6c757d;
        margin: 0;
    }
    
    /* Responsive adjustments */
    @media (max-width: 576px) {
        .pagination-compact .page-link,
        .pagination-minimal .page-link {
            padding: 0.25rem 0.4rem;
            font-size: 0.8rem;
            min-width: 32px;
        }
        
        .pagination-info {
            font-size: 0.8rem;
            text-align: center;
            margin-top: 0.5rem;
        }
    }
</style>
</head>

<!-- Bulk Actions Bar -->
<div class="bulk-actions" id="bulkActionsBar">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <span class="selected-count" id="selectedCount">0</span> items selected
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-outline-secondary me-2" id="selectAllBtn">
                Select All on Page
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary me-2" id="deselectAllBtn">
                Clear All Selections
            </button>
            <button type="button" class="btn btn-sm bulk-delete-btn" id="bulkDeleteBtn">
                <i class="bi bi-trash"></i> Delete Selected
            </button>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th class="checkbox-cell">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                    </div>
                </th>
                <th>Gross Month</th>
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
                    <td class="checkbox-cell">
                        <div class="form-check">
                            <input class="form-check-input invoice-checkbox" type="checkbox" value="{{ $invoice->id }}" data-id="{{ $invoice->id }}">
                        </div>
                    </td>
                    <td>
                        @php
                            $currentValue = $invoice->gross_month ? \Carbon\Carbon::parse($invoice->gross_month)->format('Y-m') : '';
                            $currentYear = now()->year;
                            $minDate = ($currentYear - 5) . '-01';
                            $maxDate = ($currentYear + 1) . '-12';
                        @endphp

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
                    <td>{{ $invoice->invoice_no }}</td>
                    <td>{{ $invoice->client->client_name ?? 'No Client' }}</td>
                    <td>{{ date('M d, Y', strtotime($invoice->date_issued)) }}</td>
                    <td>{{ $invoice->currency }}</td>
                    <td>{{ number_format($invoice->amount, 2) }}</td>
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
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-5">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                        <strong>No data found</strong>
                        <p class="mt-2 mb-0">There are no invoices available at the moment.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Replace your current pagination div with this -->
<div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
        Showing {{ $invoices->firstItem() }} to {{ $invoices->total() }} results
    </small>
    {{ $invoices->appends(['status' => request('status')])->links('custom.pagination') }}
</div>