<!-- resources/views/clients/index.blade.php -->
@extends('layouts.app')

@section('content')
<head>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('js/invoices.js') }}"></script>
    
<style>
/* Clean Blue & White Theme */
:root {
    --primary-blue: #2563eb;
    --light-blue: #3b82f6;
    --dark-blue: #1d4ed8;
    --blue-50: #eff6ff;
    --blue-100: #dbeafe;
    --blue-200: #bfdbfe;
    --pure-white: #ffffff;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-900: #111827;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --radius: 8px;
    --radius-lg: 12px;
}

.client-management-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
    background-color: var(--gray-50);
    min-height: 100vh;
}

/* Header */
.page-header {
    margin-bottom: 2rem;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0;
    letter-spacing: -0.025em;
}

/* Primary Button */
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background-color: var(--primary-blue);
    color: var(--pure-white);
    padding: 0.75rem 1.5rem;
    border-radius: var(--radius);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: var(--shadow-sm);
}

.btn-primary:hover {
    background-color: var(--dark-blue);
    box-shadow: var(--shadow-md);
    transform: translateY(-1px);
    color: var(--pure-white);
    text-decoration: none;
}

/* Main Card */
.main-card {
    background-color: var(--pure-white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
}

/* Tab Navigation */
.tab-navigation {
    display: flex;
    background-color: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
}

.tab-button {
    flex: 1;
    padding: 1.25rem 2rem;
    background: none;
    border: none;
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--gray-500);
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    border-bottom: 3px solid transparent;
}

.tab-button:hover {
    background-color: var(--blue-50);
    color: var(--gray-700);
}

.tab-button.active {
    color: var(--primary-blue);
    background-color: var(--pure-white);
    border-bottom-color: var(--primary-blue);
}

/* Tab Content */
.tab-content {
    min-height: 400px;
}

.tab-panel {
    display: none;
    padding: 2rem;
}

.tab-panel.active {
    display: block;
}

/* Table Styles */
.table-container {
    border-radius: var(--radius);
    overflow: hidden;
    border: 1px solid var(--gray-200);
}

.clients-table {
    width: 100%;
    border-collapse: collapse;
    background-color: var(--pure-white);
}

.table-header {
    background-color: var(--gray-50);
    padding: 1rem 1.5rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--gray-700);
    border-bottom: 1px solid var(--gray-200);
}

.actions-header {
    text-align: center;
}

.table-row {
    transition: background-color 0.2s ease;
}

.table-row:hover {
    background-color: var(--blue-50);
}

.table-cell {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--gray-100);
    font-size: 0.875rem;
    vertical-align: top;
}

.number-cell {
    font-weight: 600;
    color: var(--gray-500);
    width: 60px;
}

.name-cell {
    font-weight: 600;
    color: var(--gray-900);
}

.address-cell {
    color: var(--gray-600);
    line-height: 1.5;
}

.address-item {
    margin-bottom: 0.25rem;
}

.address-item:last-child {
    margin-bottom: 0;
}

.no-data {
    color: var(--gray-400);
    font-style: italic;
}

.actions-cell {
    text-align: center;
    width: 120px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: var(--radius);
    border: 1px solid var(--gray-300);
    background-color: var(--pure-white);
    color: var(--gray-500);
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.875rem;
}

.edit-btn:hover {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
    color: var(--pure-white);
    box-shadow: var(--shadow-sm);
}

.delete-btn:hover {
    background-color: #dc2626;
    border-color: #dc2626;
    color: var(--pure-white);
    box-shadow: var(--shadow-sm);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 1.5rem;
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.empty-description {
    color: var(--gray-500);
    margin-bottom: 2rem;
    font-size: 1rem;
}

/* Loading State */
.loading-state {
    text-align: center;
    padding: 4rem 2rem;
}

.loading-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid var(--gray-200);
    border-top: 3px solid var(--primary-blue);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 1rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-text {
    color: var(--gray-500);
    font-size: 1rem;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .client-management-container {
        padding: 1rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .header-content {
        flex-direction: column;
        align-items: stretch;
    }
    
    .tab-button {
        padding: 1rem;
        font-size: 0.8rem;
    }
    
    .tab-panel {
        padding: 1rem;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .clients-table {
        min-width: 600px;
    }
    
    .table-header,
    .table-cell {
        padding: 0.75rem 1rem;
    }
    
    .empty-state {
        padding: 2rem 1rem;
    }
    
    .empty-icon {
        font-size: 3rem;
    }
    
    .empty-title {
        font-size: 1.25rem;
    }
}
</style>
</head>

<div class="client-management-container">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Client Management</h1>
            <a href="{{ route('clients.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                <span>New Client</span>
            </a>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="main-card">
        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <button class="tab-button active" id="active-tab">
                <span>Active Clients</span>
            </button>
            <button class="tab-button" id="deleted-tab">
                <span>Archived Clients</span>
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Active Clients Section -->
            <div id="active-clients-section" class="tab-panel active">
                @if($clients->count() > 0)
                    <div class="table-container">
                        <table class="clients-table">
                            <thead>
                                <tr>
                                    <th class="table-header">#</th>
                                    <th class="table-header">Client Name</th>
                                    <th class="table-header">Address</th>
                                    <th class="table-header actions-header">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clients as $client)
                                    <tr class="table-row">
                                        <td class="table-cell number-cell">{{ $loop->iteration }}</td>
                                     <td class="table-cell name-cell">{{ ucwords($client->client_name) }}</td>

                                        <td class="table-cell address-cell">
                                            @if($client->address->count() > 0)
                                                @foreach($client->address as $address)
                                                    <div class="address-item">
                                                        @if($address->building_no){{ $address->building_no }}@endif
                                                        @if($address->street) {{ $address->street }}@endif
                                                        @if($address->city), {{ $address->city }}@endif
                                                        @if($address->region), {{ $address->region }}@endif
                                                        @if($address->postal_code), {{ $address->postal_code }}@endif
                                                        @if($address->country), {{ $address->country }}@endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="no-data">No address available</span>
                                            @endif
                                        </td>
                                        <td class="table-cell actions-cell">
                                            <div class="action-buttons">
                                                <a href="{{ route('clients.edit', $client->id) }}" class="action-btn edit-btn" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                               <button 
                                                    type="button" 
                                                    class="action-btn delete-client-btn" 
                                                    data-client-id="{{ $client->id }}" 
                                                    title="Delete"
                                                >
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            
                                                <form 
                                                    id="delete-client-form-{{ $client->id }}" 
                                                    action="{{ route('clients.destroy', $client->id) }}" 
                                                    method="POST" 
                                                    style="display: none;"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                </form>


                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="empty-title">No clients found</h3>
                        <p class="empty-description">Get started by adding your first client</p>
                        <a href="{{ route('clients.create') }}" class="btn-primary">
                            <i class="fas fa-plus"></i>
                            <span>Add Client</span>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Archived Clients Section -->
            <div id="deleted-clients-section" class="tab-panel">
                <div class="loading-state">
                    <div class="loading-spinner"></div>
                    <p class="loading-text">Loading archived clients...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/invoices.js') }}"></script>

<script>
   document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-client-btn').forEach(button => {
        button.addEventListener('click', function () {
            const clientId = this.getAttribute('data-client-id');

            if (!clientId) {
                console.error('Client ID is missing.');
                return;
            }

            Swal.fire({
                title: 'Delete Client?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                buttonsStyling: false,
                customClass: {
                    popup: 'swal-clean-popup',
                    title: 'swal-clean-title',
                    content: 'swal-clean-content',
                    confirmButton: 'swal-confirm-btn',
                    cancelButton: 'swal-cancel-btn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('delete-client-form-' + clientId);
                    if (form) form.submit();
                }
            });
        });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const activeTab = document.getElementById('active-tab');
    const deletedTab = document.getElementById('deleted-tab');
    const activeSection = document.getElementById('active-clients-section');
    const deletedSection = document.getElementById('deleted-clients-section');

    // Handle deleted/archived tab click
    deletedTab.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Update tab states
        activeTab.classList.remove('active');
        deletedTab.classList.add('active');
        
        // Update section visibility
        activeSection.classList.remove('active');
        deletedSection.classList.add('active');
        
        // Show loading state
        deletedSection.innerHTML = `
            <div class="loading-state">
                <div class="loading-spinner"></div>
                <p class="loading-text">Loading archived clients...</p>
            </div>
        `;
        
        // Fetch archived clients
        fetch('/clients/trashed', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load archived clients');
            }
            return response.json();
        })
        .then(data => {
            deletedSection.innerHTML = data.html;
        })
        .catch(error => {
            deletedSection.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="empty-title">Error Loading Data</h3>
                    <p class="empty-description">${error.message}</p>
                </div>
            `;
        });
    });

    // Handle active tab click
    activeTab.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Update tab states
        deletedTab.classList.remove('active');
        activeTab.classList.add('active');
        
        // Update section visibility
        deletedSection.classList.remove('active');
        activeSection.classList.add('active');
    });
});
</script>

<!-- Additional SweetAlert2 styling for clean theme -->
<style>
.swal-confirm-btn {
    background-color: #dc2626 !important;
    color: white !important;
    border: none !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    margin: 0 0.5rem !important;
}

.swal-cancel-btn {
    background-color: #6b7280 !important;
    color: white !important;
    border: none !important;
    padding: 0.75rem 1.5rem !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    margin: 0 0.5rem !important;
}
</style>

@endsection
