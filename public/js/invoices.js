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