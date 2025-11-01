@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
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
            --success-green: #10b981;
            --danger-red: #ef4444;
            --warning-orange: #f59e0b;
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
        
        /* Inactive row styling */
        .table tbody tr.inactive {
            opacity: 0.6;
            background-color: #f9fafb;
        }
        
        .table tbody tr.inactive:hover {
            background-color: #f3f4f6;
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
            position: relative;
        }
        
        .user-avatar.inactive {
            background: #f3f4f6;
            color: var(--text-gray);
        }
        
        /* Status indicator for avatar */
        .status-indicator {
            position: absolute;
            bottom: -2px;
            right: -2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
        }
        
        .status-indicator.active {
            background-color: var(--success-green);
        }
        
        .status-indicator.inactive {
            background-color: var(--text-gray);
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
        
        .badge-success {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-secondary {
            background: #f1f5f9;
            color: var(--text-gray);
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
        
        .btn-outline-success {
            color: var(--success-green);
            border-color: var(--success-green);
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-outline-success:hover {
            background: var(--success-green);
            border-color: var(--success-green);
        }
        
        .btn-outline-secondary {
            color: var(--text-gray);
            border-color: var(--text-gray);
            border-radius: 8px;
            font-weight: 500;
        }
        
        .btn-outline-secondary:hover {
            background: var(--text-gray);
            border-color: var(--text-gray);
            color: white;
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
        
        .btn-warning {
            background: var(--warning-orange);
            border-color: var(--warning-orange);
            color: white;
            border-radius: 8px;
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
        
        /* Filter Pills */
        .filter-pills {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .filter-pill {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid var(--border-color);
            color: var(--text-gray);
            background: white;
        }
        
        .filter-pill.active {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }
        
        .filter-pill:hover {
            color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        
        .filter-pill.active:hover {
            color: white;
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
        
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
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
        
        /* Dropdown Menu */
        .dropdown-menu {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            color: var(--text-dark);
        }
        
        .dropdown-item:hover {
            background-color: var(--lighter-blue);
            color: var(--primary-blue);
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-color);
        }
        .dropdown-menu {
    z-index: 1050; /* Make sure dropdown is above other elements */
}
    </style>
</head>

<body>
    <div class="container-fluid py-4">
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
                                    <input type="hidden" name="status" value="{{ $status ?? 'all' }}">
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
                        <!-- Status Filters -->
                        <div class="p-4 border-bottom">
                            <div class="filter-pills">
                                <a href="{{ route('users.index', ['search' => $search ?? '']) }}" 
                                   class="filter-pill {{ (!isset($status) || $status === 'all') ? 'active' : '' }}">
                                    <i class="bi bi-people me-1"></i>All Users
                                </a>
                                <a href="{{ route('users.index', ['status' => 'active', 'search' => $search ?? '']) }}" 
                                   class="filter-pill {{ $status === 'active' ? 'active' : '' }}">
                                    <i class="bi bi-check-circle me-1"></i>Active
                                </a>
                                <a href="{{ route('users.index', ['status' => 'inactive', 'search' => $search ?? '']) }}" 
                                   class="filter-pill {{ $status === 'inactive' ? 'active' : '' }}">
                                    <i class="bi bi-pause-circle me-1"></i>Inactive
                                </a>
                            </div>
                        </div>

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
                                        <th width="12%">Role</th>
                                        <th width="10%">Status</th>
                                        <th width="25%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $index => $user)
                                    <tr id="user-row-{{ $user->id }}" class="{{ $user->isInactive() ? 'inactive' : '' }}">
                                        <td>{{ $users->firstItem() + $index }}</td>
                                        <td>
                                            <div class="user-avatar {{ $user->isInactive() ? 'inactive' : '' }}">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                                <div class="status-indicator {{ $user->status }}"></div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('users.activities', $user->id) }}" 
                                               class="text-decoration-none fw-medium {{ $user->isInactive() ? 'text-muted' : '' }}">
                                                {{ $user->name }}
                                                @if($user->isInactive())
                                                    <small class="text-muted d-block">
                                                        Deactivated {{ $user->deactivated_at?->diffForHumans() }}
                                                    </small>
                                                @endif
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
                                            <span class="badge {{ $user->isActive() ? 'badge-success' : 'badge-secondary' }}" 
                                                  id="status-badge-{{ $user->id }}">
                                                @if($user->isActive())
                                                    <i class="bi bi-check-circle me-1"></i>Active
                                                @else
                                                    <i class="bi bi-pause-circle me-1"></i>Inactive
                                                @endif
                                            </span>
                                        </td>
                                        <td>
    <div class="d-flex gap-2">
        <a href="{{ route('users.activities', $user->id) }}" 
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-activity me-1"></i>Activity
        </a>
        
        <!-- Dropdown for more actions -->
        <div class="dropdown">
            <button class="btn btn-light btn-sm" 
                    type="button" 
                    id="dropdownMenuButton-{{ $user->id }}"
                    data-bs-toggle="dropdown" 
                    data-bs-auto-close="true"
                    aria-expanded="false">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton-{{ $user->id }}">
                <li>
                    <a class="dropdown-item edit-role-btn" href="#"
                       data-user-id="{{ $user->id }}" 
                       data-user-name="{{ $user->name }}">
                        <i class="bi bi-pencil me-2"></i>Edit Role
                    </a>
                </li>
                
                @if($user->id !== auth()->id())
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item toggle-status-btn {{ $user->isActive() ? 'text-warning' : 'text-success' }}" 
                           href="#"
                           data-user-id="{{ $user->id }}"
                           data-user-name="{{ $user->name }}"
                           data-current-status="{{ $user->status }}">
                            @if($user->isActive())
                                <i class="bi bi-pause-circle me-2"></i>Deactivate User
                            @else
                                <i class="bi bi-play-circle me-2"></i>Activate User
                            @endif
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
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
                            {{ $users->appends(['search' => $search, 'status' => $status])->links() }}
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

    <!-- Status Confirmation Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalTitle">
                        <i class="bi bi-exclamation-triangle me-2"></i>Confirm Action
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="user-avatar mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;" id="statusModalUserAvatar">
                        JD
                    </div>
                    <h5 id="statusModalUserName" class="mb-3">John Doe</h5>
                    <p id="statusModalMessage" class="text-muted mb-4">
                        Are you sure you want to deactivate this user?
                    </p>
                    
                    <div class="alert alert-warning" id="deactivateWarning" style="display: none;">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This user will be logged out immediately and won't be able to access the system until reactivated.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="confirmStatusToggle">
                        <i class="bi bi-check-lg me-1"></i>Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
            const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
            const roleUpdateForm = document.getElementById('roleUpdateForm');
            const statusMessage = document.getElementById('statusMessage');
            
            let currentUserForStatusToggle = null;
               let isProcessing = false; // Add flag to prevent multiple clicks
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
            
            // Status toggle button handlers
            document.querySelectorAll('.toggle-status-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    const currentStatus = this.dataset.currentStatus;
                    const isActive = currentStatus === 'active';
                    
                    currentUserForStatusToggle = {
                        id: userId,
                        name: userName,
                        currentStatus: currentStatus
                    };
                    
                    // Update modal content
                    document.getElementById('statusModalUserName').textContent = userName;
                    document.getElementById('statusModalUserAvatar').textContent = userName.substring(0, 2).toUpperCase();
                    
                    const modalTitle = document.getElementById('statusModalTitle');
                    const modalMessage = document.getElementById('statusModalMessage');
                    const confirmButton = document.getElementById('confirmStatusToggle');
                    const deactivateWarning = document.getElementById('deactivateWarning');
                    
                    if (isActive) {
                        modalTitle.innerHTML = '<i class="bi bi-pause-circle me-2"></i>Deactivate User';
                        modalMessage.textContent = `Are you sure you want to deactivate ${userName}?`;
                        confirmButton.innerHTML = '<i class="bi bi-pause-circle me-1"></i>Deactivate';
                        confirmButton.className = 'btn btn-warning';
                        deactivateWarning.style.display = 'block';
                    } else {
                        modalTitle.innerHTML = '<i class="bi bi-play-circle me-2"></i>Activate User';
                        modalMessage.textContent = `Are you sure you want to activate ${userName}?`;
                        confirmButton.innerHTML = '<i class="bi bi-play-circle me-1"></i>Activate';
                        confirmButton.className = 'btn btn-success';
                        deactivateWarning.style.display = 'none';
                    }
                    
                    statusModal.show();
                });
            });
            
            // Confirm status toggle
            document.getElementById('confirmStatusToggle').addEventListener('click', function() {
        if (!currentUserForStatusToggle || isProcessing) {
            console.log('Blocked: no user or already processing'); // Debug log
            return;
        }
        
        isProcessing = true; // Set flag to prevent multiple clicks
        const button = this;
        const originalText = button.innerHTML;
        
        console.log('Processing toggle for:', currentUserForStatusToggle); // Debug log
        
        // Loading state
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Processing...';
        
        fetch(`/users/${currentUserForStatusToggle.id}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Server response:', data); // Debug log
            
            if (data.success) {
                const userId = currentUserForStatusToggle.id;
                const statusBadge = document.getElementById(`status-badge-${userId}`);
                const userRow = document.getElementById(`user-row-${userId}`);
                const userAvatar = userRow.querySelector('.user-avatar');
                const statusIndicator = userRow.querySelector('.status-indicator');
                const dropdownButton = userRow.querySelector('.toggle-status-btn');
                
                // Update UI based on the RESPONSE status, not the previous status
                if (data.status === 'active') {
                    // User is now ACTIVE
                    statusBadge.innerHTML = '<i class="bi bi-check-circle me-1"></i>Active';
                    statusBadge.className = 'badge badge-success';
                    userRow.classList.remove('inactive');
                    userAvatar.classList.remove('inactive');
                    statusIndicator.classList.remove('inactive');
                    statusIndicator.classList.add('active');
                    
                    // Button should now show "Deactivate" since user is active
                    dropdownButton.innerHTML = '<i class="bi bi-pause-circle me-2"></i>Deactivate User';
                    dropdownButton.className = 'dropdown-item toggle-status-btn text-warning';
                } else {
                    // User is now INACTIVE
                    statusBadge.innerHTML = '<i class="bi bi-pause-circle me-1"></i>Inactive';
                    statusBadge.className = 'badge badge-secondary';
                    userRow.classList.add('inactive');
                    userAvatar.classList.add('inactive');
                    statusIndicator.classList.remove('active');
                    statusIndicator.classList.add('inactive');
                    
                    // Button should now show "Activate" since user is inactive
                    dropdownButton.innerHTML = '<i class="bi bi-play-circle me-2"></i>Activate User';
                    dropdownButton.className = 'dropdown-item toggle-status-btn text-success';
                }
                
                // IMPORTANT: Update the data attribute with the NEW status
                dropdownButton.dataset.currentStatus = data.status;
                
                // Show success message
                statusMessage.textContent = '✅ ' + data.message;
                statusMessage.className = 'alert alert-success m-4';
                statusMessage.classList.remove('d-none');
                
                setTimeout(() => statusMessage.classList.add('d-none'), 5000);
                statusModal.hide();
            } else {
                throw new Error(data.message || 'An error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusMessage.textContent = '❌ ' + (error.message || 'An error occurred while updating the user status.');
            statusMessage.className = 'alert alert-danger m-4';
            statusMessage.classList.remove('d-none');
            
            setTimeout(() => statusMessage.classList.add('d-none'), 5000);
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
            currentUserForStatusToggle = null;
            isProcessing = false; // Reset flag
        });
    });
            
            // Role update form submission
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
                statusMessage.classList.remove('d-none');
                
                setTimeout(() => statusMessage.classList.add('d-none'), 3000);
                roleModal.hide();
            } else {
                throw new Error(data.message || 'An error occurred');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusMessage.textContent = '❌ ' + (error.message || 'An error occurred while updating the role.');
            statusMessage.className = 'alert alert-danger m-4';
            statusMessage.classList.remove('d-none');
            
            setTimeout(() => statusMessage.classList.add('d-none'), 3000);
        })
        .finally(() => {
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        });
    });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert:not(.d-none)');
                alerts.forEach(alert => alert.classList.add('d-none'));
            }, 5000);
        });
        document.addEventListener('DOMContentLoaded', function() {
    const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
    const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
    const roleUpdateForm = document.getElementById('roleUpdateForm');
    const statusMessage = document.getElementById('statusMessage');
    
    let currentUserForStatusToggle = null;
    
    // Use event delegation for dynamically added elements
    document.addEventListener('click', function(e) {
        // Prevent default for all our custom buttons
        const editRoleBtn = e.target.closest('.edit-role-btn');
        const toggleStatusBtn = e.target.closest('.toggle-status-btn');
        
        if (editRoleBtn) {
            e.preventDefault();
            e.stopPropagation();
            
            const userId = editRoleBtn.dataset.userId;
            const userName = editRoleBtn.dataset.userName;
            
            document.getElementById('userId').value = userId;
            document.getElementById('modalUserName').textContent = userName;
            document.getElementById('modalUserAvatar').textContent = userName.substring(0, 2).toUpperCase();
            
            roleModal.show();
            return;
        }
        
        if (toggleStatusBtn && !isProcessing) {
            e.preventDefault();
            e.stopPropagation();
            
            const userId = toggleStatusBtn.dataset.userId;
            const userName = toggleStatusBtn.dataset.userName;
            const currentStatus = toggleStatusBtn.dataset.currentStatus;
            const isActive = currentStatus === 'active';
            
            console.log('Toggle clicked:', { userId, userName, currentStatus, isActive }); // Debug log
            
            currentUserForStatusToggle = {
                id: userId,
                name: userName,
                currentStatus: currentStatus,
                isActive: isActive
            };
            
            // Update modal content
            document.getElementById('statusModalUserName').textContent = userName;
            document.getElementById('statusModalUserAvatar').textContent = userName.substring(0, 2).toUpperCase();
            
            const modalTitle = document.getElementById('statusModalTitle');
            const modalMessage = document.getElementById('statusModalMessage');
            const confirmButton = document.getElementById('confirmStatusToggle');
            const deactivateWarning = document.getElementById('deactivateWarning');
            
            if (isActive) {
                modalTitle.innerHTML = '<i class="bi bi-pause-circle me-2"></i>Deactivate User';
                modalMessage.textContent = `Are you sure you want to deactivate ${userName}?`;
                confirmButton.innerHTML = '<i class="bi bi-pause-circle me-1"></i>Deactivate';
                confirmButton.className = 'btn btn-warning';
                deactivateWarning.style.display = 'block';
            } else {
                modalTitle.innerHTML = '<i class="bi bi-play-circle me-2"></i>Activate User';
                modalMessage.textContent = `Are you sure you want to activate ${userName}?`;
                confirmButton.innerHTML = '<i class="bi bi-play-circle me-1"></i>Activate';
                confirmButton.className = 'btn btn-success';
                deactivateWarning.style.display = 'none';
            }
            
            statusModal.show();
            return;
        }
    });
    
    // Confirm status toggle
    
});

    </script>
    @endpush
@endsection