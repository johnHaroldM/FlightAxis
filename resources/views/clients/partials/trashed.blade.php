@if($clients->count() > 0)
    <div id="deleted-clients-section" class="tab-panel active">
        <!--<div class="mb-3">
            <button type="button" class="btn btn-primary btn-sm" onclick="restoreAllClients()">
                <i class="fas fa-undo"></i> Restore All
            </button>
        </div>-->

        <div class="table-container">
            <table class="clients-table">
                <thead>
                    <tr>
                        <th class="table-header">#</th>
                        <th class="table-header">Client Name</th>
                        <th class="table-header">Deleted At</th>
                        <th class="table-header actions-header">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                        <tr class="table-row" id="client-row-{{ $client->id }}">
                            <td class="table-cell number-cell">{{ $loop->iteration }}</td>
                            <td class="table-cell name-cell">{{ $client->client_name }}</td>
                            <td class="table-cell date-cell">{{ \Carbon\Carbon::parse($client->deleted_at)->format('Y-m-d H:i') }}</td>
                            <td class="table-cell actions-cell">
                                <div class="action-buttons">
                                    <button 
                                        type="button" 
                                        class="action-btn restore-btn" 
                                        onclick="restoreClient({{ $client->id }}, '{{ $client->client_name }}')"
                                        title="Restore"
                                    >
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-users-slash"></i>
        </div>
        <h3 class="empty-title">No deleted clients found</h3>
        <p class="empty-description">Nothing to restore at the moment</p>
    </div>
@endif



<script>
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
</script>
