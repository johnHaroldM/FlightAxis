@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h1 class="h3 mb-1 text-dark fw-bold">Edit Role</h1>
                    <p class="text-muted mb-0">Modify role permissions and settings</p>
                </div>
                <div>
                    <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Roles
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-md-10 mx-auto">
            <!-- Main Form Card -->
   
                

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('roles.update', $role->id) }}" id="roleForm">
                        @csrf
                        @method('PUT')

                        <!-- Role Name Section -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold text-dark">
                                Role Name <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                value="{{ old('name', $role->name) }}" 
                                required
                                placeholder="Enter role name"
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Permissions Section -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label class="form-label fw-semibold text-dark mb-0">
                                    Permissions <span class="text-danger">*</span>
                                </label>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary" id="selectAll">
                                        <i class="fas fa-check-double me-1"></i>Select All
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="deselectAll">
                                        <i class="fas fa-times me-1"></i>Deselect All
                                    </button>
                                </div>
                            </div>
                           
                            <div class="border rounded p-3 bg-light bg-opacity-50">
                                @if($permissions->isEmpty())
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-info-circle me-2"></i>No permissions available
                                    </div>
                                @else
                                    <div class="row">
                                        @foreach($permissions as $permission)
                                         @if($permission->name !== 'dev_mode')
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check p-0">
                                                    <div class="card border-0 shadow-sm h-100 permission-card {{ $role->permissions->contains($permission->id) ? 'selected' : '' }}">
                                                        <div class="card-body p-3">
                                                            <div class="form-check">
                                                                <input 
                                                                    type="checkbox" 
                                                                    name="permissions[]" 
                                                                    value="{{ $permission->id }}" 
                                                                    class="form-check-input permission-checkbox"
                                                                    id="perm{{ $permission->id }}"
                                                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}
                                                                >
                                                                <label class="form-check-label w-100 cursor-pointer" for="perm{{ $permission->id }}">
                                                                    <div class="d-flex align-items-start">
                                                                        <div class="flex-grow-1">
                                                                          
                                                                                <h6 class="mb-1 fw-semibold text-dark">{{ $permission->name }}</h6>
                                                                                <p class="mb-0 text-muted small">{{ $permission->description }}</p>
                                                                            
                                                                        </div>
                                                                        <div class="ms-2">
                                                                            <i class="fas fa-check text-primary permission-check" style="display: {{ $role->permissions->contains($permission->id) ? 'block' : 'none' }};"></i>
                                                                        </div>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                  @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                          
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('roles.index') }}" class="btn btn-light px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Update Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.permission-card {
    transition: all 0.2s ease;
    cursor: pointer;
    border: 2px solid transparent !important;
}

.permission-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}

.permission-card.selected {
    border-color: var(--bs-primary) !important;
    background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
}

.cursor-pointer {
    cursor: pointer;
}

.form-check-input:checked + .form-check-label .permission-check {
    display: block !important;
}

.form-check-input:not(:checked) + .form-check-label .permission-check {
    display: none !important;
}

.bg-opacity-50 {
    background-color: rgba(var(--bs-light-rgb), 0.5) !important;
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,0.05) !important;
}

@media (max-width: 768px) {
    .permission-card {
        margin-bottom: 0.5rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn-group {
        align-self: stretch;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select/Deselect all functionality
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    const permissionCards = document.querySelectorAll('.permission-card');

    selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = true;
            updateCardAppearance(checkbox);
        });
    });

    deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
            updateCardAppearance(checkbox);
        });
    });

    // Handle individual checkbox changes
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateCardAppearance(this);
        });
    });

    // Handle card clicks
    permissionCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.type !== 'checkbox') {
                const checkbox = this.querySelector('.permission-checkbox');
                checkbox.checked = !checkbox.checked;
                updateCardAppearance(checkbox);
            }
        });
    });

    function updateCardAppearance(checkbox) {
        const card = checkbox.closest('.permission-card');
        const checkIcon = card.querySelector('.permission-check');
        
        if (checkbox.checked) {
            card.classList.add('selected');
            checkIcon.style.display = 'block';
        } else {
            card.classList.remove('selected');
            checkIcon.style.display = 'none';
        }
    }

    // Form validation
    const form = document.getElementById('roleForm');
    form.addEventListener('submit', function(e) {
        const checkedPermissions = document.querySelectorAll('.permission-checkbox:checked');
        
        if (checkedPermissions.length === 0) {
            e.preventDefault();
            alert('Please select at least one permission for this role.');
            return false;
        }
    });
});
</script>
@endsection