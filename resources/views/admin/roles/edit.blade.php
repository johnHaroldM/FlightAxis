@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Header Card -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-gradient rounded-3 p-2 me-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold">Edit Role</h4>
                            <p class="text-muted mb-0 small">Modify role permissions and settings</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-3">
                    <form method="POST" action="{{ route('roles.update', $role->id) }}" id="roleForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Left Column: Role Name -->
                            <div class="col-md-3 mb-3">
                                <div class="sticky-top" style="top: 20px;">
                                    <label for="name" class="form-label fw-semibold small">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-tag-fill me-1" viewBox="0 0 16 16">
                                            <path d="M2 1a1 1 0 0 0-1 1v4.586a1 1 0 0 0 .293.707l7 7a1 1 0 0 0 1.414 0l4.586-4.586a1 1 0 0 0 0-1.414l-7-7A1 1 0 0 0 6.586 1H2zm4 3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                        </svg>
                                        Role Name <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        id="name" 
                                        class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                        value="{{ old('name', $role->name) }}" 
                                        required
                                        placeholder="e.g., Admin, Editor"
                                    >
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Choose a descriptive name</small>

                                    <!-- Submit Buttons -->
                                    <div class="d-grid gap-2 mt-4">
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-check-lg me-1" viewBox="0 0 16 16">
                                                <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
                                            </svg>
                                            Update Role
                                        </button>
                                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                                            </svg>
                                            Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Permissions -->
                            <div class="col-md-9">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="mb-0 fw-bold">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-shield-lock-fill me-1" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.777 11.777 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7.159 7.159 0 0 0 1.048-.625 11.775 11.775 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.541 1.541 0 0 0-1.044-1.263 62.467 62.467 0 0 0-2.887-.87C9.843.266 8.69 0 8 0zm0 5a1.5 1.5 0 0 1 .5 2.915l.385 1.99a.5.5 0 0 1-.491.595h-.788a.5.5 0 0 1-.49-.595l.384-1.99A1.5 1.5 0 0 1 8 5z"/>
                                        </svg>
                                        Assign Permissions
                                    </h6>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-success btn-sm" id="selectAll">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-check-all me-1" viewBox="0 0 16 16">
                                                <path d="M8.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L2.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093L8.95 4.992a.252.252 0 0 1 .02-.022zm-.92 5.14.92.92a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 1 0-1.091-1.028L9.477 9.417l-.485-.486-.943 1.179z"/>
                                            </svg>
                                            Select All
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="deselectAll">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-x-lg me-1" viewBox="0 0 16 16">
                                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                                            </svg>
                                            Clear All
                                        </button>
                                    </div>
                                </div>

                                <!-- Dev Mode Toggle -->
                                <div class="alert alert-info d-flex align-items-center mb-2 py-2" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-info-circle-fill me-2 flex-shrink-0" viewBox="0 0 16 16">
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                    </svg>
                                    <div class="flex-grow-1">
                                        <small><strong>Developer Mode Permissions</strong> are hidden by default</small>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="showDevMode" style="cursor: pointer;">
                                        <label class="form-check-label small" for="showDevMode" style="cursor: pointer;">Show Dev Mode</label>
                                    </div>
                                </div>

                                <!-- Permissions List -->
                                <div id="permissionsList" class="permissions-grid">
                                    @foreach($permissions as $permission)
                                        <div class="permission-card" data-dev-mode="{{ str_contains(strtolower($permission->name), 'dev_mode') ? 'true' : 'false' }}">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="form-check-input permission-checkbox" id="perm_{{ $permission->id }}" {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                            <label class="permission-label" for="perm_{{ $permission->id }}">
                                                <div class="permission-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-key-fill" viewBox="0 0 16 16">
                                                        <path d="M3.5 11.5a3.5 3.5 0 1 1 3.163-5H14L15.5 8 14 9.5l-1-1-1 1-1-1-1 1zm-.473.196.817.817a.5.5 0 0 1-.058.069l-.043.04-.143.123a1.96 1.96 0 0 1-.346.222 3.495 3.495 0 0 1-.548.248 4.993 4.993 0 0 1-1.29.325c-.488.074-.976.09-1.416.09a5.5 5.5 0 0 1-.811-.059 4.822 4.822 0 0 1-1.08-.263 3.5 3.5 0 0 1-.676-.388A1.5 1.5 0 0 1 0 11.5a3.5 3.5 0 1 1 3.027.196z"/>
                                                    </svg>
                                                </div>
                                                <div class="permission-content">
                                                    <strong class="permission-name">{{ $permission->name }}</strong>
                                                    <small class="permission-description">{{ $permission->description }}</small>
                                                </div>
                                                <div class="permission-checkmark">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                                    </svg>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.permissions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 0.625rem;
    max-height: calc(100vh - 280px);
    overflow-y: auto;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 0.375rem;
}

.permission-card {
    position: relative;
    background: white;
    border: 1.5px solid #e9ecef;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
    overflow: hidden;
}

.permission-card:hover {
    border-color: #0d6efd;
    box-shadow: 0 2px 8px rgba(13, 110, 253, 0.15);
    transform: translateY(-1px);
}

.permission-card input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.permission-card input[type="checkbox"]:checked ~ .permission-label {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    border-color: #0d6efd;
    color: white;
}

.permission-card input[type="checkbox"]:checked ~ .permission-label .permission-icon {
    background: rgba(255, 255, 255, 0.2);
    color: white;
}

.permission-card input[type="checkbox"]:checked ~ .permission-label .permission-name,
.permission-card input[type="checkbox"]:checked ~ .permission-label .permission-description {
    color: white;
}

.permission-card input[type="checkbox"]:checked ~ .permission-label .permission-checkmark {
    opacity: 1;
    transform: scale(1);
}

.permission-label {
    display: flex;
    align-items: center;
    padding: 0.625rem;
    cursor: pointer;
    transition: all 0.3s ease;
    gap: 0.5rem;
    min-height: 60px;
}

.permission-icon {
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e7f1ff;
    color: #0d6efd;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
}

.permission-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
}

.permission-name {
    font-size: 0.8125rem;
    color: #212529;
    display: block;
    font-weight: 600;
    line-height: 1.3;
}

.permission-description {
    color: #6c757d;
    font-size: 0.7rem;
    line-height: 1.3;
    display: block;
}

.permission-checkmark {
    flex-shrink: 0;
    color: white;
    opacity: 0;
    transform: scale(0);
    transition: all 0.3s ease;
}

/* Scrollbar styling */
.permissions-grid::-webkit-scrollbar {
    width: 6px;
}

.permissions-grid::-webkit-scrollbar-track {
    background: #e9ecef;
    border-radius: 3px;
}

.permissions-grid::-webkit-scrollbar-thumb {
    background: #adb5bd;
    border-radius: 3px;
}

.permissions-grid::-webkit-scrollbar-thumb:hover {
    background: #6c757d;
}

/* Animation for cards appearing */
.permission-card {
    animation: fadeInUp 0.3s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .permissions-grid {
        grid-template-columns: 1fr;
        max-height: calc(100vh - 350px);
    }
}

/* Smaller buttons */
.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.8125rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');
    const showDevModeToggle = document.getElementById('showDevMode');
    const permissionCards = document.querySelectorAll('.permission-card');
    const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
    const form = document.getElementById('roleForm');

    // Hide dev_mode permissions by default
    function toggleDevModePermissions() {
        const showDevMode = showDevModeToggle.checked;
        
        permissionCards.forEach(card => {
            if (card.dataset.devMode === 'true') {
                if (showDevMode) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeInUp 0.3s ease-out';
                } else {
                    card.style.display = 'none';
                    
                    // Uncheck hidden dev_mode permissions
                    const checkbox = card.querySelector('.permission-checkbox');
                    if (checkbox) {
                        checkbox.checked = false;
                    }
                }
            }
        });
    }

    // Select all visible permissions
    selectAllBtn.addEventListener('click', function() {
        permissionCheckboxes.forEach(checkbox => {
            const parentCard = checkbox.closest('.permission-card');
            if (parentCard.style.display !== 'none') {
                checkbox.checked = true;
            }
        });
    });

    // Deselect all permissions
    deselectAllBtn.addEventListener('click', function() {
        permissionCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
    });

    // Toggle dev_mode visibility
    showDevModeToggle.addEventListener('change', toggleDevModePermissions);

    // Initialize: hide dev_mode permissions on load
    toggleDevModePermissions();

    // Add smooth scroll to permissions grid
    const permissionsGrid = document.getElementById('permissionsList');
    if (permissionsGrid) {
        permissionsGrid.style.scrollBehavior = 'smooth';
    }

    // Form validation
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