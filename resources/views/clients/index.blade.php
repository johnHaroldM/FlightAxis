<!-- resources/views/clients/index.blade.php -->
@extends('layouts.app')

@section('content')
<head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('js/invoices.js') }}"></script> <!-- this should contain the ajax -->
</head>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Client Management</h4>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> New Client
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <ul class="nav nav-tabs custom-tabs border-0" id="clientTabs">
                <li class="nav-item">
                    <a class="nav-link active border-0" href="#" id="active-tab">Active Clients</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link border-0" href="#" id="deleted-tab">Archived Clients</a>
                </li>
            </ul>

            <div id="deleted-clients-section" class="p-4" style="display: none;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading archived clients...</p>
                </div>
            </div>

            <div id="active-clients-section">
                @if($clients->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Client Name</th>
                                    <th>Address</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($clients as $client)
                                    <tr>
                                        <td class="ps-4">{{ $loop->iteration }}</td>
                                        <td>{{ $client->client_name }}</td>
                                        <td>
                                            @if($client->address->count() > 0)
                                                @foreach($client->address as $address)
                                                    <div class="mb-1">
                                                        @if($address->building_no){{ $address->building_no }}@endif
                                                        @if($address->street) {{ $address->street }}@endif
                                                        @if($address->city), {{ $address->city }}@endif
                                                        @if($address->region), {{ $address->region }}@endif
                                                        @if($address->postal_code), {{ $address->postal_code }}@endif
                                                        @if($address->country), {{ $address->country }}@endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">No address available</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-outline-secondary btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete({{ $client->id }})" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                <form id="delete-form-{{ $client->id }}" action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display: none;">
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
                    <div class="p-5 text-center">
                        <div class="mb-3">
                            <i class="fas fa-users fa-3x text-muted"></i>
                        </div>
                        <h5>No clients found</h5>
                        <p class="text-muted mb-3">Get started by adding your first client</p>
                        <a href="{{ route('clients.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Client
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .custom-tabs .nav-link {
        color: #6c757d;
        padding: 1rem 1.5rem;
        font-weight: 500;
        border-radius: 0;
        position: relative;
    }

    .custom-tabs .nav-link.active {
        color: #0d6efd;
        background-color: transparent;
        font-weight: 600;
    }

    .custom-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #0d6efd;
    }

    .table > :not(caption) > * > * {
        padding: 0.75rem 0.5rem;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




<script>
    function confirmDelete(clientId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + clientId).submit();
            }
        });
    }
    document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');
    
    // Try to find tabs by class instead of ID
    const deletedTabElement = document.querySelector('.nav-link:not(.active)');
    const activeTabElement = document.querySelector('.nav-link.active');
    
    console.log('Found deleted tab by class:', deletedTabElement);
    console.log('Found active tab by class:', activeTabElement);
    
    if (deletedTabElement) {
        deletedTabElement.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Deleted tab clicked - class handler');
            
            // Toggle active classes
            activeTabElement.classList.remove('active');
            this.classList.add('active');
            
            // Hide/show sections
            document.getElementById('active-clients-section').style.display = 'none';
            const deletedSection = document.getElementById('deleted-clients-section');
            deletedSection.style.display = 'block';
            deletedSection.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading deleted clients...</div>';
            
            // Make fetch request
            fetch('/clients/trashed', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Fetch response received:', response);
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Data received:', data);
                deletedSection.innerHTML = data.html;
            })
            .catch(error => {
                console.error('Fetch error:', error);
                deletedSection.innerHTML = '<div class="alert alert-danger">Failed to load deleted clients: ' + error.message + '</div>';
            });
        });
    } else {
        console.error('Could not find deleted tab element by class!');
    }
    
    // Active tab handler (if needed)
    if (activeTabElement) {
        activeTabElement.addEventListener('click', function(e) {
            e.preventDefault();
            deletedTabElement.classList.remove('active');
            this.classList.add('active');
            document.getElementById('deleted-clients-section').style.display = 'none';
            document.getElementById('active-clients-section').style.display = 'block';
        });
    }
});
</script>

@endsection