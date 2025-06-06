@extends('layouts.app')

@section('content')
<head>
   <style>
/* Enhanced styling for the date input */
#due_date {
    position: relative;
    background-color: #fff;
    transition: all 0.2s ease;
}

#due_date:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

#due_date::-webkit-calendar-picker-indicator {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='%23212529' d='M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM2 2a1 1 0 0 0-1 1v1h14V3a1 1 0 0 0-1-1H2zm13 3H1v9a1 1 0 0 0 1-1h12a1 1 0 0 0 1-1V5z'/%3e%3c/svg%3e");
    background-size: 1rem;
    padding: 0.375rem;
    margin-left: 0.5rem;
    cursor: pointer;
}

.form-text .fw-medium {
    color: #0d6efd;
}

/* Loading button animation */
.btn:disabled {
    opacity: 0.7;
}

.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
</head>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-primary">
                            <i class="fas fa-plus-circle me-2"></i>Create New Task
                        </h5>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back to Tasks
                        </a>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Alert container for displaying errors -->
                    <div id="alert-container"></div>

                    <form id="task-form" action="{{ route('tasks.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label fw-medium">Task Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" 
                                   class="form-control" 
                                   value="{{ old('title') }}" 
                                   placeholder="Enter task title" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-medium">Description</label>
                            <textarea name="description" id="description" 
                                     class="form-control" 
                                     rows="4" placeholder="Enter task description">{{ old('description') }}</textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select" required>
                                        <option value="">-- Select Status --</option>
                                        <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ old('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="user_id" class="form-label fw-medium">Assign To</label>
                                    <select name="user_id" id="user_id" class="form-select">
                                        <option value="">-- Select User --</option>
                                        @forelse($users ?? [] as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ \Illuminate\Support\Str::title($user->name) }} 
                                                @if($user->role)
                                                    ({{ ucfirst($user->role->name) }})
                                                @endif
                                            </option>
                                        @empty
                                            <option value="">No users available</option>
                                        @endforelse
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="due_date" class="form-label fw-medium">Due Date</label>
                            <input type="date" name="due_date" id="due_date" 
                                class="form-control"
                                value="{{ old('due_date') }}"
                                min="{{ date('Y-m-d') }}">
                            
                            @if(old('due_date'))
                                <div class="form-text mt-1">
                                    <span class="text-muted">Selected:</span> 
                                    <span class="fw-medium">{{ \Carbon\Carbon::parse(old('due_date'))->translatedFormat('l, F jS, Y') }}</span>
                                </div>
                            @endif

                            <!-- Live preview of selected date -->
                            <div id="date_preview" class="form-text mt-1" style="display: none;">
                                <span class="text-muted">Selected:</span> 
                                <span class="fw-medium" id="formatted_date_text"></span>
                            </div>

                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label fw-medium">Priority</label>
                            <select name="priority" id="priority" class="form-select">
                                <option value="">-- Select Priority --</option>
                                <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                <i class="fas fa-save me-1"></i>Create Task
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Date picker functionality
    const dateInput = document.getElementById('due_date');
    const preview = document.getElementById('date_preview');
    const formattedText = document.getElementById('formatted_date_text');
    
    const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];
    
    function getOrdinalSuffix(day) {
        const j = day % 10;
        const k = day % 100;
        if (j == 1 && k != 11) return day + "st";
        if (j == 2 && k != 12) return day + "nd";
        if (j == 3 && k != 13) return day + "rd";
        return day + "th";
    }
    
    function formatDate(dateString) {
        if (!dateString) return '';
        
        const date = new Date(dateString + 'T00:00:00');
        const dayName = dayNames[date.getDay()];
        const monthName = monthNames[date.getMonth()];
        const dayWithSuffix = getOrdinalSuffix(date.getDate());
        const year = date.getFullYear();
        
        return `${dayName}, ${monthName} ${dayWithSuffix}, ${year}`;
    }
    
    dateInput.addEventListener('change', function() {
        if (this.value) {
            formattedText.textContent = formatDate(this.value);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });
    
    if (dateInput.value) {
        formattedText.textContent = formatDate(dateInput.value);
        preview.style.display = 'block';
    }

    // AJAX Form Submission
    const form = document.getElementById('task-form');
    const submitBtn = document.getElementById('submit-btn');
    const alertContainer = document.getElementById('alert-container');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        clearValidationErrors();
        
        // Show loading state
        const originalBtnContent = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Creating Task...';
        submitBtn.disabled = true;
        
        // Prepare form data
        const formData = new FormData(form);
        
        // Make AJAX request
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => Promise.reject(data));
            }
            return response.json();
        })
        .then(data => {
            // Success
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Task created successfully!',
                confirmButtonText: 'View Tasks',
                confirmButtonColor: '#0d6efd'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("tasks.index") }}';
                } else {
                    // Reset form for creating another task
                    form.reset();
                    preview.style.display = 'none';
                }
            });
        })
        .catch(error => {
            console.error('Error:', error);
            
            if (error.errors) {
                // Validation errors
                displayValidationErrors(error.errors);
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please fix the highlighted errors and try again.',
                    confirmButtonColor: '#dc3545'
                });
            } else {
                // General error
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Something went wrong. Please try again.',
                    confirmButtonColor: '#dc3545'
                });
            }
        })
        .finally(() => {
            // Reset button state
            submitBtn.innerHTML = originalBtnContent;
            submitBtn.disabled = false;
        });
    });

    function displayValidationErrors(errors) {
        Object.keys(errors).forEach(field => {
            const input = document.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                const feedback = input.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.textContent = errors[field][0];
                }
            }
        });
    }

    function clearValidationErrors() {
        // Remove all validation error classes and messages
        document.querySelectorAll('.is-invalid').forEach(element => {
            element.classList.remove('is-invalid');
        });
        
        document.querySelectorAll('.invalid-feedback').forEach(element => {
            element.textContent = '';
        });
        
        alertContainer.innerHTML = '';
    }
});
</script>


@endsection