@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enhanced User Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-light: #edf2ff;
            --accent-color: #3f37c9;
            --success-color: #0cce6b;
            --warning-color: #ff9e00;
            --danger-color: #ea4c46;
            --gray-light: #f8f9fa;
            --gray-dark: #343a40;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(149, 157, 165, 0.1);
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 1.5rem;
            border-bottom: none;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.03em;
            border-top: none;
            border-bottom: 2px solid #e9ecef;
            background-color: #f8f9fa;
            color: #495057;
        }
        
        .table td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            border-color: #f1f1f1;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .badge {
            padding: 0.5em 1em;
            font-weight: 500;
            border-radius: 30px;
        }
        
        .badge-admin {
            background-color: var(--primary-color);
            color: white;
        }
        
        .badge-editor {
            background-color: var(--success-color);
            color: white;
        }
        
        .badge-user {
            background-color: var(--warning-color);
            color: white;
        }
        
        .badge-guest {
            background-color: #6c757d;
            color: white;
        }
        
        .btn-edit {
            border-radius: 8px;
            padding: 0.375rem 1rem;
            transition: all 0.2s;
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-edit:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.15);
        }
        
        .search-container {
            position: relative;
        }
        
        .search-input {
            border-radius: 50px;
            padding-left: 40px;
            background-color: white;
            border: 1px solid #e0e0e0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .search-input:focus {
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
            border-color: var(--primary-color);
        }
        
        .search-icon {
            position: absolute;
            left: 14px;
            top: 10px;
            color: #adb5bd;
        }
        
        .search-btn {
            border-radius: 50px;
            padding: 0.375rem 1.5rem;
        }
        
        .modal-content {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }
        
        .modal-footer {
            border-top: none;
            padding: 1.5rem;
        }
        
        .form-select, .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
        }
        
        .pagination {
            gap: 5px;
        }
        
        .page-link {
            border-radius: 8px;
            color: var(--primary-color);
            border: 1px solid #e0e0e0;
            padding: 0.5rem 0.75rem;
        }
        
        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
        
        .alert-success {
            background-color: rgba(12, 206, 107, 0.1);
            color: var(--success-color);
        }
        
        .alert-danger {
            background-color: rgba(234, 76, 70, 0.1);
            color: var(--danger-color);
        }
        
        .alert-info {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .user-row {
            transition: all 0.2s;
        }
        
        .user-row:hover {
            background-color: var(--primary-light);
            transform: translateX(5px);
        }
        
        .stats-card {
            border-radius: 12px;
            padding: 1.5rem;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }
        
        .stats-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }
        
        .stats-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-dark);
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <!-- Using dummy variables that would be populated from the backend -->
    <div id="app">
        <div class="container py-4">
            <div class="row mb-4">
                <!-- Stats Cards Row -->
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background-color: rgba(67, 97, 238, 0.1); color: var(--primary-color);">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h6 class="stats-title">Total Users</h6>
                        <p class="stats-value" id="totalUsers">{{ $usersCount ?? '...' }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background-color: rgba(12, 206, 107, 0.1); color: var(--success-color);">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <h6 class="stats-title">Active Users</h6>
                        <p class="stats-value" id="activeUsers">{{ $activeUsersCount ?? '...' }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background-color: rgba(255, 158, 0, 0.1); color: var(--warning-color);">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                        <h6 class="stats-title">Admin Users</h6>
                        <p class="stats-value" id="adminUsers">{{ $adminUsersCount ?? '...' }}</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon" style="background-color: rgba(234, 76, 70, 0.1); color: var(--danger-color);">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h6 class="stats-title">New This Month</h6>
                        <p class="stats-value" id="newUsers">{{ $newUsersCount ?? '...' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="mb-0 text-white"><i class="bi bi-people me-2"></i>{{ __('User Management') }}</h2>
                                    <p class="text-white-50 mb-0">Manage system users and their access permissions</p>
                                </div>
                                <form class="d-flex" action="{{ route('users.index') }}" method="GET">
                                    <div class="search-container">
                                        <i class="bi bi-search search-icon"></i>
                                        <input type="text" name="search" class="form-control search-input" placeholder="Search users..." value="{{ $search ?? '' }}">
                                    </div>
                                    <button class="btn btn-light ms-2 search-btn" type="submit">
                                        Search
                                    </button>
                                    @if(isset($search) && $search)
                                        <a href="{{ route('users.index') }}" class="btn btn-outline-light ms-2 search-btn">
                                            Clear
                                        </a>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <!-- Status Message -->
                            <div id="statusMessage" class="alert d-none m-3"></div>

                            <!-- Users Table -->
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="10%">Avatar</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th width="15%">Current Role</th>
                                            <th width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($users as $index => $user)
                                        <tr class="user-row" id="user-row-{{ $user->id }}">
                                            <td>{{ $users->firstItem() + $index }}</td>
                                            <td>
                                                <div class="user-avatar" title="{{ $user->name }}">
                                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                                </div>
                                            </td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                            @php
                                                $roleName = is_object($user->role) ? $user->role->name : $user->role;
                                                $roleClass = match (true) {
                                                    str_contains(strtolower($roleName), 'admin') => 'badge-admin',
                                                    str_contains(strtolower($roleName), 'editor') => 'badge-editor',
                                                    str_contains(strtolower($roleName), 'user') => 'badge-user',
                                                    default => 'badge-guest',
                                                };
                                            @endphp

                                            <span class="{{ $roleClass }}">{{ ucfirst($roleName) }}</span>


                                            </td>
                                            <td>
                                                <button 
                                                    data-user-id="{{ $user->id }}" 
                                                    data-user-name="{{ $user->name }}"
                                                    class="edit-role-btn btn btn-edit"
                                                >
                                                    <i class="bi bi-pencil-square me-1"></i> Change Role
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="alert alert-info mb-0 fade-in">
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
                            <div class="mt-4 d-flex justify-content-center pb-4">
                                {{ $users->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Edit Modal -->
        <div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="roleModalLabel"><i class="bi bi-shield me-2"></i>Edit User Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="roleUpdateForm">
                        @csrf
                        <input type="hidden" id="userId" name="user_id">
                        <div class="modal-body p-4">
                            <div class="text-center mb-4">
                                <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.25rem;" id="modalUserAvatar">
                                    JD
                                </div>
                                <h5 id="modalUserName">John Doe</h5>
                            </div>
                            <div class="mb-3">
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
                                <i class="bi bi-check2 me-1"></i> Update Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if elements exist before initializing
        const roleModalElement = document.getElementById('roleModal');
        const roleModal = roleModalElement ? new bootstrap.Modal(roleModalElement) : null;
        const roleUpdateForm = document.getElementById('roleUpdateForm');
        const userIdInput = document.getElementById('userId');
        const statusMessage = document.getElementById('statusMessage');
        const editRoleButtons = document.querySelectorAll('.edit-role-btn');
        const modalUserName = document.getElementById('modalUserName');
        const modalUserAvatar = document.getElementById('modalUserAvatar');
        
        // Function to get badge class based on role name
        function getRoleBadgeClass(roleName) {
            const lowercaseRole = roleName.toLowerCase();
            if (lowercaseRole.includes('admin')) return 'badge-admin';
            if (lowercaseRole.includes('editor')) return 'badge-editor';
            if (lowercaseRole.includes('user')) return 'badge-user';
            return 'badge-guest';
        }
        
        // Show modal when "Change Role" button is clicked
        editRoleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                const userName = this.getAttribute('data-user-name');
                userIdInput.value = userId;
                
                // Update modal with user information
                if (modalUserName) modalUserName.textContent = userName || 'User';
                if (modalUserAvatar) modalUserAvatar.textContent = userName ? userName.substring(0, 2).toUpperCase() : 'U';
                
                // Get current role for this user and preselect it
                const currentRoleBadge = document.getElementById(`role-badge-${userId}`);
                if (currentRoleBadge) {
                    const currentRoleName = currentRoleBadge.textContent.trim();
                    
                    const roleSelect = document.getElementById('roleSelect');
                    if (roleSelect) {
                        Array.from(roleSelect.options).forEach(option => {
                            if (option.textContent === currentRoleName) {
                                option.selected = true;
                            }
                        });
                    }
                }
                
                roleModal.show();
            });
        });
        
        // Handle form submission
        if (roleUpdateForm) {
            roleUpdateForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const userId = userIdInput ? userIdInput.value : null;
                const roleSelect = document.getElementById('roleSelect');
                const roleId = roleSelect ? roleSelect.value : null;
                const roleText = roleSelect ? roleSelect.options[roleSelect.selectedIndex].text : '';
                const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';
                
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            if (!submitButton) return;
            
            const originalText = submitButton.innerHTML;
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...';
            
            fetch(`/users/${userId}/role`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    role_id: roleId
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Update the role badge in the table
                    const roleBadge = document.getElementById(`role-badge-${userId}`);
                    if (roleBadge) {
                        roleBadge.textContent = data.role_name || 'No Role';
                        
                        // Remove all badge classes
                        roleBadge.className = 'badge';
                        
                        // Add appropriate class based on role
                        if (data.role_name) {
                            roleBadge.classList.add(getRoleBadgeClass(data.role_name));
                        } else {
                            roleBadge.classList.add('badge-guest');
                        }
                    }
                    
                    // Highlight the updated row briefly
                    const userRow = document.getElementById(`user-row-${userId}`);
                    if (userRow) {
                        userRow.style.backgroundColor = 'rgba(67, 97, 238, 0.1)';
                        setTimeout(() => {
                            userRow.style.backgroundColor = '';
                        }, 2000);
                    }
                    
                    // Show success message
                    if (statusMessage) {
                        statusMessage.textContent = '✅ ' + data.message;
                        statusMessage.classList.remove('d-none', 'alert-danger');
                        statusMessage.classList.add('alert-success', 'fade-in');
                        
                        // Auto-hide the message after 3 seconds
                        setTimeout(() => {
                            statusMessage.classList.add('d-none');
                        }, 3000);
                    }
                    
                    // Hide modal
                    if (roleModal) {
                        roleModal.hide();
                    }
                }
            })
            .catch(error => {
                // Show error message
                statusMessage.textContent = '❌ An error occurred while updating the role.';
                statusMessage.classList.remove('d-none', 'alert-success');
                statusMessage.classList.add('alert-danger', 'fade-in');
            })
            .finally(() => {
                // Reset button state
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });
    }
        // Populate stats with actual data (this would be done with server-side data)
        function updateStats() {
            // This would normally be populated from the server
            // These are just placeholder values for the demo
            const totalUsersElement = document.getElementById('totalUsers');
            const activeUsersElement = document.getElementById('activeUsers');
            const adminUsersElement = document.getElementById('adminUsers');
            const newUsersElement = document.getElementById('newUsers');
            
         
        }
        
        updateStats();
    });
    
    // This would be in the blade template to help with role badge classes
    function getRoleBadgeClass(roleName) {
        const lowercaseRole = roleName.toLowerCase();
        if (lowercaseRole.includes('admin')) return 'badge-admin';
        if (lowercaseRole.includes('editor')) return 'badge-editor';
        if (lowercaseRole.includes('user')) return 'badge-user';
        return 'badge-guest';
    }

    </script>
@endpush
@endsection