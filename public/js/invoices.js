$(document).ready(function () {
    // Bind the delete button click event
    $('.delete-btn').on('click', function () {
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
                    url: '/invoices/' + invoiceId, // Make sure the route matches your destroy route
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
                                location.reload(); // Reload page to reflect changes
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
});



$(document).ready(function() {
    fetch('https://restcountries.com/v3.1/all')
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

            // Populate the dropdown with currency options
            sortedCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });

            // Initialize select2 with a completely custom dropdown position
            currencySelect.select2({
                width: '100%',
                // Remove any positioning options
                dropdownParent: null
            });
            
            // Completely override the dropdown positioning
            currencySelect.on('select2:opening', function() {
                // Prevent the default positioning behavior
                $('.select2-dropdown').remove();
            });
            
            currencySelect.on('select2:open', function() {
                // Wait for Select2 to create the dropdown
                setTimeout(function() {
                    // Get the position of the select element
                    const selectPos = currencySelect.offset();
                    const selectHeight = currencySelect.outerHeight();
                    const selectWidth = currencySelect.outerWidth();
                    
                    // Force the dropdown to be below the select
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
$(document).on('change', '.expenses-input', function () {
    const invoiceId = $(this).data('id');
    const newExpenses = $(this).val();

    $.ajax({
        url: `/invoices/${invoiceId}/expenses`, // route must match backend
        method: 'POST',
        data: {
            expenses: newExpenses,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            if (response.success) {
                alert('Expenses updated successfully.');
            } else {
                alert('Failed to update expenses.');
            }
        },
        error: function () {
            alert('Something went wrong.');
        }
    });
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
    // Trigger to load deleted invoices
    // Event listener for the tab change, using Bootstrap's 'shown.bs.tab' event
    $('#deleted-invoices-tab').on('shown.bs.tab', function () {
        $.ajax({
            url: '/invoices/deleted',  // URL for fetching deleted invoices
            type: 'GET',
            success: function (response) {
                $('#deleted-invoices-table').html(response.html);  // Insert the response HTML into the table
            },
            error: function (xhr, status, error) {
                console.error("Error loading deleted invoices:", error);
            }
        });
    });
    

    // Restore deleted invoice
    $(document).on('click', '.restore-invoice', function () {
        const invoiceId = $(this).data('id');  // Get the invoice ID to restore

        $.ajax({
            url: '/invoices/' + invoiceId + '/restore',  // URL for restoring the invoice
            type: 'POST',
            data: {
                "_token": $("meta[name='csrf-token']").attr("content")  // CSRF token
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
                        // Reload the /invoices page
                        window.location.href = '/invoices'; // Redirect to the invoices page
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
            }
        });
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
function initInvoiceModalHandlers() {
    $(document).ready(function() {
        console.log("Invoice modal handlers initializing");
        
        // Initialize calculations after a short delay to ensure DOM is ready
        setTimeout(function() {
            // Check if we have any rows already
            const existingRows = $('#invoice_items tr.line-item-row').length;
            console.log("Existing rows found:", existingRows);
            
            if (existingRows === 0) {
                // No rows at all, add one
                console.log("No rows found, adding initial row");
                addNewRow();
            } else if (existingRows === 1) {
                // If there's exactly one row but it's not properly formed
                const firstRow = $('#invoice_items tr.line-item-row:first');
                if (firstRow.find('select.item-currency').length === 0 || 
                    firstRow.find('select.item-currency option').length <= 1) {
                    console.log("First row appears incomplete, replacing it");
                    firstRow.remove();
                    addNewRow();
                }
            }
            
            // Initialize calculations for all existing rows
            $('.line-item-row').each(function() {
                calculateRowTotal($(this));
            });
            
            calculateTotal();
        }, 200); // Slightly longer delay to ensure DOM is fully processed
        
        // Initialize select2 for clients if it exists
        if($.fn.select2) {
            $('#client_id').select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
            
            // Initialize any existing item-currency select2 instances
            $('.item-currency').each(function() {
                initializeItemCurrencySelect2($(this));
            });
        }
    });
}
        
        // Handle adding new rows to the invoice items table
        $('#addRowBtn').click(function() {
            console.log("Add row button clicked");
            addNewRow();
        });
        
        // Function to add a new row with proper structure
        function addNewRow() {
            const rowCount = $('.line-item-row').length + 1;
            const selectedCurrency = $('#currency').val() || '';
            
            // Get values from the previous row if it exists
            let prevDescription = '';
            let prevCurrency = selectedCurrency;
            let prevUnitPrice = '0.00';
            
            // If there are existing rows, get values from the last one
            if (rowCount > 1) {
                const lastRow = $('.line-item-row').last();
                prevDescription = lastRow.find('input[name="descriptions[]"]').val() || '';
                prevCurrency = lastRow.find('.item-currency').val() || selectedCurrency;
                prevUnitPrice = lastRow.find('.unit-price').val() || '0.00';
            }
            
            const newRow = `
                <tr class="line-item-row" id="row_${rowCount}">
                    <td>${rowCount}</td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description" value="${prevDescription}">
                    </td>
                    <td>
                        <select class="form-select form-select-sm item-currency" id="item_currency_${rowCount}" name="item_currencies[]">
                            <option value="${prevCurrency}">${prevCurrency || 'Select currency'}</option>
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="${prevUnitPrice}">
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="1">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="0.00" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                    </td>
                </tr>
            `;
            
            $('#invoice_items').append(newRow);
            
            // Initialize select2 for the new row's currency dropdown
            initializeItemCurrencySelect2($(`#item_currency_${rowCount}`));
            
            // Sync the currency from the main dropdown
            syncItemCurrency($(`#item_currency_${rowCount}`), prevCurrency);
            
            // Initialize calculations for the new row
            calculateRowTotal($(`#row_${rowCount}`));
            
            // Update row numbering
            updateRowNumbers();
            
            console.log("New row added:", rowCount);
        }
        
        // Helper function to initialize Select2 for item currency dropdowns
        function initializeItemCurrencySelect2(element) {
            if($.fn.select2) {
                element.select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
            }
        }
        
        // Helper function to sync currency options with the main currency dropdown
        function syncItemCurrency(element, selectedValue) {
            // Get all options from the main currency dropdown
            const currencyOptions = $('#currency option').clone();
            
            // Clear existing options and add the cloned ones
            element.empty().append(currencyOptions);
            
            // Set the selected value
            if (selectedValue) {
                element.val(selectedValue).trigger('change');
            }
        }
        
        // Handle removing rows
        $(document).on('click', '.remove-row', function() {
            // Don't allow removing the last row
            if ($('.line-item-row').length > 1) {
                $(this).closest('tr').remove();
                updateRowNumbers();
                calculateTotal();
                console.log("Row removed, remaining rows:", $('.line-item-row').length);
            } else {
                alert('You cannot remove the last row. At least one item is required.');
            }
        });
        
        // Handle currency change
        $('#currency').change(function() {
            const selectedCurrency = $(this).val();
            console.log("Main currency changed to:", selectedCurrency);
            
            // Update all item currencies to match the main currency
            $('.item-currency').each(function() {
                syncItemCurrency($(this), selectedCurrency);
            });
            
            // Update the currency display in the grand total section
            $('#total_currency').text(selectedCurrency || 'USD');
        });
        
        // Calculate rate when unit price or quantity changes
        $(document).on('input', '.unit-price, .unit-qty', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
            calculateTotal();
        });
        
        // Helper function to calculate a single row's total
        function calculateRowTotal(row) {
            const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
            const unitQty = parseFloat(row.find('.unit-qty').val()) || 0;
            const rate = unitPrice * unitQty;
            
            row.find('.rate').val(rate.toFixed(2));
        }
        
        // Allow manual editing of grand_total if needed
        $('#grand_total').on('input', function() {
            // When user manually edits the grand total, we don't need to do anything else
            // The new value will be submitted with the form
            
            // Update hidden amount field for backend compatibility
            $('#amount').val($(this).val());
        });
        
        // Calculate the grand total from all rates
        function calculateTotal() {
            let total = 0;
            $('.rate').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            
            $('#grand_total').val(total.toFixed(2));
            
            // Also update the hidden fields for backend compatibility
            $('#amount').val(total.toFixed(2));
            
            // Build description from all items
            let descriptions = [];
            $('input[name="descriptions[]"]').each(function(index) {
                const desc = $(this).val();
                if(desc) {
                    descriptions.push(desc);
                }
            });
            $('#description').val(descriptions.join(', '));
            
            console.log("Total calculated:", total.toFixed(2));
        }
        
        // Update row numbers when rows are added or removed
        function updateRowNumbers() {
            $('.line-item-row').each(function(index) {
                const rowNum = index + 1;
                $(this).attr('id', 'row_' + rowNum);
                $(this).find('td:first').text(rowNum);
                
                // Update the item currency ID to maintain proper naming
                $(this).find('.item-currency').attr('id', 'item_currency_' + rowNum);
            });
        }
        
        // Handle client selection
        $('#client_id').change(function() {
            const clientId = $(this).val();
            if(clientId) {
                console.log("Client selected:", clientId);
                // Assuming you have an AJAX endpoint to get client details
                $.ajax({
                    url: `/api/clients/${clientId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#client_name').text(response.client_name || '');
                        $('#client_address').html((response.address || '') + 
                                               (response.address && response.country ? '<br>' : '') + 
                                               (response.country || ''));
                    },
                    error: function(xhr) {
                        console.error('Error fetching client details', xhr);
                    }
                });
            } else {
                $('#client_name').text('');
                $('#client_address').html('');
            }
        });
        
        // Save invoice button click handler
        $('#saveInvoiceBtn').click(function() {
            // Perform form validation
            let isValid = true;
            
            // Reset all validation errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').hide();
            
            // Check required fields
            $('#createReceiptForm [required]').each(function() {
                if(!$(this).val()) {
                    isValid = false;
                    const fieldId = $(this).attr('id');
                    if (fieldId) {
                        $(`#${fieldId}-error`).text('This field is required').show();
                        $(this).addClass('is-invalid');
                    }
                }
            });
            
            // Check if at least one row exists with a description
            if ($('.line-item-row').length === 0) {
                isValid = false;
                alert('You must add at least one invoice item.');
            } else {
                // Check if any description is empty
                let hasEmptyDescription = false;
                $('input[name="descriptions[]"]').each(function() {
                    if (!$(this).val().trim()) {
                        hasEmptyDescription = true;
                        $(this).addClass('is-invalid');
                    }
                });
                
                if (hasEmptyDescription) {
                    isValid = false;
                    alert('All invoice items must have a description.');
                }
            }
            
            if(isValid) {
                console.log("Form is valid, submitting");
                // Submit form via AJAX
                const formData = $('#createInvoiceForm').serialize();
                
                $.ajax({
                    url: '/invoices',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Close modal and refresh page or update UI as needed
                        $('#createInvoiceModal').modal('hide');
                        
                        // Show success message
                        alert('Invoice created successfully!');
                        
                        // Optionally refresh the page or update the invoices table
                        window.location.reload();
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            
                            // Display validation errors
                            for(const field in errors) {
                                const errorMsg = errors[field][0];
                                const fieldId = field.replace(/\./g, '_');
                                $(`#${fieldId}-error`).text(errorMsg).show();
                                $(`#${fieldId}`).addClass('is-invalid');
                            }
                        } else {
                            alert('An error occurred while saving the invoice. Please try again.');
                        }
                    }
                });
            }
        });
        
        // When the modal is shown, ensure the currency is properly set and rows are correct
        $('#createReceiptModal').on('shown.bs.modal', function() {
            console.log("Modal shown");
            
            // Ensure we have a row (backup approach)
            if ($('#invoice_items tr.line-item-row').length === 0) {
                addNewRow();
            }
            
            // Check if any row has incomplete currency setup
            $('.line-item-row').each(function() {
                const currencySelect = $(this).find('.item-currency');
                if (currencySelect.find('option').length <= 1) {
                    // Sync with main currency
                    const selectedCurrency = $('#currency').val();
                    syncItemCurrency(currencySelect, selectedCurrency);
                }
            });
            
            const selectedCurrency = $('#currency').val();
            if (selectedCurrency) {
                $('#total_currency').text(selectedCurrency);
            }
            
            // Recalculate totals
            $('.line-item-row').each(function() {
                calculateRowTotal($(this));
            });
            calculateTotal();
        });
    

    // Fetch currencies from REST Countries API
    fetch('https://restcountries.com/v3.1/all')
        .then(response => response.json())
        .then(data => {
            const currencySelect = $('#currency');
            const currencies = new Set();

            // Extract all available currencies
            data.forEach(country => {
                if (country.currencies) {
                    Object.keys(country.currencies).forEach(code => currencies.add(code));
                }
            });

            const sortedCurrencies = [...currencies].sort();

            // Populate the dropdown with currency options
            sortedCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });

            // Set USD as default if not already set
            if (!currencySelect.val()) {
                currencySelect.val('USD').trigger('change');
            }

            // Initialize select2
            if($.fn.select2) {
                currencySelect.select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
                
                // Also update all item currencies
                $('.item-currency').each(function() {
                    const selectedValue = $(this).val() || currencySelect.val();
                    syncItemCurrency($(this), selectedValue);
                });
            }
            
            console.log("Currencies loaded successfully");
        })
        .catch(error => {
            console.error("Error loading currencies:", error);
            // Fallback - add some common currencies manually
            const commonCurrencies = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'CNY'];
            const currencySelect = $('#currency');
            
            commonCurrencies.forEach(code => {
                const option = new Option(code, code, false, false);
                currencySelect.append(option);
            });
            
            // Set USD as default
            currencySelect.val('USD').trigger('change');
        });
        
    // Helper function to sync item currency with main currency
    function syncItemCurrency(element, selectedValue) {
        // Get all options from the main currency dropdown
        const currencyOptions = $('#currency option').clone();
        
        // Clear existing options and add the cloned ones
        element.empty().append(currencyOptions);
        
        // Set the selected value
        if (selectedValue) {
            element.val(selectedValue).trigger('change');
        }
    }
    
    // Handle file uploads
    $('#receipt_media').on('change', function(e) {
        const filePreview = $('#file-preview');
        const files = e.target.files;
        
        if (files.length > 0) {
            console.log("Files selected:", files.length);
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                
                // Create a card for each file with description field
                const fileElement = $(`
                    <div class="media-preview position-relative">
                        <div class="card" style="width: 200px;">
                            <div class="position-relative" style="height: 150px;">
                                ${file.type.match('image.*') 
                                    ? '<img class="card-img-top img-preview" style="height: 150px; object-fit: cover;">' 
                                    : '<div class="d-flex justify-content-center align-items-center bg-light" style="height: 150px;"><i class="bi bi-file-earmark-pdf fs-1"></i></div>'}
                            </div>
                            <div class="card-body p-2">
                                <input type="text" class="form-control form-control-sm mb-1" name="new_media_desc[]" placeholder="Add description">
                                <p class="small text-truncate mb-0">${file.name}</p>
                                <input type="hidden" name="file_names[]" value="${file.name}">
                            </div>
                        </div>
                    </div>
                `);
                
                if (file.type.match('image.*')) {
                    reader.onload = function(e) {
                        fileElement.find('.img-preview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
                
                filePreview.append(fileElement);
            }
        }
    });
   


$(document).on('click', '.edit-btn', function () {
    const invoiceId = $(this).data('id');

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    $.ajax({
        url: '/load-invoice-modal',
        method: 'GET',
        data: { id: invoiceId },
        success: function(response) {
            $('#pageContainer').html(response);

            // Restore CSRF for AJAX after DOM update
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            // Initialize scripts for the new page
            initInvoiceFormScripts();
        },
        error: function () {
            alert('Failed to load invoice page.');
        }
    });
});

$(document).on('click', '.view-btn', function () {
    const invoiceId = $(this).data('id');
    window.location.href = `/invoices/pdf/${invoiceId}`;
});




// Optional function to fetch and populate invoice data
function fetchInvoiceDetails(id) {
    $.ajax({
        url: `/api/invoices/${id}`, // Adjust based on your endpoint
        method: 'GET',
        success: function(data) {
            // Example: fill fields
            $('#client_id').val(data.client_id).trigger('change');
            $('#currency').val(data.currency).trigger('change');
            $('#grand_total').val(data.total);
            $('#amount').val(data.total);
            
            // Populate line items dynamically (if you return them)
            // You'd clear existing ones and add using addNewRow()
            // This depends on your backend response structure
        },
        error: function () {
            console.log('Could not fetch invoice data.');
        }
    });
}
function initInvoiceAndReceiptHandlers() {
    $(document).ready(function() {
        const hasExistingData = typeof receiptData !== 'undefined' && receiptData;
        // Clean up problematic first row and initialize table structure
        setTimeout(function() {
            // Use specific selectors targeting only the first row
            $('#invoice_items tr.line-item-row:first').remove();
            $('#invoice_items tr:first').remove();
            if (hasExistingData && receiptData.receiptItems && receiptData.receiptItems.length > 0) {
                // If we have existing receipt items, load them
                loadExistingReceiptItems(receiptData.receiptItems);
            } else {
                // Add a fresh row with proper structure for new receipts
                addNewRow();
            }

            
            // Initialize calculations
            calculateTotal();
        }, 100); // Small delay to ensure DOM is fully ready
        
        // Initialize select2 for clients if it exists
        if($.fn.select2) {
            $('#client_id').select2({
                width: '100%',
                dropdownParent: $('#createReceiptModal')
            });
        }
        
        // Handle adding new rows to the invoice items table
        $('#addRowBtn').click(function() {
            addNewRow();
        });
          // Function to load existing receipt items
          function loadExistingReceiptItems(items) {
            // Clear the table first
            $('#invoice_items').empty();
            
            // Add each item from existing data
            items.forEach((item, index) => {
                const rowNum = index + 1;
                const newRow = `
                    <tr class="line-item-row" id="row_${rowNum}">
                        <td>${rowNum}</td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="descriptions[]" 
                                placeholder="Enter description" value="${item.description || ''}">
                        </td>
                        <td>
                            <select class="form-select form-select-sm item-currency" id="item_currency_${rowNum}" name="item_currencies[]">
                                ${$('#currency').html()}
                            </select>
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm unit-price" 
                                name="unit_prices[]" value="${item.unit_price || '0.00'}">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm unit-qty" 
                                name="units[]" value="${item.quantity || '1'}">
                        </td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm rate" 
                                name="rates[]" value="${item.amount || '0.00'}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                        </td>
                    </tr>
                `;
                
                $('#invoice_items').append(newRow);
                
                // Set the currency for this item
                $(`#item_currency_${rowNum}`).val(item.currency || $('#currency').val());
                
                // Initialize select2 if available
                if($.fn.select2) {
                    $(`#item_currency_${rowNum}`).select2({
                        width: '100%',
                        dropdownParent: $('#createReceiptModal')
                    });
                }
                
                // Calculate row total
                calculateRowTotal($(`#row_${rowNum}`));
            });
            
            // If no items were loaded (empty array), add a blank row
            if (items.length === 0) {
                addNewRow();
            }
        }
        
        // Function to add a new row with proper structure
        function addNewRow() {
            const rowCount = $('.line-item-row').length + 1;
            const selectedCurrency = $('#currency').val();
            
            // Get values from the previous row if it exists
            let prevDescription = '';
            let prevCurrency = selectedCurrency;
            let prevUnitPrice = '0.00';
            
            // If there are existing rows, get values from the last one
            if (rowCount > 1) {
                const lastRow = $('.line-item-row:last');
                prevDescription = lastRow.find('input[name="descriptions[]"]').val();
                prevCurrency = lastRow.find('.item-currency').val();
                prevUnitPrice = lastRow.find('.unit-price').val();
            }
            
            const newRow = `
                <tr class="line-item-row" id="row_${rowCount}">
                    <td>${rowCount}</td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="descriptions[]" placeholder="Enter description" value="${prevDescription}">
                    </td>
                    <td>
                        <select class="form-select form-select-sm item-currency" id="item_currency_${rowCount}" name="item_currencies[]">
                            ${$('#currency').html()}
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm unit-price" name="unit_prices[]" value="${prevUnitPrice}">
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm unit-qty" name="units[]" value="1">
                    </td>
                    <td>
                        <input type="number" step="0.01" class="form-control form-control-sm rate" name="rates[]" value="0.00" readonly>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                    </td>
                </tr>
            `;
            
            $('#invoice_items').append(newRow);
            
            // Set the currency of the new row to match the previous row's currency
            $(`#item_currency_${rowCount}`).val(prevCurrency);
            
            // Initialize select2 for the new row's currency dropdown if select2 is available
            if($.fn.select2) {
                $(`#item_currency_${rowCount}`).select2({
                    width: '100%',
                    dropdownParent: $('#createReceiptModal')
                });
            }
            
            // Initialize calculations for the new row
            calculateRowTotal($(`#row_${rowCount}`));
            
            // Update row numbering
            updateRowNumbers();
        }
        
        // Handle removing rows
        $(document).on('click', '.remove-row', function() {
            // Don't allow removing the last row
            if ($('.line-item-row').length > 1) {
                $(this).closest('tr').remove();
                updateRowNumbers();
                calculateTotal();
            } else {
                alert('You cannot remove the last row. At least one item is required.');
            }
        });
        
        // Handle currency change
        $('#currency').change(function() {
            const selectedCurrency = $(this).val();
            
            // Update all item currencies to match the main currency
            $('.item-currency').val(selectedCurrency).trigger('change');
            
            // Update the currency display in the grand total section
            $('#total_currency').text(selectedCurrency || 'USD');
        });
        
        // Calculate rate when unit price or quantity changes
        $(document).on('input', '.unit-price, .unit-qty', function() {
            const row = $(this).closest('tr');
            calculateRowTotal(row);
            calculateTotal();
        });
        
        // Helper function to calculate a single row's total
        function calculateRowTotal(row) {
            const unitPrice = parseFloat(row.find('.unit-price').val()) || 0;
            const unitQty = parseFloat(row.find('.unit-qty').val()) || 0;
            const rate = unitPrice * unitQty;
            
            row.find('.rate').val(rate.toFixed(2));
        }
        
        // Allow manual editing of grand_total if needed
        $('#grand_total').on('input', function() {
            // When user manually edits the grand total, we don't need to do anything else
            // The new value will be submitted with the form
            
            // Update hidden amount field for backend compatibility
            $('#amount').val($(this).val());
        });
        
        // Calculate the grand total from all rates
        function calculateTotal() {
            let total = 0;
            $('.rate').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            
            $('#grand_total').val(total.toFixed(2));
            
            // Also update the hidden fields for backend compatibility
            $('#amount').val(total.toFixed(2));
            
            // Build description from all items
            let descriptions = [];
            $('input[name="descriptions[]"]').each(function(index) {
                const desc = $(this).val();
                if(desc) {
                    descriptions.push(desc);
                }
            });
            $('#description').val(descriptions.join(', '));
        }
        
        // Update row numbers when rows are added or removed
        function updateRowNumbers() {
            $('.line-item-row').each(function(index) {
                const rowNum = index + 1;
                $(this).attr('id', 'row_' + rowNum);
                $(this).find('td:first').text(rowNum);
                
                // Update the item currency ID to maintain proper naming
                $(this).find('.item-currency').attr('id', 'item_currency_' + rowNum);
            });
            calculateTotal();
        }
        
        // Handle client selection
        $('#client_id').change(function() {
            const clientId = $(this).val();
            if(clientId) {
                // Assuming you have an AJAX endpoint to get client details
                $.ajax({
                    url: `/api/clients/${clientId}`,
                    type: 'GET',
                    success: function(response) {
                        $('#client_name').text(response.client_name);
                        $('#client_address').html(response.address + '<br>' + response.country);
                    },
                    error: function(xhr) {
                        console.error('Error fetching client details', xhr);
                    }
                });
            } else {
                $('#client_name').text('');
                $('#client_address').html('');
            }
        });
        function updateBankDetails(id) {
            const option = document.querySelector(`#bank_account_id option[value="${id}"]`);
            if (option) {
                document.getElementById('selected-bank-name').textContent = option.dataset.bankName;
                document.getElementById('selected-account-name').textContent = option.dataset.accountName;
                document.getElementById('selected-account-number').textContent = option.dataset.accountNumber;
                document.getElementById('selected-swift-code').textContent = option.dataset.swiftCode;
            }
        }
        $(document).ready(function () {
            $(document).on('click', '#saveReceiptBtn', function (event) {
                event.preventDefault();
                console.log('🔥 SaveReceiptBtn clicked!');
        
                // Form validation (same logic as before)
                let isValid = true;
                const formSelector = '#createReceiptForm';
        
                $(`${formSelector} [required]`).each(function () {
                    if (!$(this).val()) {
                        isValid = false;
                        const fieldId = $(this).attr('id');
                        $(`#${fieldId}-error`).text('This field is required').show();
                        $(this).addClass('is-invalid');
                    } else {
                        const fieldId = $(this).attr('id');
                        $(`#${fieldId}-error`).hide();
                        $(this).removeClass('is-invalid');
                    }
                });
        
                if (isValid) {
                    $('#saveReceiptBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
        
                    // Create FormData from the form element directly
                    const formData = new FormData(document.getElementById('createReceiptForm'));
                    const fileInput = document.getElementById('receipt_media');
                    console.log('Files selected:', fileInput?.files?.length || 0);

                    // Let's also log what's in the FormData
                    for (const pair of formData.entries()) {
                        console.log(pair[0], pair[1]);
                    }
                    const endpoint = '/save-receipt'; // <-- Always use the correct one
        
                    // Add fields that might not be properly captured
                   // Add your existing form data code
                    formData.append('client_id', $('#client_id').val());
                    formData.append('invoice_id', $('#invoice_id').val());
                    formData.append('date_issued', $('#date_issued').val());
                    formData.append('currency', $('#currency').val());
                    formData.append('grand_total', $('#grand_total').val());

                    // Add extra receipt fields
                    if ($('#trip_reference').length) {
                        formData.append('trip_reference', $('#trip_reference').val());
                        formData.append('operator', $('#operator').val());
                        formData.append('aircraft_type', $('#aircraft_type').val());
                        formData.append('aircraft_registry', $('#aircraft_registry').val());
                        formData.append('remarks', $('#remarks').val());
                        formData.append('payment_terms', $('#payment_terms').val());
                        formData.append('special_mention', $('#special_mention').val());
                    }

                    // Add items
                    $('.line-item-row').each(function (index) {
                        formData.append(`descriptions[${index}]`, $(this).find('input[name="descriptions[]"]').val());
                        formData.append(`item_currencies[${index}]`, $(this).find('.item-currency').val());
                        formData.append(`unit_prices[${index}]`, $(this).find('.unit-price').val());
                        formData.append(`units[${index}]`, $(this).find('.unit-qty').val());
                        formData.append(`rates[${index}]`, $(this).find('.rate').val());
                    });

                    // Add existing media with descriptions
                    const existingMedia = [];
                    $('input[name^="existing_media"]').each(function() {
                        const mediaId = parseInt($(this).val(), 10);
                        if (!isNaN(mediaId)) {
                            existingMedia.push(mediaId);
                        }
                    });

                    // Now properly append them as sequential array items
                    existingMedia.forEach((mediaId, index) => {
                        formData.append(`existing_media[${index}]`, mediaId);
                        
                        // Find the corresponding description input
                        const descInput = $(`input[name="existing_media_desc[${mediaId}]"]`);
                        if (descInput.length) {
                            formData.append(`existing_media_desc[${mediaId}]`, descInput.val());
                        }
                    });

                    // Log the form data to verify
                    console.log('Existing media values:');
                    for (const pair of formData.entries()) {
                        if (pair[0].startsWith('existing_media')) {
                            console.log(pair[0], pair[1], typeof pair[1]);
                        }
                    }

                    // Add new media descriptions (for newly uploaded files)
                    $('input[name="new_media_desc[]"]').each(function(index) {
                        formData.append(`new_media_desc[${index}]`, $(this).val());
                    });

                    // Add the files from the file input
                    const receiptMediaInput = document.getElementById('receipt_media');
                    if (receiptMediaInput.files.length > 0) {
                        for (let i = 0; i < receiptMediaInput.files.length; i++) {
                            formData.append('receipt_media[]', receiptMediaInput.files[i]);
                        }
                    }
                    // File uploads are already included in the FormData object when created from the form element
                    // The FormData constructor automatically captures all form fields including file inputs
        
                    console.log('👉 Sending to endpoint:', endpoint);
                    console.log('🔥 Final form submit prevented!');
                    
                    $.ajax({
                        url: endpoint,
                        type: 'POST',
                        data: formData,
                        processData: false,  // Important for FormData
                        contentType: false,  // Important for FormData
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            $('#saveReceiptBtn').prop('disabled', false).html('Save');
                        
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: 'Receipt saved successfully',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                if (response.receipt_id) {
                                    // Open the PDF download in a new tab
                                    window.open(`/generate-pdf/${response.receipt_id}`, '_blank');
                                
                                    // Optionally go to the receipt view too
                                    const invoiceId = $('#invoice_id').val();
                                    window.location.href = `/invoices/pdf/${invoiceId}`;
                                    
                                } else {
                                    window.location.reload();
                                }
                            });
                            
                        },
                        error: function (xhr) {
                            $('#saveReceiptBtn').prop('disabled', false).html('Save');
                            
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                let errorMessages = '';
                    
                                // Loop through the errors and concatenate them into a single string
                                for (const field in errors) {
                                    const errorMsg = errors[field][0];  // Get the first error message for each field
                                    errorMessages += `${errorMsg}\n`;  // Append error message to the string
                                }
                    
                                // Show the error messages using Swal
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Failed',
                                    text: errorMessages,  // Show the concatenated error messages
                                    confirmButtonText: 'OK'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while saving. Please try again.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        }
                    });
                }
            });
        });
        
        $('#createReceiptForm').on('submit', function(e) {
            e.preventDefault();
            console.log('🚨 SOMETHING ELSE IS TRYING TO SUBMIT THIS FORM!');
        });
        
        // When the modal is shown, ensure the currency is properly set and rows are correct
        $('#createReceiptModal').on('shown.bs.modal', function() {
            // Check if we need to fix rows - this is a backup approach if the document.ready method doesn't work
            if ($('#invoice_items tr.line-item-row').length === 1 && $('#invoice_items tr.line-item-row:first').find('select.item-currency').length === 0) {
                // Remove the problematic row and add a new one
                $('#invoice_items tr.line-item-row:first').remove();
                addNewRow();
            }
            
            const selectedCurrency = $('#currency').val();
            if (selectedCurrency) {
                $('#total_currency').text(selectedCurrency);
            }
        });
        if (hasExistingData) {
            // Set the client
            if (receiptData.client_id) {
                $('#client_id').val(receiptData.client_id).trigger('change');
            }
            
            // Set the currency
            if (receiptData.currency) {
                $('#currency').val(receiptData.currency).trigger('change');
            }
            
            // Additional receipt fields
            if (receiptData.trip_reference) {
                $('#trip_reference').val(receiptData.trip_reference);
            }
            if (receiptData.operator) {
                $('#operator').val(receiptData.operator);
            }
            if (receiptData.aircraft_type) {
                $('#aircraft_type').val(receiptData.aircraft_type);
            }
            if (receiptData.aircraft_registry) {
                $('#aircraft_registry').val(receiptData.aircraft_registry);
            }
            if (receiptData.remarks) {
                $('#remarks').val(receiptData.remarks);
            }
            if (receiptData.payment_terms) {
                $('#payment_terms').val(receiptData.payment_terms);
            }
            
            // Set the total amount
            if (receiptData.amount) {
                $('#grand_total').val(receiptData.amount);
                $('#amount').val(receiptData.amount);
            }
        }
    
    });
  
    
}
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('receipt_media');
    const descriptionContainer = document.getElementById('new-files-description');
    
    fileInput.addEventListener('change', function() {
        // Clear previous entries
        descriptionContainer.innerHTML = '';
        
        if (this.files.length > 0) {
            // Add a heading
            const heading = document.createElement('h6');
            heading.className = 'mb-3';
            heading.textContent = 'Add descriptions for new files:';
            descriptionContainer.appendChild(heading);
            
            // Create description fields for each file
            Array.from(this.files).forEach((file, index) => {
                const fileGroup = document.createElement('div');
                fileGroup.className = 'mb-2 p-2 border rounded';
                
                const nameLabel = document.createElement('p');
                nameLabel.className = 'mb-1 fw-semibold';
                nameLabel.textContent = file.name;
                
                const descInput = document.createElement('input');
                descInput.type = 'text';
                descInput.name = `media_descriptions[]`;
                descInput.className = 'form-control form-control-sm';
                descInput.placeholder = 'Add description for this file';
                
                fileGroup.appendChild(nameLabel);
                fileGroup.appendChild(descInput);
                descriptionContainer.appendChild(fileGroup);
            });
        }
    });
});
// Initialize the combined functionality when document is ready
$(document).ready(function() {
    initInvoiceAndReceiptHandlers();
});
$(document).ready(function() {
    $('#clientFilter').change(function() {
        let clientId = $(this).val();
        
        // If you're also using the search functionality
        let searchTerm = $('#search').val();
        
        $.ajax({
            url: '{{ route("invoices.index") }}',
            type: 'GET',
            data: {
                client_id: clientId,
                search: searchTerm,
                // Include any other filter parameters
            },
            success: function(response) {
                // Update your table with the response
                $('#invoicesTable').html(response);
            }
        });
    });
});

window.addEventListener('submit', function(e) {
    console.log('🔥 SOMETHING submitted the form!');
});
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.gross-month-select').forEach(select => {
        select.addEventListener('change', function () {
            const invoiceId = this.getAttribute('data-id');
            const selectedMonth = this.value;

            Swal.fire({
                title: 'Updating...',
                text: 'Please wait while we update the gross month.',
                didOpen: () => {
                    Swal.showLoading();
                },
                allowOutsideClick: false
            });

            fetch(`/invoices/${invoiceId}/update-gross-month`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ gross_month: selectedMonth })
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();
                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                } else {
                    Swal.fire('Error', data.message || 'Failed to update.', 'error');
                }
            })
            .catch(err => {
                Swal.close();
                Swal.fire('Error', 'Something went wrong.', 'error');
            });
        });
    });
});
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