<!-- Your existing table structure with multi-selection -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="bulk-actions" style="display: none;">
        <button type="button" class="btn btn-success btn-sm bulk-restore" disabled>
            <i class="bi bi-arrow-clockwise"></i> Restore Selected
        </button>
        <button type="button" class="btn btn-danger btn-sm bulk-permanent-delete" disabled>
            <i class="bi bi-trash3"></i> Delete Selected Permanently
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm clear-selection">
            Clear Selection
        </button>
    </div>
    <div class="selection-info" style="display: none;">
        <small class="text-muted">
            <span class="selected-count">0</span> items selected
        </small>
    </div>
</div>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th width="50">
                <input type="checkbox" class="form-check-input" id="select-all">
            </th>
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
                <td>
                    <input type="checkbox" class="form-check-input invoice-checkbox" 
                           value="{{ $invoice->id }}" 
                           data-invoice-no="{{ $invoice->invoice_no }}"
                           data-client="{{ $invoice->client->client_name ?? 'Unknown Client' }}">
                </td>
                <td>{{ $invoice->invoice_no }}</td>
                <td>{{ $invoice->client->client_name ?? 'Unknown Client' }}</td>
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
                            <i class="bi bi-arrow-clockwise"></i> 
                        </button>
                        @if(userHasPermission('delete_invoice'))
                        <button type="button" class="btn btn-sm btn-danger permanent-delete-invoice" 
                                data-id="{{ $invoice->id }}" 
                                data-invoice-no="{{ $invoice->invoice_no }}"
                                data-client="{{ $invoice->client->client_name ?? 'Unknown Client' }}">
                            <i class="bi bi-trash3"></i>
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center text-muted py-5">
                <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                <strong>No data found</strong>
                <p class="mt-2 mb-0">
                    @if(!empty($search))
                        No deleted invoices found matching "{{ $search }}"
                    @else
                        There are no deleted invoices available at the moment.
                    @endif
                </p>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination Links -->
@if($deletedInvoices->hasPages())
<div class="d-flex justify-content-between align-items-center mt-4">
    <div class="text-muted">
        Showing {{ $deletedInvoices->firstItem() }} to {{ $deletedInvoices->lastItem() }} of {{ $deletedInvoices->total() }} results
    </div>
    <nav>
        <ul class="pagination pagination-sm mb-0">
            {{-- Previous Page Link --}}
            @if ($deletedInvoices->onFirstPage())
                <li class="page-item disabled"><span class="page-link"><</span></li>
            @else
                <li class="page-item">
                    <button type="button" class="page-link deleted-pagination" data-page="{{ $deletedInvoices->currentPage() - 1 }}"><</button>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($deletedInvoices->getUrlRange(1, $deletedInvoices->lastPage()) as $page => $url)
                @if ($page == $deletedInvoices->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item">
                        <button type="button" class="page-link deleted-pagination" data-page="{{ $page }}">{{ $page }}</button>
                    </li>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($deletedInvoices->hasMorePages())
                <li class="page-item">
                    <button type="button" class="page-link deleted-pagination" data-page="{{ $deletedInvoices->currentPage() + 1 }}">></button>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">></span></li>
            @endif
        </ul>
    </nav>
</div>
@endif
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/invoices.js') }}"></script>

<script>
// Enhanced JavaScript with multi-selection functionality
// Enhanced JavaScript with persistent multi-selection across pagination
$(document).ready(function() {
    console.log('Document ready - initializing handlers');
    
    // Initialize persistent selection storage
    if (!window.selectedInvoices) {
        window.selectedInvoices = new Set();
    }
    
    // Initialize all event handlers
    initializeEventHandlers();
    
    // Restore selections after page load
    restoreSelections();
    
    // Update UI state
    updateBulkActionButtons();
});

// Store for persistent selections across pagination
window.selectedInvoices = window.selectedInvoices || new Set();

function initializeEventHandlers() {
    // Remove existing handlers to prevent duplicates
    $(document).off('click', '.permanent-delete-invoice');
    $(document).off('click', '.restore-invoice');
    $(document).off('change', '#select-all');
    $(document).off('change', '.invoice-checkbox');
    $(document).off('click', '.bulk-permanent-delete');
    $(document).off('click', '.bulk-restore');
    $(document).off('click', '.clear-selection');
    $(document).off('click', '.deleted-pagination');
    
    // Single item handlers
    $(document).on('click', '.permanent-delete-invoice', function(e) {
        e.preventDefault();
        e.stopPropagation();
        handlePermanentDelete(this);
    });
    
    $(document).on('click', '.restore-invoice', function(e) {
        e.preventDefault();
        e.stopPropagation();
        handleRestore(this);
    });
    
    // Multi-selection handlers with persistence
    $(document).on('change', '#select-all', function() {
        const isChecked = $(this).is(':checked');
        $('.invoice-checkbox').each(function() {
            const invoiceId = $(this).val();
            $(this).prop('checked', isChecked);
            
            if (isChecked) {
                window.selectedInvoices.add(invoiceId);
            } else {
                window.selectedInvoices.delete(invoiceId);
            }
        });
        updateBulkActionButtons();
    });
    
    $(document).on('change', '.invoice-checkbox', function() {
        const invoiceId = $(this).val();
        const isChecked = $(this).is(':checked');
        
        if (isChecked) {
            window.selectedInvoices.add(invoiceId);
        } else {
            window.selectedInvoices.delete(invoiceId);
        }
        
        updateSelectAllState();
        updateBulkActionButtons();
    });
    
    // Bulk action handlers
    $(document).on('click', '.bulk-permanent-delete', function() {
        handleBulkPermanentDelete();
    });
    
    $(document).on('click', '.bulk-restore', function() {
        handleBulkRestore();
    });
    
    $(document).on('click', '.clear-selection', function() {
        clearAllSelections();
    });
    
    // Pagination handler with selection persistence
    $(document).on('click', '.deleted-pagination', function() {
        const page = $(this).data('page');
        if (page && typeof window.loadDeletedInvoices === 'function') {
            const currentSearch = document.getElementById('searchDeleted')?.value || '';
            window.loadDeletedInvoices(page, currentSearch);
        }
    });
}

// Restore selections after page load/change
function restoreSelections() {
    $('.invoice-checkbox').each(function() {
        const invoiceId = $(this).val();
        if (window.selectedInvoices.has(invoiceId)) {
            $(this).prop('checked', true);
        }
    });
    updateSelectAllState();
}

// Update select all checkbox state
function updateSelectAllState() {
    const currentPageCheckboxes = $('.invoice-checkbox');
    const totalCurrentPageCheckboxes = currentPageCheckboxes.length;
    const checkedCurrentPageCheckboxes = currentPageCheckboxes.filter(':checked').length;
    
    const selectAll = $('#select-all');
    
    if (checkedCurrentPageCheckboxes === 0) {
        selectAll.prop('indeterminate', false);
        selectAll.prop('checked', false);
    } else if (checkedCurrentPageCheckboxes === totalCurrentPageCheckboxes) {
        selectAll.prop('indeterminate', false);
        selectAll.prop('checked', true);
    } else {
        selectAll.prop('indeterminate', true);
        selectAll.prop('checked', false);
    }
}

// Update bulk action buttons
function updateBulkActionButtons() {
    const selectedCount = window.selectedInvoices.size;
    const hasSelection = selectedCount > 0;
    
    $('.bulk-actions').toggle(hasSelection);
    $('.selection-info').toggle(hasSelection);
    $('.selected-count').text(selectedCount);
    
    $('.bulk-permanent-delete, .bulk-restore').prop('disabled', !hasSelection);
}

// Clear all selections including persistent storage
function clearAllSelections() {
    $('#select-all').prop('checked', false).prop('indeterminate', false);
    $('.invoice-checkbox').prop('checked', false);
    window.selectedInvoices.clear();
    updateBulkActionButtons();
}

// Get selected invoices data from persistent storage
function getSelectedInvoices() {
    const selected = [];
    
    // Get data for all selected invoices (including those on other pages)
    window.selectedInvoices.forEach(invoiceId => {
        // First try to get data from current page
        const checkbox = $(`.invoice-checkbox[value="${invoiceId}"]`);
        if (checkbox.length > 0) {
            selected.push({
                id: invoiceId,
                invoiceNo: checkbox.data('invoice-no'),
                client: checkbox.data('client')
            });
        } else {
            // If not on current page, we need to make an AJAX call to get the data
            // For now, we'll include it with placeholder data
            selected.push({
                id: invoiceId,
                invoiceNo: 'Loading...',
                client: 'Loading...'
            });
        }
    });
    
    return selected;
}

// Enhanced function to get selected invoices with full data
function getSelectedInvoicesWithData() {
    return new Promise((resolve) => {
        const selectedIds = Array.from(window.selectedInvoices);
        
        if (selectedIds.length === 0) {
            resolve([]);
            return;
        }
        
        // Get data from current page checkboxes
        const currentPageData = [];
        const missingIds = [];
        
        selectedIds.forEach(invoiceId => {
            const checkbox = $(`.invoice-checkbox[value="${invoiceId}"]`);
            if (checkbox.length > 0) {
                currentPageData.push({
                    id: invoiceId,
                    invoiceNo: checkbox.data('invoice-no'),
                    client: checkbox.data('client')
                });
            } else {
                missingIds.push(invoiceId);
            }
        });
        
        if (missingIds.length === 0) {
            resolve(currentPageData);
            return;
        }
        
        // Fetch missing data via AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        fetch('/invoices/get-invoice-data', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                invoice_ids: missingIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const allData = [...currentPageData, ...data.invoices];
                resolve(allData);
            } else {
                // Fallback: use current page data only
                resolve(currentPageData);
            }
        })
        .catch(error => {
            console.error('Error fetching invoice data:', error);
            // Fallback: use current page data only
            resolve(currentPageData);
        });
    });
}

// Handle bulk permanent delete with enhanced data fetching
function handleBulkPermanentDelete() {
    if (window.selectedInvoices.size === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select invoices to delete.',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Show loading while fetching invoice data
    Swal.fire({
        title: 'Loading...',
        text: 'Preparing invoice data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    getSelectedInvoicesWithData().then(selectedInvoices => {
        Swal.close();
        
        const invoiceList = selectedInvoices.map(inv => `• ${inv.invoiceNo} (${inv.client})`).join('<br>');
        
        // First confirmation
        Swal.fire({
            title: 'Are you absolutely sure?',
            html: `
                <div class="text-start">
                    <p><strong>You are about to permanently delete ${selectedInvoices.length} invoice(s):</strong></p>
                    <div class="bg-light p-3 rounded mb-3" style="max-height: 200px; overflow-y: auto;">
                        ${invoiceList}
                    </div>
                    <p class="text-danger">
                        <i class="bi bi-exclamation-triangle"></i> 
                        This action will permanently delete these invoices and cannot be undone.
                    </p>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, I understand',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Second confirmation
                Swal.fire({
                    title: 'Final Warning!',
                    html: `
                        <div class="text-start">
                            <p class="text-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i> 
                                <strong>This is your final warning!</strong>
                            </p>
                            <p>You are about to permanently delete <strong>${selectedInvoices.length} invoice(s)</strong></p>
                            <p class="text-danger">
                                <strong>This action is irreversible!</strong><br>
                                All associated data will be permanently lost.
                            </p>
                        </div>
                    `,
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#28a745',
                    confirmButtonText: 'DELETE FOREVER',
                    cancelButtonText: 'Keep Invoices',
                    reverseButtons: true,
                    focusCancel: true
                }).then((finalResult) => {
                    if (finalResult.isConfirmed) {
                        performBulkPermanentDelete(selectedInvoices.map(inv => inv.id));
                    }
                });
            }
        });
    });
}

// Handle bulk restore with enhanced data fetching
function handleBulkRestore() {
    if (window.selectedInvoices.size === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select invoices to restore.',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Show loading while fetching invoice data
    Swal.fire({
        title: 'Loading...',
        text: 'Preparing invoice data...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    getSelectedInvoicesWithData().then(selectedInvoices => {
        Swal.close();
        
        const invoiceList = selectedInvoices.map(inv => `• ${inv.invoiceNo} (${inv.client})`).join('<br>');
        
        Swal.fire({
            title: 'Confirm Restore',
            html: `
                <div class="text-start">
                    <p><strong>You are about to restore ${selectedInvoices.length} invoice(s):</strong></p>
                    <div class="bg-light p-3 rounded mb-3" style="max-height: 200px; overflow-y: auto;">
                        ${invoiceList}
                    </div>
                    <p>These invoices will be moved back to your active invoices list.</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Restore All',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                performBulkRestore(selectedInvoices.map(inv => inv.id));
            }
        });
    });
}

// Perform bulk permanent delete with cleanup
function performBulkPermanentDelete(invoiceIds) {
    Swal.fire({
        title: 'Deleting...',
        text: `Please wait while we permanently delete ${invoiceIds.length} invoice(s).`,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    fetch('/invoices/bulk-permanent-delete', {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            invoice_ids: invoiceIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove deleted invoices from persistent storage
            invoiceIds.forEach(id => window.selectedInvoices.delete(id));
            
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                updateBulkActionButtons();
                reloadCurrentPage();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message || 'An error occurred during bulk deletion.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'An unexpected error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
}

// Perform bulk restore with cleanup
function performBulkRestore(invoiceIds) {
    Swal.fire({
        title: 'Restoring...',
        text: `Please wait while we restore ${invoiceIds.length} invoice(s).`,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    fetch('/invoices/bulk-restore', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            invoice_ids: invoiceIds
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove restored invoices from persistent storage
            invoiceIds.forEach(id => window.selectedInvoices.delete(id));
            
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                updateBulkActionButtons();
                reloadCurrentPage();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message || 'An error occurred during bulk restoration.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'An unexpected error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
}

// Single item restore handler
function handleRestore(button) {
    const invoiceId = button.dataset.id || button.getAttribute('data-id');
    
    if (!invoiceId) {
        Swal.fire({
            title: 'Error!',
            text: 'Missing invoice information. Please refresh the page and try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    Swal.fire({
        title: 'Confirm Restore',
        text: 'Are you sure you want to restore this invoice?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Restore',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            performRestore(invoiceId);
        }
    });
}

// Perform single restore with cleanup
function performRestore(invoiceId) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    fetch(`/invoices/${invoiceId}/restore`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove from persistent storage
            window.selectedInvoices.delete(invoiceId);
            
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                updateBulkActionButtons();
                reloadCurrentPage();
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message || 'An error occurred while restoring the invoice.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'An unexpected error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
}

// Reload current page with selection persistence
function reloadCurrentPage() {
    if (typeof window.loadDeletedInvoices === 'function') {
        const currentSearch = document.getElementById('searchDeleted')?.value || '';
        const currentPageNum = parseInt(document.querySelector('.pagination .page-item.active .page-link')?.textContent) || 1;
        window.loadDeletedInvoices(currentPageNum, currentSearch);
    } else {
        location.reload();
    }
}

// Keep existing single permanent delete function
function handlePermanentDelete(button) {
    console.log('Handling permanent delete for button:', button);
    
    const invoiceId = button.dataset.id || button.getAttribute('data-id');
    const invoiceNo = button.dataset.invoiceNo || button.getAttribute('data-invoice-no');
    const clientName = button.dataset.client || button.getAttribute('data-client');
    
    console.log('Invoice details:', { invoiceId, invoiceNo, clientName });
    
    if (!invoiceId || !invoiceNo || !clientName) {
        console.error('Missing invoice data:', { invoiceId, invoiceNo, clientName });
        Swal.fire({
            title: 'Error!',
            text: 'Missing invoice information. Please refresh the page and try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // First confirmation
    Swal.fire({
        title: 'Are you absolutely sure?',
        html: `
            <div class="text-start">
                <p><strong>Invoice:</strong> ${invoiceNo}</p>
                <p><strong>Client:</strong> ${clientName}</p>
                <p class="text-danger mt-3">
                    <i class="bi bi-exclamation-triangle"></i> 
                    This action will permanently delete this invoice and cannot be undone.
                </p>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, I understand',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Second confirmation - more explicit
            Swal.fire({
                title: 'Final Warning!',
                html: `
                    <div class="text-start">
                        <p class="text-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i> 
                            <strong>This is your final warning!</strong>
                        </p>
                        <p>You are about to permanently delete:</p>
                        <div class="bg-light p-3 rounded mb-3">
                            <p class="mb-1"><strong>Invoice:</strong> ${invoiceNo}</p>
                            <p class="mb-0"><strong>Client:</strong> ${clientName}</p>
                        </div>
                        <p class="text-danger">
                            <strong>This action is irreversible!</strong><br>
                            All associated data will be permanently lost.
                        </p>
                    </div>
                `,
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#28a745',
                confirmButtonText: 'DELETE FOREVER',
                cancelButtonText: 'Keep Invoice',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    confirmButton: 'btn btn-danger fw-bold',
                    cancelButton: 'btn btn-success'
                }
            }).then((finalResult) => {
                if (finalResult.isConfirmed) {
                    performPermanentDelete(invoiceId, button);
                }
            });
        }
    });
}

// Function to perform the actual deletion with cleanup
function performPermanentDelete(invoiceId, button) {
    // Show loading
    Swal.fire({
        title: 'Deleting...',
        text: 'Please wait while we permanently delete the invoice.',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                     document.querySelector('input[name="_token"]')?.value;
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        Swal.fire({
            title: 'Error!',
            text: 'Security token not found. Please refresh the page and try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Perform the deletion
    fetch(`/invoices/${invoiceId}/permanent-delete`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Delete response:', data);
        
        if (data.success) {
            // Remove from persistent storage
            window.selectedInvoices.delete(invoiceId);
            
            // Success message
            Swal.fire({
                title: 'Deleted!',
                text: data.message,
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                updateBulkActionButtons();
                reloadCurrentPage();
            });
        } else {
            // Error message
            Swal.fire({
                title: 'Error!',
                text: data.message || 'An error occurred while deleting the invoice.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'An unexpected error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
}
</script>

<!-- Enhanced CSS -->
<style>
/* Existing pagination styles... */
.deleted-pagination {
    cursor: pointer !important;
    background: none !important;
    border: none !important;
    color: inherit !important;
    padding: inherit !important;
    font: inherit !important;
    text-decoration: none !important;
    outline: none !important;
}

.deleted-pagination:hover {
    text-decoration: none !important;
}

.deleted-pagination:focus {
    outline: none !important;
    box-shadow: none !important;
}

.permanent-delete-invoice {
    cursor: pointer !important;
    pointer-events: auto !important;
}

.permanent-delete-invoice:hover {
    background-color: #c82333 !important;
}

.btn-group .btn {
    margin-right: 0 !important;
}

/* Bulk actions styles */
.bulk-actions {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.bulk-actions .btn {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}

.selection-info {
    color: #6c757d;
    font-size: 0.875rem;
}

/* Checkbox styles */
.form-check-input {
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

/* Hover effects for table rows */
.table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.075);
}

.table tbody tr:hover .form-check-input {
    opacity: 1;
}

/* Selected row highlighting */
.table tbody tr:has(.invoice-checkbox:checked) {
    background-color: rgba(13, 110, 253, 0.1);
}

/* Pagination styles (keeping existing ones) */
.pagination-sm .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.pagination {
    --pagination-primary: #0d6efd;
    --pagination-primary-dark: #0a58ca;
    --pagination-primary-light: #b6d7ff;
    --pagination-border: #e3ebf0;
    --pagination-hover-bg: #f8fafc;
    --pagination-disabled: #94a3b8;
    gap: 3px;
    margin-bottom: 0;
}

.pagination .page-link {
    position: relative;
    padding: 0.5rem 0.875rem;
    font-size: 0.875rem;
    font-weight: 500;
    line-height: 1.25;
    color: #475569;
    background-color: #ffffff;
    border: 1px solid var(--pagination-border);
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
}

.pagination .page-link:hover {
    color: var(--pagination-primary);
    background-color: var(--pagination-hover-bg);
    border-color: var(--pagination-primary-light);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px 0 rgba(13, 110, 253, 0.15);
}

.pagination .page-link:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
    border-color: var(--pagination-primary);
}

.pagination .page-item.active .page-link {
    color: #ffffff;
    background: linear-gradient(135deg, var(--pagination-primary) 0%, var(--pagination-primary-dark) 100%);
    border-color: var(--pagination-primary);
    font-weight: 600;
    box-shadow: 0 4px 12px 0 rgba(13, 110, 253, 0.3);
    transform: translateY(-1px);
}

.pagination .page-item.active .page-link:hover {
    background: linear-gradient(135deg, var(--pagination-primary-dark) 0%, #084298 100%);
    transform: translateY(-1px);
}

.pagination .page-item.disabled .page-link {
    color: var(--pagination-disabled);
    background-color: #f8fafc;
    border-color: #e2e8f0;
    cursor: not-allowed;
    box-shadow: none;
}

.pagination .page-item.disabled .page-link:hover {
    transform: none;
    box-shadow: none;
    background-color: #f8fafc;
    border-color: #e2e8f0;
}

.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    font-weight: 600;
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
}

.pagination .page-item:first-child .page-link:hover,
.pagination .page-item:last-child .page-link:hover {
    background: linear-gradient(135deg, var(--pagination-primary-light) 0%, #ffffff 100%);
}

/* Mobile responsiveness */
@media (max-width: 576px) {
    .pagination {
        gap: 2px;
    }
    
    .pagination .page-link {
        padding: 0.375rem 0.625rem;
        font-size: 0.8rem;
        min-width: 36px;
        height: 36px;
    }
    
    .bulk-actions {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .bulk-actions .btn {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
}