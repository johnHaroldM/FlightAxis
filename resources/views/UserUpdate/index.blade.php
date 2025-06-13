@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* Clean Blue & White Theme */
        :root {
            --primary-blue: #2563eb;
            --light-blue: #dbeafe;
            --lighter-blue: #f0f9ff;
            --dark-blue: #1e40af;
            --border-color: #e5e7eb;
            --text-gray: #6b7280;
            --text-dark: #374151;
        }
        
        body {
            background-color: #f8fafc;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
        }
        
        /* Card Styles */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            background: white;
        }
        
        .card-header {
            background: var(--primary-blue);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        /* Stats Cards */
        .stats-card {
            padding: 1.5rem;
            border-radius: 12px;
            background: white;
            border: 1px solid var(--border-color);
            text-align: center;
            transition: all 0.2s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        }
        
        .stats-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 1rem;
            background: var(--lighter-blue);
            color: var(--primary-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 0;
        }
        
        .stats-label {
            color: var(--text-gray);
            font-size: 0.875rem;
            margin: 0;
        }
        
        /* Table Styles */
        .table {
            margin: 0;
        }
        
        .table th {
            background: var(--lighter-blue);
            color: var(--text-dark);
            border: none;
            font-weight: 600;
            padding: 1rem;
            font-size: 0.875rem;
        }
        
        .table td {
            padding: 1rem;
            border-color: var(--border-color);
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background-color: var(--lighter-blue);
        }
        
        /* User Avatar */
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        /* Badges */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .badge-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .badge-light {
            background: var(--light-blue);
            color: var(--primary-blue);
        }
        
        /* Buttons */
        .btn-primary {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1rem;
        }
        
        .btn-primary:hover {
            background: var(--dark-blue);
            border-color: var(--dark-blue);
        }
        
        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: var(--primary-blue);
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        
        .btn-light {
            background: white;
            border-color: var(--border-color);
            color: var(--text-gray);
            border-radius: 8px;
        }
        
        .btn-light:hover {
            background: var(--lighter-blue);
            color: var(--primary-blue);
        }
        
        /* Form Controls */
        .form-control, .form-select {
            border-radius: 8px;
            border-color: var(--border-color);
            padding: 0.75rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
        }
        
        /* Search */
        .search-container {
            position: relative;
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
        }
        
        .search-input {
            padding-left: 2.5rem;
        }
        
        /* Modal */
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .modal-header {
            background: var(--primary-blue);
            color: white;
            border-bottom: none;
            border-radius: 12px 12px 0 0;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 2rem;
        }
        
        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #166534;
        }
        
        .alert-danger {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .alert-info {
            background: var(--lighter-blue);
            color: var(--primary-blue);
        }
        
        /* Pagination */
        .page-link {
            color: var(--primary-blue);
            border-color: var(--border-color);
            border-radius: 8px;
            margin: 0 2px;
        }
        
        .page-item.active .page-link {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        
        /* Utilities */
        .text-muted {
            color: var(--text-gray) !important;
        }
        
        .border-0 {
            border: none !important;
        }
        
        .shadow-sm {
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid py-4">
        <!-- Stats Row -->
        

        <!-- Main Content -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-1">
                                    <i class="bi bi-people me-2"></i>{{ __('User Management') }}
                                </h4>
                                <p class="mb-0 opacity-75">Manage users and their permissions</p>
                            </div>
                            
                            <div class="d-flex gap-3">
                                <!-- Search -->
                                <form class="d-flex" action="{{ route('users.index') }}" method="GET">
                                    <div class="search-container">
                                        <i class="bi bi-search search-icon"></i>
                                        <input type="text" name="search" class="form-control search-input" 
                                               placeholder="Search users..." value="{{ $search ?? '' }}">
                                    </div>
                                    <button class="btn btn-light ms-2" type="submit">Search</button>
                                    @if(isset($search) && $search)
                                        <a href="{{ route('users.index') }}" class="btn btn-light ms-2">Clear</a>
                                    @endif
                                </form>
                                
                                <!-- Add User Button -->
                                <a href="{{ route('users.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Add User
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <!-- Status Message -->
                        <div id="statusMessage" class="alert d-none m-4"></div>

                        <!-- Users Table -->
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="10%">User</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th width="15%">Role</th>
                                        <th width="20%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $index => $user)
                                    <tr id="user-row-{{ $user->id }}">
                                        <td>{{ $users->firstItem() + $index }}</td>
                                        <td>
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('users.activities', $user->id) }}" 
                                               class="text-decoration-none fw-medium">
                                                {{ $user->name }}
                                            </a>
                                        </td>
                                        <td class="text-muted">{{ $user->email }}</td>
                                        <td>
                                            @php
                                                $roleName = is_object($user->role) ? $user->role->name : $user->role;
                                                $badgeClass = str_contains(strtolower($roleName), 'admin') ? 'badge-primary' : 'badge-light';
                                            @endphp
                                            <span class="badge {{ $badgeClass }}" id="role-badge-{{ $user->id }}">
                                                {{ ucfirst($roleName) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('users.activities', $user->id) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="bi bi-activity me-1"></i>Activity
                                                </a>
                                                <button class="btn btn-primary btn-sm edit-role-btn"
                                                        data-user-id="{{ $user->id }}" 
                                                        data-user-name="{{ $user->name }}">
                                                    <i class="bi bi-pencil me-1"></i>Edit Role
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="alert alert-info border-0 shadow-sm">
                                                <i class="bi bi-info-circle me-2"></i>
                                                No users found. {{ isset($search) && $search ? 'Try a different search term.' : '' }}
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($users->hasPages())
                        <div class="d-flex justify-content-center py-4">
                            {{ $users->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Edit Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-shield-check me-2"></i>Edit User Role
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="roleUpdateForm">
                    @csrf
                    <input type="hidden" id="userId" name="user_id">
                    <div class="modal-body text-center">
                        <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;" id="modalUserAvatar">
                            JD
                        </div>
                        <h5 id="modalUserName" class="mb-4">John Doe</h5>
                        
                        <div class="text-start">
                            <label for="roleSelect" class="form-label">Select Role</label>
                            <select id="roleSelect" name="role_id" class="form-select">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
            const roleUpdateForm = document.getElementById('roleUpdateForm');
            const statusMessage = document.getElementById('statusMessage');
            
            // Edit role button handlers
            document.querySelectorAll('.edit-role-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    
                    document.getElementById('userId').value = userId;
                    document.getElementById('modalUserName').textContent = userName;
                    document.getElementById('modalUserAvatar').textContent = userName.substring(0, 2).toUpperCase();
                    
                    roleModal.show();
                });
            });
            
            // Form submission
            roleUpdateForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const userId = document.getElementById('userId').value;
                const roleId = document.getElementById('roleSelect').value;
                const submitButton = this.querySelector('button[type="submit"]');
                
                // Loading state
                const originalText = submitButton.innerHTML;
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Updating...';
                
                fetch(`/users/${userId}/role`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ role_id: roleId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update badge
                        const badge = document.getElementById(`role-badge-${userId}`);
                        badge.textContent = data.role_name;
                        badge.className = `badge ${data.role_name.toLowerCase().includes('admin') ? 'badge-primary' : 'badge-light'}`;
                        
                        // Show success message
                        statusMessage.textContent = '✅ ' + data.message;
                        statusMessage.className = 'alert alert-success m-4';
                        
                        setTimeout(() => statusMessage.classList.add('d-none'), 3000);
                        roleModal.hide();
                    }
                })
                .catch(error => {
                    statusMessage.textContent = '❌ An error occurred while updating the role.';
                    statusMessage.className = 'alert alert-danger m-4';
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                });
            });
        });
    </script>
    @endpush
@endsection