

$(document).ready(function() {
    // Update active filters indicator
    function updateActiveFiltersIndicator() {
        let activeFilters = 0;
        const filterParams = ['search', 'client_id', 'status', 'currency', 'date_from', 'date_to', 'gross_month', 'amount_min', 'amount_max', 'sort_by', 'sort_direction', 'expenses_min', 'expenses_max', 'revenue_min'];
        
        filterParams.forEach(param => {
            const value = new URLSearchParams(window.location.search).get(param);
            if (value && value.trim() !== '') {
                activeFilters++;
            }
        });
        
        if (activeFilters > 0) {
            $('#activeFiltersIndicator').show();
            $('#activeFiltersCount').text(activeFilters);
            $('#clearFiltersBtn').show();
        } else {
            $('#activeFiltersIndicator').hide();
            $('#clearFiltersBtn').hide();
        }
    }
    
    // Initialize active filters indicator
    updateActiveFiltersIndicator();

    // Clear all filters
    $('#clearFiltersBtn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        $('#filterForm')[0].reset();
        window.location.href = '{{ route("invoices.index") }}';
    });

    // Prevent form submission on button clicks (except submit button)
    $('#filterForm').on('click', 'button:not([type="submit"])', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });

    // Form submission
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();
        
        // Collect multiple status checkboxes
        const statuses = [];
        $('input[name="statuses[]"]:checked').each(function() {
            statuses.push($(this).val());
        });
        
        // Remove empty parameters
        const formData = new FormData(this);
        const params = new URLSearchParams();
        
        for (let [key, value] of formData.entries()) {
            if (key === 'statuses[]') {
                // Skip, we'll handle it separately
                continue;
            }
            if (value.trim() !== '') {
                params.append(key, value);
            }
        }
        
        // Add selected statuses
        statuses.forEach(status => {
            params.append('statuses[]', status);
        });
        
        // Redirect with clean URL
        const url = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
        window.location.href = url;
    });

    // Simple sorting functionality
    $('.sortable-header').on('click', function() {
        const sortBy = $(this).data('sort');
        const currentDirection = $(this).data('direction') || 'asc';
        const newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
        
        // Update the data attribute
        $(this).data('direction', newDirection);
        
        // Remove active class from all headers
        $('.sortable-header').removeClass('sort-asc sort-desc');
        
        // Add appropriate class to current header
        $(this).addClass('sort-' + newDirection);
        
        // Get current URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('sort_by', sortBy);
        urlParams.set('sort_direction', newDirection);
        
        // Redirect with new sorting parameters
        const url = window.location.pathname + '?' + urlParams.toString();
        window.location.href = url;
    });

    // Initialize sorting indicators from URL
    function initializeSortingFromURL() {
        const urlParams = new URLSearchParams(window.location.search);
        const sortBy = urlParams.get('sort_by');
        const sortDirection = urlParams.get('sort_direction') || 'asc';
        
        if (sortBy) {
            $('.sortable-header').removeClass('sort-asc sort-desc');
            $(`.sortable-header[data-sort="${sortBy}"]`)
                .addClass('sort-' + sortDirection)
                .data('direction', sortDirection);
        }
    }
    
    // Initialize sorting on page load
    initializeSortingFromURL();

    // Amount range validation
    $('#amountMin, #amountMax').on('change', function() {
        const minVal = parseFloat($('#amountMin').val()) || 0;
        const maxVal = parseFloat($('#amountMax').val()) || Infinity;
        
        if (minVal > maxVal && maxVal !== Infinity) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Minimum amount cannot be greater than maximum amount.</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });

    // Expenses range validation
    $('#expensesMin, #expensesMax').on('change', function() {
        const minVal = parseFloat($('#expensesMin').val()) || 0;
        const maxVal = parseFloat($('#expensesMax').val()) || Infinity;
        
        if (minVal > maxVal && maxVal !== Infinity) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Minimum expenses cannot be greater than maximum expenses.</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });

    // Date range validation
    $('#dateFrom, #dateTo').on('change', function() {
        const fromDate = $('#dateFrom').val();
        const toDate = $('#dateTo').val();
        
        if (fromDate && toDate && new Date(fromDate) > new Date(toDate)) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Start date cannot be after end date.</div>');
        } else {
            $('#dateFrom, #dateTo').removeClass('is-invalid');
            $('#dateFrom, #dateTo').siblings('.invalid-feedback').remove();
        }
    });

    // Quick amount filter buttons
    $('.quick-amount-btn').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const minAmount = $(this).data('min');
        const maxAmount = $(this).data('max');
        
        $('#amountMin').val(minAmount);
        $('#amountMax').val(maxAmount);
        
        // Visual feedback
        $('.quick-amount-btn').removeClass('active');
        $(this).addClass('active');
        
        return false;
    });

    // Quick filter buttons for date ranges
    $('#quickFilterToday').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const today = new Date().toISOString().split('T')[0];
        $('#dateFrom').val(today);
        $('#dateTo').val(today);
        $('.quick-filter-btn').removeClass('active');
        $(this).addClass('active');
        
        return false;
    });

    $('#quickFilterWeek').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const today = new Date();
        const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
        
        $('#dateFrom').val(weekAgo.toISOString().split('T')[0]);
        $('#dateTo').val(today.toISOString().split('T')[0]);
        $('.quick-filter-btn').removeClass('active');
        $(this).addClass('active');
        
        return false;
    });

    $('#quickFilterMonth').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const today = new Date();
        const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
        
        $('#dateFrom').val(monthStart.toISOString().split('T')[0]);
        $('#dateTo').val(today.toISOString().split('T')[0]);
        $('.quick-filter-btn').removeClass('active');
        $(this).addClass('active');
        
        return false;
    });

    $('#quickFilterYear').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        
        const today = new Date();
        const yearStart = new Date(today.getFullYear(), 0, 1);
        
        $('#dateFrom').val(yearStart.toISOString().split('T')[0]);
        $('#dateTo').val(today.toISOString().split('T')[0]);
        $('.quick-filter-btn').removeClass('active');
        $(this).addClass('active');
        
        return false;
    });

    // Reset quick filter buttons when dates are manually changed
    $('#dateFrom, #dateTo').on('change', function() {
        $('.quick-filter-btn').removeClass('active');
    });

    // Auto-save form state to localStorage for better UX
    $('#filterForm input, #filterForm select, input[name="statuses[]"]').on('change', function() {
        const formData = {};
        $('#filterForm').serializeArray().forEach(item => {
            if (item.value) {
                if (formData[item.name]) {
                    if (!Array.isArray(formData[item.name])) {
                        formData[item.name] = [formData[item.name]];
                    }
                    formData[item.name].push(item.value);
                } else {
                    formData[item.name] = item.value;
                }
            }
        });
        localStorage.setItem('invoiceFilters', JSON.stringify(formData));
    });
});
$(document).ready(function () {
    console.log('=== INVOICE MANAGEMENT SCRIPT STARTING ===');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Document ready fired at:', new Date().toISOString());
    
    // Add a small delay to ensure all elements are rendered
    setTimeout(function() {
        initializeInvoiceManagement();
    }, 100);
});

function initializeInvoiceManagement() {
    
    // Store selected invoice IDs across pages
    let selectedInvoiceIds = new Set();
    console.log('=== INITIAL SETUP ===');
    console.log('selectedInvoiceIds initialized:', selectedInvoiceIds);
    
    // Test if required elements exist
    console.log('Elements check:');
    console.log('- .invoice-checkbox elements found:', $('.invoice-checkbox').length);
    console.log('- #selectAllCheckbox exists:', $('#selectAllCheckbox').length > 0);
    console.log('- #bulkActionsBar exists:', $('#bulkActionsBar').length > 0);
    console.log('- #selectedCount exists:', $('#selectedCount').length > 0);
    console.log('- #bulkDeleteBtn exists:', $('#bulkDeleteBtn').length > 0);
    
    // Function to update selected count and show/hide bulk actions
    function updateBulkActions() {
        console.log('=== UPDATE BULK ACTIONS ===');
        
        const currentPageCheckboxes = $('.invoice-checkbox');
        const currentPageSelectedCount = $('.invoice-checkbox:checked').length;
        const totalCurrentPageCheckboxes = currentPageCheckboxes.length;
        
        console.log('Checkboxes on current page:', totalCurrentPageCheckboxes);
        console.log('Selected on current page:', currentPageSelectedCount);
        console.log('Total selected globally:', selectedInvoiceIds.size);
        console.log('Selected IDs:', Array.from(selectedInvoiceIds));
        
        // Test if elements exist before trying to use them
        const selectedCountElement = $('#selectedCount');
        const bulkActionsBar = $('#bulkActionsBar');
        
        console.log('selectedCount element exists:', selectedCountElement.length > 0);
        console.log('bulkActionsBar element exists:', bulkActionsBar.length > 0);
        
        // Update global selected count
        if (selectedCountElement.length > 0) {
            selectedCountElement.text(selectedInvoiceIds.size);
            console.log('Updated selected count display to:', selectedInvoiceIds.size);
        } else {
            console.error('selectedCount element not found!');
        }
        
        if (bulkActionsBar.length > 0) {
            if (selectedInvoiceIds.size > 0) {
                console.log('Showing bulk actions bar');
                bulkActionsBar.addClass('show');
            } else {
                console.log('Hiding bulk actions bar');
                bulkActionsBar.removeClass('show');
            }
        } else {
            console.error('bulkActionsBar element not found!');
        }
        
        // Update select all checkbox state (only for current page)
        const selectAllCheckbox = $('#selectAllCheckbox')[0];
        if (selectAllCheckbox) {
            if (currentPageSelectedCount === 0) {
                console.log('Select all checkbox: setting to unchecked');
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            } else if (currentPageSelectedCount === totalCurrentPageCheckboxes) {
                console.log('Select all checkbox: setting to checked');
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = true;
            } else {
                console.log('Select all checkbox: setting to indeterminate');
                selectAllCheckbox.indeterminate = true;
                selectAllCheckbox.checked = false;
            }
        } else {
            console.error('selectAllCheckbox element not found!');
        }
        
        console.log('=== END UPDATE BULK ACTIONS ===');
    }
    
    // Function to restore checkbox states on page load/change
    function restoreCheckboxStates() {
        console.log('Restoring checkbox states');
        console.log('Selected invoice IDs to restore:', Array.from(selectedInvoiceIds));
        
        $('.invoice-checkbox').each(function() {
            const invoiceId = $(this).data('id');
            if (selectedInvoiceIds.has(invoiceId)) {
                console.log('Restoring checkbox for invoice ID:', invoiceId);
                $(this).prop('checked', true);
            }
        });
        updateBulkActions();
    }
    
    // Handle individual checkbox change
    $(document).off('change', '.invoice-checkbox').on('change', '.invoice-checkbox', function() {
        console.log('=== INDIVIDUAL CHECKBOX CHANGE ===');
        console.log('Event triggered on element:', this);
        console.log('Element HTML:', $(this)[0].outerHTML);
        
        const invoiceId = $(this).data('id');
        const invoiceValue = $(this).val();
        const isChecked = $(this).is(':checked');
        
        console.log('Invoice ID from data attribute:', invoiceId);
        console.log('Invoice value from value attribute:', invoiceValue);
        console.log('Checkbox is checked:', isChecked);
        console.log('All element data attributes:', $(this).data());
        
        // Use value as fallback if data-id is not available
        const actualId = invoiceId || invoiceValue;
        
        if (!actualId) {
            console.error('ERROR: No invoice ID found on checkbox!');
            console.error('Element:', this);
            return;
        }
        
        console.log('Using ID:', actualId);
        
        if (isChecked) {
            selectedInvoiceIds.add(actualId);
            console.log('✓ Added invoice ID to selection:', actualId);
        } else {
            selectedInvoiceIds.delete(actualId);
            console.log('✗ Removed invoice ID from selection:', actualId);
        }
        
        console.log('Updated selectedInvoiceIds:', Array.from(selectedInvoiceIds));
        updateBulkActions();
        console.log('=== END INDIVIDUAL CHECKBOX CHANGE ===');
    });
    
    // Handle select all checkbox (current page only)
    $(document).off('change', '#selectAllCheckbox').on('change', '#selectAllCheckbox', function() {
        const isChecked = $(this).is(':checked');
        console.log('=== SELECT ALL CHECKBOX CHANGE ===');
        console.log('Select all checkbox changed - Checked:', isChecked);
        
        $('.invoice-checkbox').each(function() {
            const invoiceId = $(this).data('id') || $(this).val();
            console.log('Processing checkbox with ID:', invoiceId);
            
            $(this).prop('checked', isChecked);
            
            if (isChecked) {
                selectedInvoiceIds.add(invoiceId);
                console.log('Added invoice ID via select all:', invoiceId);
            } else {
                selectedInvoiceIds.delete(invoiceId);
                console.log('Removed invoice ID via select all:', invoiceId);
            }
        });
        
        console.log('Updated selectedInvoiceIds after select all:', Array.from(selectedInvoiceIds));
        updateBulkActions();
        console.log('=== END SELECT ALL CHECKBOX CHANGE ===');
    });
    
    // Handle select all button (current page only)
    $(document).off('click', '#selectAllBtn').on('click', '#selectAllBtn', function() {
        console.log('=== SELECT ALL BUTTON CLICKED ===');
        
        $('.invoice-checkbox').each(function() {
            const invoiceId = $(this).data('id') || $(this).val();
            console.log('Selecting checkbox with ID:', invoiceId);
            
            $(this).prop('checked', true);
            selectedInvoiceIds.add(invoiceId);
        });
        
        console.log('Updated selectedInvoiceIds after select all button:', Array.from(selectedInvoiceIds));
        updateBulkActions();
        console.log('=== END SELECT ALL BUTTON ===');
    });
    
    // Handle deselect all button (all pages)
    $(document).off('click', '#deselectAllBtn').on('click', '#deselectAllBtn', function() {
        console.log('=== DESELECT ALL BUTTON CLICKED ===');
        console.log('Clearing all selections. Previous count:', selectedInvoiceIds.size);
        
        $('.invoice-checkbox').prop('checked', false);
        selectedInvoiceIds.clear();
        
        console.log('All selections cleared');
        updateBulkActions();
        console.log('=== END DESELECT ALL BUTTON ===');
    });
    
    // Handle bulk delete
    $(document).on('click', '#bulkDeleteBtn', function() {
        const selectedIds = Array.from(selectedInvoiceIds);
        console.log('Bulk delete button clicked');
        console.log('Selected IDs for deletion:', selectedIds);
        
        if (selectedIds.length === 0) {
            console.log('No items selected for deletion');
            return;
        }
        
        const csrfToken = $("meta[name='csrf-token']").attr("content");
        console.log('CSRF token retrieved:', csrfToken);
        
        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete ${selectedIds.length} invoice(s). This action cannot be undone!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, delete ${selectedIds.length} invoice(s)!`,
            cancelButtonText: 'No, cancel!'
        }).then((result) => {
            console.log('Bulk delete confirmation result:', result);
            
            if (result.isConfirmed) {
                console.log('User confirmed bulk deletion');
                // Show loading state
                $('#bulkDeleteBtn').prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Deleting...');
                
                console.log('Sending AJAX request for bulk deletion');
                $.ajax({
                    url: '/invoices/bulk-delete',
                    type: 'POST',
                    data: {
                        "_token": csrfToken,
                        "invoice_ids": selectedIds
                    },
                    success: function (response) {
                        console.log('Bulk delete AJAX success:', response);
                        
                        if (response.success) {
                            console.log('Bulk deletion successful');
                            // Clear selected items
                            selectedInvoiceIds.clear();
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                console.log('Reloading page after successful deletion');
                                location.reload();
                            });
                        } else {
                            console.log('Bulk deletion failed:', response.message);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Something went wrong.'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error deleting invoices:", error);
                        console.error("XHR response:", xhr.responseText);
                        console.error("Status:", status);
                        
                        let errorMessage = 'There was an error deleting the invoices. Please try again.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: errorMessage
                        });
                    },
                    complete: function() {
                        console.log('Bulk delete AJAX request completed');
                        // Reset button state
                        $('#bulkDeleteBtn').prop('disabled', false).html('<i class="bi bi-trash"></i> Delete Selected');
                    }
                });
            } else {
                console.log('User cancelled bulk deletion');
            }
        });
    });
    
    // Original single delete functionality (keep existing)
    $(document).on('click', '.delete-btn', function () {
        const invoiceId = $(this).data('id');
        const csrfToken = $("meta[name='csrf-token']").attr("content");
        
        console.log('Single delete button clicked for invoice ID:', invoiceId);

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!'
        }).then((result) => {
            console.log('Single delete confirmation result:', result);
            
            if (result.isConfirmed) {
                console.log('User confirmed single deletion');
                
                $.ajax({
                    url: '/invoices/' + invoiceId,
                    type: 'DELETE',
                    data: {
                        "_token": csrfToken
                    },
                    success: function (response) {
                        console.log('Single delete AJAX success:', response);
                        
                        if (response.success) {
                            console.log('Single deletion successful');
                            // Remove from selected items if it was selected
                            selectedInvoiceIds.delete(invoiceId);
                            console.log('Removed deleted invoice from selections:', invoiceId);
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                console.log('Reloading page after successful single deletion');
                                location.reload();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error deleting invoice:", error);
                        console.error("XHR response:", xhr.responseText);
                        console.error("Status:", status);
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'There was an error deleting the invoice. Please try again.'
                        });
                    }
                });
            } else {
                console.log('User cancelled single deletion');
            }
        });
    });
    
    // Handle pagination clicks - preserve selected items
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        
        console.log('Pagination link clicked:', url);
        
        // Load new page via AJAX if you're using AJAX pagination
        // Otherwise, just navigate normally but preserve selections in sessionStorage
        if (url) {
            console.log('Storing selected items in sessionStorage');
            
            // Store selected items in sessionStorage for persistence
            if (selectedInvoiceIds.size > 0) {
                const selectedArray = Array.from(selectedInvoiceIds);
                sessionStorage.setItem('selectedInvoiceIds', JSON.stringify(selectedArray));
                console.log('Stored selections in sessionStorage:', selectedArray);
            } else {
                sessionStorage.removeItem('selectedInvoiceIds');
                console.log('Removed selections from sessionStorage');
            }
            
            console.log('Navigating to:', url);
            window.location.href = url;
        }
    });
    
    // Initialize: restore selections from sessionStorage and current page
    function initialize() {
        console.log('=== INITIALIZATION ===');
        
        // Check if sessionStorage is available
        try {
            const testKey = 'test';
            sessionStorage.setItem(testKey, 'test');
            sessionStorage.removeItem(testKey);
            console.log('✓ SessionStorage is available');
        } catch (e) {
            console.error('✗ SessionStorage is not available:', e);
        }
        
        // Restore from sessionStorage if available
        const storedSelections = sessionStorage.getItem('selectedInvoiceIds');
        console.log('Raw stored selections:', storedSelections);
        
        if (storedSelections) {
            try {
                const storedIds = JSON.parse(storedSelections);
                selectedInvoiceIds = new Set(storedIds);
                console.log('✓ Restored selections from sessionStorage:', storedIds);
            } catch (e) {
                console.error('✗ Error parsing stored selections:', e);
                selectedInvoiceIds = new Set();
            }
        } else {
            console.log('No stored selections found in sessionStorage');
        }
        
        // Check what's currently on the page
        const currentCheckboxes = $('.invoice-checkbox');
        console.log('Current page has', currentCheckboxes.length, 'checkboxes');
        currentCheckboxes.each(function(index) {
            const id = $(this).data('id');
            console.log(`Checkbox ${index + 1}: ID = ${id}, element =`, this);
        });
        
        // Restore checkbox states for current page
        restoreCheckboxStates();
        console.log('=== INITIALIZATION COMPLETE ===');
    }
    
    // Initialize on page load
    initialize();
    
    // Add a test function to verify everything is working
    console.log('=== TESTING FUNCTIONALITY ===');
    
    // Test clicking a checkbox programmatically
    setTimeout(function() {
        const firstCheckbox = $('.invoice-checkbox').first();
        if (firstCheckbox.length > 0) {
            console.log('Testing first checkbox click...');
            firstCheckbox.trigger('click');
            
            setTimeout(function() {
                console.log('Reverting test click...');
                firstCheckbox.trigger('click');
            }, 1000);
        }
    }, 2000);
}

// Make sure the function is properly closed
console.log('Invoice management script loaded and ready');

// Add this to your existing JavaScript if you're using AJAX pagination

// Handle AJAX pagination
$(document).on('click', '.pagination a', function(e) {
    e.preventDefault();
    const url = $(this).attr('href');
    
    console.log('AJAX pagination link clicked:', url);
    
    if (url) {
        console.log('Loading content via AJAX');
        // Show loading state
        $('#invoiceTableBody').html('<tr><td colspan="11" class="text-center py-4"><i class="bi bi-hourglass-split"></i> Loading...</td></tr>');
        
        $.get(url, function(data) {
            console.log('AJAX pagination successful');
            // Update table content
            $('.table-responsive').html(data);
            
            // Restore checkbox states for the new page
            restoreCheckboxStates();
            
            // Update URL without page reload
            window.history.pushState({}, '', url);
            console.log('Updated browser history to:', url);
        }).fail(function(xhr, status, error) {
            console.error('AJAX pagination failed:', error);
            console.error('XHR response:', xhr.responseText);
            console.error('Status:', status);
            
            $('#invoiceTableBody').html('<tr><td colspan="11" class="text-center text-danger py-4">Error loading data. Please refresh the page.</td></tr>');
        });
    }
});

// Handle browser back/forward buttons
$(window).on('popstate', function() {
    console.log('Browser back/forward button used - reloading page');
    location.reload();
});

$(document).ready(function () {
    fetch('https://restcountries.com/v3.1/all?fields=currencies')
        .then(response => response.json())
        .then(data => {
            const currencySelect = $('#currency');
            const currencies = new Set();

            data.forEach(country => {
                if (country.currencies) {
                    Object.keys(country.currencies).forEach(code => currencies.add(code));
                }
            });

            const sortedCurrencies = [...currencies].sort();

            sortedCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });

            currencySelect.select2({
                width: '100%',
                dropdownParent: null
            });

            currencySelect.on('select2:opening', function () {
                $('.select2-dropdown').remove();
            });

            currencySelect.on('select2:open', function () {
                setTimeout(function () {
                    const selectPos = currencySelect.offset();
                    const selectHeight = currencySelect.outerHeight();
                    const selectWidth = currencySelect.outerWidth();

                    $('.select2-dropdown')
                        .css({
                            'position': 'fixed',
                            'top': (selectPos.top + selectHeight) + 'px',
                            'left': selectPos.left + 'px',
                            'width': selectWidth + 'px',
                            'margin-top': '2px',
                            'margin-bottom': '0',
                            'display': 'block'
                        })
                        .removeClass('select2-dropdown--above')
                        .addClass('select2-dropdown--below');
                }, 0);
            });
        })
        .catch(error => console.error('Error loading currencies:', error));
});

$(document).ready(function () {
    console.log('📦 invoices.js loaded');

    // Reset validation state when modal opens
    $('#createInvoiceModal').on('show.bs.modal', function () {
        resetFormValidation();
    });

    $('#saveInvoiceBtn').on('click', function (e) {
        e.preventDefault();
        console.log('✅ Save Invoice button clicked');

        // Reset previous validation errors
        resetFormValidation();

        const formData = {
            invoice_no: $('#invoice_no').val(),
            date_issued: $('#date_issued').val(),
            client_id: $('#client_id').val(),
            status: $('#status').val(),
            expenses: $('#expenses').val(),
            gross_month: $('#gross_month').val()
            // Include other fields as needed
        };

        console.log('📤 Sending formData:', formData);

        $.ajax({
            url: '/invoices',
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                console.log('✅ AJAX Success:', response);
                
                // Reset form and hide modal before showing success message
                $('#createInvoiceForm')[0].reset();
                $('#createInvoiceModal').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            },
            error: function (xhr) {
                console.log('❌ AJAX Error:', xhr);

                const errors = xhr.responseJSON.errors;
                
                if (errors) {
                    // Display validation errors
                    for (let field in errors) {
                        $(`#${field}-error`).html(errors[field][0]).show();
                        $(`#${field}`).addClass('is-invalid');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong',
                        text: xhr.responseJSON?.message || 'Please try again later.'
                    });
                }
            }
        });
    });

    // Helper function to reset form validation state
    function resetFormValidation() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').html('').hide();
    }
});
$(document).ready(function () {
    // Initialize status styling on page load
    initializeStatusStyles();
    
    // Trigger AJAX request when status is selected
    $('#statusFilter').on('change', function () {
        const selectedStatus = $(this).val();
        
        // Update status filter styling immediately
        updateStatusStyling($(this), selectedStatus);

        $.ajax({
            url: '/invoices/filter', // Your route to filter invoices
            type: 'GET',
            data: {
                status: selectedStatus
            },
            success: function (response) {
                // Debug: Check what the server is returning
                console.log("Full server response:", response);
                console.log("Table rows HTML:", response.tableRows);
                
                // Check if response.tableRows contains proper table structure
                if (response.tableRows && response.tableRows.trim() !== '') {
                    // Update the table body with the filtered invoices
                    $('#invoiceTableBody').html(response.tableRows);
                } else {
                    // If no data is returned, show "No Data Found" message with icons
                    $('#invoiceTableBody').html(`
                        <tr>
                            <td colspan="10" class="text-center text-muted">
                                <i class="bi bi-emoji-frown-fill" style="font-size: 2rem;"></i>
                                <p class="mt-2" style="font-size: 1.2rem; color: #6c757d;">
                                    <strong>No invoices found</strong><br> 
                                    for the selected status. Please try a different filter.
                                </p>
                            </td>
                        </tr>
                    `);
                }

                // Re-initialize status styling after table refresh with delay
                setTimeout(function() {
                    initializeStatusStyles();
                    applyRowColors();
                }, 100);

                // Optionally, update the pagination links
                if (response.pagination) {
                    $('.d-flex.justify-content-center').html(response.pagination);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error filtering invoices:", error);
            }
        });
    });
    
    // Handle individual status changes in table rows (using event delegation)
    $(document).on('change', '.status-select', function() {
        const invoiceId = $(this).data('id');
        const newStatus = $(this).val();
        const csrfToken = $("meta[name='csrf-token']").attr("content");
        const $select = $(this);
        const row = $(this).closest('tr');
        
        // Send AJAX request to update status
        $.ajax({
            url: '/invoices/' + invoiceId + '/status',
            type: 'PUT',
            data: {
                _token: csrfToken,
                status: newStatus
            },
            success: function(response) {
                if (response.success) {
                    // Update select styling
                    updateStatusStyling($select, newStatus);
                    
                    // Update row color
                    applyRowColor(row, newStatus);
                    
                    // Show success message if SweetAlert is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            text: response.message || 'Invoice status has been updated.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error("Error updating status:", error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'There was an error updating the invoice status.'
                    });
                }
            }
        });
    });
    
    // Helper functions
    function initializeStatusStyles() {
        // Style the main table status selects
        $('.status-select').each(function() {
            const status = $(this).val();
            const row = $(this).closest('tr');
            
            updateStatusStyling($(this), status);
            applyRowColor(row, status);
        });
        
        // Style the filter dropdown
        const filterStatus = $('#statusFilter').val();
        updateStatusStyling($('#statusFilter'), filterStatus);
    }
    
    function updateStatusStyling(selectElement, status) {
        // Reset Bootstrap classes first
        selectElement.removeClass(function (index, className) {
            return (className.match(/(^|\s)bg-\S+/g) || []).join(' ');
        });
        selectElement.removeClass('text-white text-dark');
        
        // Apply Bootstrap classes based on status
        const statusClassMap = {
            'Done': 'bg-primary text-white',
            'Offset': 'bg-primary text-white',
            'Revised': 'bg-primary text-white',
            'Billed': 'bg-warning text-dark',
            'Cancelled': 'bg-danger text-white'
        };
        
        if (statusClassMap[status]) {
            selectElement.addClass(statusClassMap[status]);
        } else {
            // For "All Statuses" or empty values, use default styling
            selectElement.addClass('bg-secondary text-white');
        }
    }
    
    function applyRowColors() {
        $('#invoiceTableBody tr').each(function() {
            const status = $(this).find('.status-select').val();
            if (status) {
                applyRowColor($(this), status);
            }
        });
    }
    
    function applyRowColor(row, status) {
        // First reset all styling
        row.removeClass('table-primary table-danger table-warning table-info table-success');
        
        // Apply styling based on status
        if (['Done', 'Offset', 'Revised'].includes(status)) {
            row.addClass('table-primary');
        } else if (status === 'Billed') {
            row.addClass('table-warning');
        } else if (status === 'Cancelled') {
            row.addClass('table-danger');
        }
    }
});
$(document).ready(function () {
    let currentPage = 1;
    let currentSearch = '';
    let isLoading = false; // Flag to prevent concurrent requests
    
    // Function to load deleted invoices with pagination and search
    function loadDeletedInvoices(page = 1, search = '') {
        // Prevent multiple concurrent requests
        if (isLoading) {
            console.log('Request already in progress, skipping...');
            return;
        }
        
        isLoading = true;
        console.log('Loading deleted invoices - Page:', page, 'Search:', search);
        
        $.ajax({
            url: '/invoices/deleted',
            type: 'GET',
            data: {
                page: page,
                search: search
            },
            success: function (response) {
                $('#deleted-invoices-table').html(response.html);
                currentPage = page;
                currentSearch = search;
            },
            error: function (xhr, status, error) {
                console.error("Error loading deleted invoices:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to load deleted invoices. Please try again.'
                });
            },
            complete: function() {
                isLoading = false; // Reset loading flag
            }
        });
    }
    
    // Make loadDeletedInvoices globally accessible
    window.loadDeletedInvoices = loadDeletedInvoices;
    
    // Event listener for the tab change, using Bootstrap's 'shown.bs.tab' event
    $('#deleted-invoices-tab').on('shown.bs.tab', function () {
        // Reset search and pagination when tab is shown
        document.getElementById('searchDeleted').value = '';
        currentSearch = '';
        currentPage = 1;
        loadDeletedInvoices(1, '');
    });
    
    // Search functionality
    $('#searchDeletedBtn').off('click').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const searchValue = $('#searchDeleted').val().trim();
        currentSearch = searchValue;
        currentPage = 1;
        loadDeletedInvoices(1, searchValue);
        
        return false; // Prevent any default action
    });
    
    // Search on Enter key
    $('#searchDeleted').off('keypress').on('keypress', function(e) {
        if (e.which === 13) { // Enter key
            e.preventDefault();
            e.stopPropagation();
            
            const searchValue = $(this).val().trim();
            currentSearch = searchValue;
            currentPage = 1;
            loadDeletedInvoices(1, searchValue);
            
            return false; // Prevent form submission
        }
    });
    
    // FIXED: Pagination event handler with proper event prevention
    $(document).off('click', '.deleted-pagination').on('click', '.deleted-pagination', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation(); // Stop all event propagation
        
        const page = parseInt($(this).data('page'));
        console.log('Pagination clicked - Page:', page, 'Current Page:', currentPage);
        
        // Prevent clicking the same page or invalid page
        if (page === currentPage || !page || isLoading || isNaN(page)) {
            console.log('Ignoring pagination click - invalid page or already loading');
            return false;
        }
        
        // Additional check for active page
        if ($(this).closest('.page-item').hasClass('active')) {
            console.log('Ignoring click on active page');
            return false;
        }
        
        loadDeletedInvoices(page, currentSearch);
        return false; // Ensure no default action
    });

    // Restore deleted invoice
    $(document).on('click', '.restore-invoice', function (e) {
        e.preventDefault();
        e.stopPropagation();
        
        const invoiceId = $(this).data('id');
        const button = $(this);
        
        // Show confirmation dialog
        Swal.fire({
            title: 'Restore Invoice?',
            text: 'Are you sure you want to restore this invoice?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, restore it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Disable button during request
                button.prop('disabled', true);
                
                $.ajax({
                    url: '/invoices/' + invoiceId + '/restore',
                    type: 'POST',
                    data: {
                        "_token": $("meta[name='csrf-token']").attr("content")
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Restored!',
                                text: response.message,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                // Reload the current page of deleted invoices
                                loadDeletedInvoices(currentPage, currentSearch);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to restore invoice.'
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error restoring invoice:", error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'There was an error restoring the invoice. Please try again.'
                        });
                    },
                    complete: function() {
                        // Re-enable button
                        button.prop('disabled', false);
                    }
                });
            }
        });
        
        return false; // Prevent default action
    });
});


$(document).on('click', '.delete-invoice', function () {
    const invoiceId = $(this).data('id'); // Get the invoice ID
    const csrfToken = $("meta[name='csrf-token']").attr("content"); // Get CSRF token from the meta tag

    // Use SweetAlert for confirmation
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33', // Red color for the 'Yes' button
        cancelButtonColor: '#6c757d', // Grey color for the 'No' button
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, cancel!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Proceed with the AJAX request if confirmed
            $.ajax({
                url: '/invoices/' + invoiceId, // Use the correct destroy route URL
                type: 'DELETE',
                data: {
                    "_token": csrfToken // Include CSRF token
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 2000
                        }).then(() => {
                            // Reload page to reflect changes or remove the row directly from the DOM
                            location.reload();
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error deleting invoice:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'There was an error deleting the invoice. Please try again.'
                    });
                }
            });
        }
    });
});


$(document).on('change', '.gross-month-select', function () {
    const selectElement = $(this);
    const invoiceId = selectElement.data('id');
    const grossMonth = selectElement.val();

    // Disable the select while submitting
    selectElement.prop('disabled', true);

    $.ajax({
        url: `/invoices/${invoiceId}/update-gross-month`, // ✅ Your correct endpoint
        method: 'POST',
        data: {
            gross_month: grossMonth,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: response.message,
                timer: 1500,
                showConfirmButton: false
            });
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Failed to update gross month.'
            });
        },
        complete: function () {
            selectElement.prop('disabled', false);
        }
    });
});
$(document).on('blur', '.expenses-input', function () {
    const input = $(this);
    const invoiceId = input.data('id');
    const newExpenses = parseFloat(input.val()).toFixed(2);

    if (isNaN(newExpenses)) return;

    input.prop('disabled', true);

    $.ajax({
        url: `/invoices/${invoiceId}/expenses`,
        method: 'POST',
        data: {
            expenses: newExpenses,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: response.message,
                timer: 1500,
                showConfirmButton: false
            });
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'Failed to update expenses.'
            });
        },
        complete: function () {
            input.prop('disabled', false);
        }
    });
});

// ✅ Allow user to press ENTER to trigger the update (by triggering blur)
$(document).on('keypress', '.expenses-input', function (e) {
    if (e.which === 13) {
        e.preventDefault();
        $(this).blur(); // Triggers the blur, which sends the AJAX request
    }
});
function restoreClient(clientId, clientName) {
    if (confirm('Are you sure you want to restore "' + clientName + '"?')) {
        $.ajax({
            url: '/clients/' + clientId + '/restore',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    showAlert('success', response.message);
                    
                    // Remove the row from the table or refresh the trashed list
                    $('#client-row-' + clientId).fadeOut(300, function() {
                        $(this).remove();
                        
                        // Check if table is empty now
                        if ($('tbody tr').length === 0) {
                            location.reload(); // Reload to show "No deleted clients found" message
                        }
                    });
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while restoring the client.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                showAlert('danger', errorMessage);
            }
        });
    }
}

function restoreAllClients() {
    if (confirm('Are you sure you want to restore all deleted clients?')) {
        $.ajax({
            url: '/clients/restore-all',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    // Reload the page or refresh the trashed list
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function(xhr) {
                let errorMessage = 'An error occurred while restoring clients.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                showAlert('danger', errorMessage);
            }
        });
    }
}

function showAlert(type, message) {
    // You can customize this based on your existing alert system
    // This assumes you have a Bootstrap alert system
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Add alert to the top of the page or specific container
    $('.alert').remove(); // Remove existing alerts
    $('body').prepend(alertHtml);
    
    // Auto-hide success alerts after 3 seconds
    if (type === 'success') {
        setTimeout(function() {
            $('.alert-success').fadeOut();
        }, 3000);
    }
}
$(document).on('click', '.edit-btn', function () {
    const invoiceId = $(this).data('id');

    $.ajax({
        url: '/load-invoice-modal',
        method: 'GET',
        data: { id: invoiceId },
        success: function(response) {
            $('#pageContainer').html(response); // dynamically replace content

            // Restore CSRF
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize scripts
            initInvoiceFormScripts();
        },
        error: function () {
            alert('Failed to load invoice page.');
        }
    });
});

$(document).ready(function() {
    // Handle gross month date picker change
    $(document).on('change', '.gross-month-select', function() {
        const invoiceId = $(this).data('id');
        const grossMonth = $(this).val();
        const $input = $(this);
        
        if (!grossMonth) {
            return;
        }

        // Show loading state
        $input.prop('disabled', true);
        
        // Optional: Show loading indicator
        const originalBg = $input.css('background-color');
        $input.css('background-color', '#f8f9fa');

        $.ajax({
            url: `/invoices/${invoiceId}/update-gross-month`,
            method: 'POST',
            data: {
                gross_month: grossMonth,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    showNotification('success', response.message);
                    
                    // Optional: Update any display elements
                    if (response.data && response.data.formatted_date) {
                        $(`[data-invoice-gross-month="${invoiceId}"]`).text(response.data.formatted_date);
                    }
                } else {
                    showNotification('error', response.message || 'Failed to update gross month');
                    // Revert the input value if needed
                }
            },
            error: function(xhr) {
                let errorMessage = 'Failed to update gross month';
                
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    if (errors && errors.gross_month) {
                        errorMessage = errors.gross_month[0];
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                showNotification('error', errorMessage);
                console.error('Error updating gross month:', xhr);
            },
            complete: function() {
                // Restore input state
                $input.prop('disabled', false);
                $input.css('background-color', originalBg);
            }
        });
    });

    // Notification helper function
    function showNotification(type, message) {
        // Using toastr (if available)
        if (typeof toastr !== 'undefined') {
            toastr[type](message);
            return;
        }
        
        // Using SweetAlert (if available)
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: type === 'success' ? 'success' : 'error',
                title: type === 'success' ? 'Success!' : 'Error!',
                text: message,
                timer: 3000,
                showConfirmButton: false
            });
            return;
        }
        
        // Fallback to alert
        alert(message);
    }
});


// Add this to your main JavaScript file or as a separate utility file


/* Add this to your JS file or in a script tag
$(document).ready(function() {
    // Event listener for the view invoice button
    $(document).on('click', '.view-invoice', function() {
        const invoiceId = $(this).data('id');
        const modal = $('#pdfViewerModal');
        const pdfContainer = $('#pdfContainer');
        
        // Clear previous content
        pdfContainer.html('');
        
        // Add loading indicator
        pdfContainer.html('<div class="text-center"><i class="bi bi-hourglass-split fa-spin"></i> Loading invoice...</div>');
        
        // Show modal with slide effect
        modal.modal('show');
        
        // Make AJAX request to get PDF
        $.ajax({
            url: `/invoices/pdf/${invoiceId}`,
            type: 'GET',
            xhrFields: {
                responseType: 'blob'
            },
            success: function(response) {
                // Create blob URL for the PDF
                const blobUrl = URL.createObjectURL(response);
                
                // Update the download button's href
                $('#downloadPdfBtn').attr('href', blobUrl);
                $('#downloadPdfBtn').attr('download', `invoice_${invoiceId}.pdf`);
                
                // Create PDF viewer iframe with slide animation
                const iframe = $('<iframe>', {
                    src: blobUrl,
                    width: '100%',
                    height: '100%',
                    style: 'border: none; transform: translateY(20px); opacity: 0; transition: all 0.3s ease;'
                });
                
                // Replace loading indicator with PDF iframe
                pdfContainer.html('');
                pdfContainer.append(iframe);
                
                // Trigger animation
                setTimeout(() => {
                    iframe.css({
                        'transform': 'translateY(0)',
                        'opacity': 1
                    });
                }, 100);
            },
            error: function(xhr) {
                pdfContainer.html(`<div class="alert alert-danger">Error loading invoice: ${xhr.statusText}</div>`);
            }
        });
    });
});*/