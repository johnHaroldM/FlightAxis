@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">
                <i class="fas fa-users-cog me-2 text-primary"></i>
                Roles Management
            </h1>
            <p class="text-muted mb-0">Manage user roles and permissions across your application</p>
        </div>
        <div>
            <a href="{{ route('roles.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="fas fa-plus me-2"></i>
                Create New Role
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    

    <!-- Main Content Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 text-gray-800">
                    <i class="fas fa-list me-2"></i>
                    All Roles
                </h5>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Search roles..." style="width: 200px;">
                    <button class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @forelse ($roles as $role)
                <div class="role-item border-bottom">
                    <div class="p-4 hover-bg-light transition-all">
                        <div class="row align-items-center">
                            <!-- Role Info -->
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <div class="role-avatar me-3">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 48px; height: 48px;">
                                            <i class="fas fa-user-tag text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-gray-800">{{ $role->name }}</h6>
                                        <small class="text-muted">
                                            <i class="fas fa-key me-1"></i>
                                            {{ $role->permissions->count() }} permissions
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Permissions -->
                            <div class="col-md-5">
                                <div class="permissions-container">
                                    @if($role->permissions->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($role->permissions->take(3) as $permission)
                                                <span class="badge bg-light text-dark border">
                                                    <i class="fas fa-shield-alt me-1"></i>
                                                    {{ $permission->name }}
                                                </span>
                                            @endforeach
                                            @if($role->permissions->count() > 3)
                                                <span class="badge bg-secondary">
                                                    +{{ $role->permissions->count() - 3 }} more
                                                </span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-info" 
                                                    data-bs-toggle="collapse" 
                                                    data-bs-target="#permissions-{{ $role->id }}">
                                                <i class="fas fa-eye me-1"></i>
                                                View All Permissions
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            No permissions assigned
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-3 text-end">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('roles.edit', $role->id) }}" 
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit me-1"></i>
                                        Edit
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm" 
                                            onclick="confirmDelete({{ $role->id }}, '{{ $role->name }}')">
                                        <i class="fas fa-trash me-1"></i>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Collapsible Permissions Detail -->
                        <div class="collapse mt-3" id="permissions-{{ $role->id }}">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="card-title mb-3">
                                        <i class="fas fa-key me-2"></i>
                                        All Permissions for {{ $role->name }}
                                    </h6>
                                    <div class="row">
                                        @foreach ($role->permissions as $permission)
                                            <div class="col-md-6 mb-2">
                                                <div class="permission-item p-2 bg-white rounded border">
                                                    <div class="d-flex align-items-start">
                                                        <i class="fas fa-shield-alt text-primary me-2 mt-1"></i>
                                                        <div>
                                                            <strong class="d-block">{{ $permission->name }}</strong>
                                                            <small class="text-muted">{{ $permission->description }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-users-slash fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-2">No roles found</h5>
                    <p class="text-muted mb-4">Create your first role to get started with managing permissions.</p>
                    <a href="{{ route('roles.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Create Your First Role
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Are you sure you want to delete the role "<span id="roleName" class="fw-bold"></span>"?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    This action cannot be undone. Users with this role will lose their associated permissions.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>
                        Delete Role
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .hover-bg-light:hover {
        background-color: #f8f9fa !important;
    }
    
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .role-item:last-child {
        border-bottom: none !important;
    }
    
    .permission-item {
        transition: transform 0.2s ease;
    }
    
    .permission-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .text-gray-800 {
        color: #2d3748 !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
    }
    
    .card {
        border-radius: 0.75rem;
    }
    
    .btn {
        border-radius: 0.5rem;
    }
    
    .role-avatar {
        position: relative;
    }
    
    .role-avatar::after {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        border-radius: 50%;
        z-index: -1;
        opacity: 0.3;
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmDelete(roleId, roleName) {
        document.getElementById('roleName').textContent = roleName;
        document.getElementById('deleteForm').action = `/roles/${roleId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
    
    // Add some interactive effects
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on load
        const roleItems = document.querySelectorAll('.role-item');
        roleItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(() => {
                item.style.transition = 'all 0.5s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush