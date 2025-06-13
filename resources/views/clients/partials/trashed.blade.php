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



