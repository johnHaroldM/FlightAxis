$(document).ready(function () {
    // Bind the delete button click event
    $('.delete-invoice').on('click', function () {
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

    $('#saveInvoiceBtn').on('click', function (e) {
        e.preventDefault();
        console.log('✅ Save Invoice button clicked');

        const formData = {
            invoice_no: $('#invoice_no').val(),
            date_issued: $('#date_issued').val(),
            client_id: $('#client_id').val(),
            currency: $('#currency').val(),
            amount: $('#amount').val(),
            status: $('#status').val(),
            expenses: $('#expenses').val(),
            revenue: $('#revenue').val(),
            description: $('#description').val(),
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
                $('.invalid-feedback').html('').hide();

                if (errors) {
                    for (let field in errors) {
                        $(`#${field}-error`).html(errors[field][0]).show();
                        $(`#${field}`).addClass('is-invalid');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong',
                        text: 'Please try again later.'
                    });
                }
            }
        });
    });
});
$(document).ready(function () {
    // Trigger AJAX request when status is selected
    $('#statusFilter').on('change', function () {
        const selectedStatus = $(this).val();

        $.ajax({
            url: '/invoices/filter', // Your route to filter invoices
            type: 'GET',
            data: {
                status: selectedStatus
            },
            success: function (response) {
                // Update the table body with the filtered invoices
                $('#invoiceTableBody').html(response.tableRows);

                // If no data is returned, show "No Data Found" message with icons
                if (response.tableRows === '') {
                    $('#invoiceTableBody').html(`
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                <i class="bi bi-emoji-frown-fill" style="font-size: 2rem;"></i>
                                <p class="mt-2" style="font-size: 1.2rem; color: #6c757d;">
                                    <strong>No invoices found</strong><br> 
                                    for the selected status. Please try a different filter.
                                </p>
                            </td>
                        </tr>
                    `);
                }

                // Optionally, update the pagination links
                $('.d-flex.justify-content-center').html(response.pagination);
            },
            error: function (xhr, status, error) {
                console.error("Error filtering invoices:", error);
            }
        });
    });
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
$(document).ready(function () {
    // Handle status dropdown change
    $('.status-select').on('change', function () {
        const invoiceId = $(this).data('id');
        const newStatus = $(this).val();
        const csrfToken = $("meta[name='csrf-token']").attr("content");

        $.ajax({
            url: '/invoices/' + invoiceId + '/status',
            type: 'PUT',
            data: {
                _token: csrfToken,
                status: newStatus
            },
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Updated!',
                        text: response.message || 'Invoice status has been updated.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("Error updating status:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'There was an error updating the invoice status.'
                });
            }
        });
    });
});
$(document).ready(function () {
    $('#clientFilter').on('change', function () {
        let clientId = $(this).val();
        let status = $('#statusFilter').val();
        let search = $('#search').val();

        $.ajax({
            url: '/filter-invoices',
            type: 'GET',
            data: {
                client_id: clientId,
                status: status,
                search: search
            },
            success: function (data) {
                $('#invoiceTableBody').html(data); // Replace table body with filtered content
            },
            error: function () {
                alert('Failed to fetch invoices.');
            }
        });
    });

    // Optional: trigger on status change or search
    $('#statusFilter, #searchBtn').on('change click', function () {
        $('#clientFilter').trigger('change');
    });
});

