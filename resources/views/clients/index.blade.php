<!-- resources/views/clients/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Clients</h5>
        <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Client
        </a>
    </div>

    @if($clients->count() > 0)
        <div class="table-responsive">
        <ul class="nav nav-tabs mb-3" id="clientTabs">
    <li class="nav-item">
        <a class="nav-link active" href="#" id="active-tab">Active Clients</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="#" id="deleted-tab">Deleted Clients</a>
    </li>
</ul>

<div id="deleted-clients-section" style="display: none;">
    <div class="text-center text-muted">
        <i class="fas fa-spinner fa-spin"></i> Loading deleted clients...
    </div>
</div>

<div id="active-clients-section">

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $client->client_name }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="confirmDelete({{ $client->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <form id="delete-form-{{ $client->id }}" 
                                          action="{{ route('clients.destroy', $client->id) }}" 
                                          method="POST" style="display: none;">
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
        </div>
    @else
        <div class="alert alert-info">
            No clients found. <a href="{{ route('clients.create') }}">Add your first client</a>.
        </div>
    @endif
</div>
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