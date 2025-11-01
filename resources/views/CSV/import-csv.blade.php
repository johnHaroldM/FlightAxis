<!-- resources/views/import-csv.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="text-primary fw-bold mb-1">Financial Data Management</h2>
                    <p class="text-muted mb-0">Import and export your financial records</p>
                </div>
                <div class="text-end">
                    <small class="text-muted">Last updated: {{ now()->format('M d, Y') }}</small>
                </div>
            </div>
            
            <!-- Main Content Card -->
            <div class="card border-0 shadow-sm">
                <!-- Tab Navigation -->
                <div class="card-header bg-white border-bottom">
                    <ul class="nav nav-tabs card-header-tabs border-0" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="import-tab" data-bs-toggle="tab" data-bs-target="#import" type="button" role="tab">
                                <i class="bi bi-upload me-2"></i>Import Data
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="export-tab" data-bs-toggle="tab" data-bs-target="#export" type="button" role="tab">
                                <i class="bi bi-download me-2"></i>Export Data
                            </button>
                        </li>
                    </ul>
                </div>
                
                <div class="card-body p-4">
                    <div class="tab-content">
                        <!-- Import Tab -->
                        <div class="tab-pane fade show active" id="import" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8">
                                    <form id="importForm" action="{{ route('import.csv') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-4">
                                            <label for="csv_file" class="form-label fw-semibold">Select CSV File</label>
                                            <div class="upload-zone border rounded p-4 text-center bg-light">
                                                <input type="file" name="excel_file" id="csv_file" class="d-none" accept=".csv,.xlsx,.xls">
                                                <label for="csv_file" class="d-block mb-0 cursor-pointer">
                                                    <i class="bi bi-cloud-upload text-primary fs-1 mb-2"></i>
                                                    <div class="fw-semibold text-primary mb-1">Choose CSV file or drag here</div>
                                                    <small class="text-muted">Maximum file size: 10MB</small>
                                                </label>
                                            </div>
                                            <div id="file-info" class="mt-2 d-none">
                                                <div class="d-flex align-items-center text-success">
                                                    <i class="bi bi-check-circle-fill me-2"></i>
                                                    <span id="file-name-display"></span>
                                                </div>
                                            </div>
                                            @error('csv_file')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-4">
                                            <button type="submit" class="btn btn-primary px-4" id="importBtn">
                                                <i class="bi bi-upload me-2"></i>Import Data
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                
                                <div class="col-lg-4">
                                    <div class="bg-primary bg-opacity-10 rounded p-3">
                                        <h6 class="text-primary fw-semibold mb-2">
                                            <i class="bi bi-info-circle me-1"></i>CSV Format Requirements
                                        </h6>
                                        <div class="small">
                                            <p class="mb-2 text-muted">Required headers:</p>
                                            <div class="bg-white rounded p-2 border font-monospace text-dark" style="font-size: 11px; line-height: 1.3;">
                                                Invoice no., Date Issued, Currency, Amount, Status, Client, Description, Expenses, Revenue, Remarks
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Export Tab -->
                        <div class="tab-pane fade" id="export" role="tabpanel">
                            <div class="row g-3">
                                <!-- All Invoices -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="card border h-100 export-card">
                                        <div class="card-body p-3 text-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-file-earmark-spreadsheet text-primary"></i>
                                            </div>
                                            <h6 class="card-title mb-1">All Invoices</h6>
                                            <p class="card-text text-muted small mb-2">Complete invoice list</p>
                                            <button class="btn btn-outline-primary btn-sm px-3 export-btn" data-url="{{ route('export.invoices') }}">
                                                <i class="bi bi-download me-1"></i>Export
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- By Year -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="card border h-100 export-card">
                                        <div class="card-body p-3">
                                            <div class="text-center mb-2">
                                                <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-calendar3 text-primary"></i>
                                                </div>
                                                <h6 class="card-title mb-1">By Year</h6>
                                                <p class="card-text text-muted small mb-2">Filter by year</p>
                                            </div>
                                            <form action="{{ route('export.by-year') }}" method="GET" class="export-form">
                                                <select name="year" class="form-select form-select-sm mb-2" required>
                                                    <option value="">Select Year</option>
                                                    @for($year = date('Y'); $year >= 2020; $year--)
                                                        <option value="{{ $year }}">{{ $year }}</option>
                                                    @endfor
                                                </select>
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="bi bi-download me-1"></i>Export
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- By Month -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="card border h-100 export-card">
                                        <div class="card-body p-3">
                                            <div class="text-center mb-2">
                                                <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-calendar-month text-primary"></i>
                                                </div>
                                                <h6 class="card-title mb-1">By Month</h6>
                                                <p class="card-text text-muted small mb-2">Filter by month</p>
                                            </div>
                                            <form action="{{ route('export.by-month') }}" method="GET" class="export-form">
                                                <div class="row g-1 mb-2">
                                                    <div class="col-6">
                                                        <select name="year" class="form-select form-select-sm" required>
                                                            <option value="">Year</option>
                                                            @for($year = date('Y'); $year >= 2020; $year--)
                                                                <option value="{{ $year }}">{{ $year }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <select name="month" class="form-select form-select-sm" required>
                                                            <option value="">Month</option>
                                                            @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $index => $month)
                                                                <option value="{{ $index + 1 }}">{{ $month }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="bi bi-download me-1"></i>Export
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- By Client -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="card border h-100 export-card">
                                        <div class="card-body p-3">
                                            <div class="text-center mb-2">
                                                <div class="bg-primary bg-opacity-10 rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-people text-primary"></i>
                                                </div>
                                                <h6 class="card-title mb-1">By Client</h6>
                                                <p class="card-text text-muted small mb-2">Filter by client</p>
                                            </div>
                                            <form action="{{ route('export.by-client') }}" method="GET" class="export-form">
                                                <select name="client_id" class="form-select form-select-sm mb-2" required>
                                                    <option value="">Select Client</option>
                                                    @foreach(App\Models\Client::orderBy('client_name')->get() as $client)
                                                        <option value="{{ $client->id }}">{{ Str::limit($client->client_name, 20) }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="bi bi-download me-1"></i>Export
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // File handling
    const fileInput = document.getElementById('csv_file');
    const uploadZone = document.querySelector('.upload-zone');
    const fileInfo = document.getElementById('file-info');
    const fileNameDisplay = document.getElementById('file-name-display');
    
    // Drag and drop
    uploadZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
    });
    
    uploadZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
    });
    
    uploadZone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFileSelection(files[0]);
        }
    });
    
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFileSelection(this.files[0]);
        }
    });
    
  function handleFileSelection(file) {
    const fileExt = file.name.split('.').pop().toLowerCase();
    const allowedExts = ['csv', 'xlsx', 'xls'];

    if (!allowedExts.includes(fileExt)) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid File',
            text: 'Please select a CSV or Excel file (.csv, .xlsx, .xls).',
            confirmButtonColor: '#0d6efd'
        });
        fileInput.value = '';
        fileInfo.classList.add('d-none');
        return;
    }

    fileNameDisplay.textContent = file.name;
    fileInfo.classList.remove('d-none');
}

    
    // Import form
    document.getElementById('importForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const importBtn = document.getElementById('importBtn');
        
        if (!fileInput.files.length) {
            Swal.fire({
                icon: 'warning',
                title: 'No File Selected',
                text: 'Please select a CSV file.',
                confirmButtonColor: '#0d6efd'
            });
            return;
        }
        
        Swal.fire({
            title: 'Processing...',
            text: 'Importing your data',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });
        
        importBtn.disabled = true;
        importBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Importing...';
        
        this.submit();
    });
    
    // Export handling
    document.querySelectorAll('.export-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            handleExport(this.getAttribute('data-url'));
        });
    });
    
    document.querySelectorAll('.export-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value) isValid = false;
            });
            
            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Information',
                    text: 'Please fill all required fields.',
                    confirmButtonColor: '#0d6efd'
                });
                return;
            }
            
            const formData = new FormData(this);
            const params = new URLSearchParams(formData);
            handleExport(this.action + '?' + params.toString());
        });
    });
    
    function handleExport(url) {
        const link = document.createElement('a');
        link.href = url;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        Swal.fire({
            icon: 'success',
            title: 'Export Started',
            text: 'Download will begin shortly.',
            timer: 2000,
            showConfirmButton: false
        });
    }
    
    // Session notifications
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            confirmButtonColor: '#0d6efd'
        });
    @endif
    
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            confirmButtonColor: '#0d6efd'
        });
    @endif
    
    @if (session('import_errors'))
        let errorsList = '';
        @foreach(session('import_errors') as $error)
            errorsList += '<li class="text-start">{{ $error }}</li>';
        @endforeach
        
        Swal.fire({
            icon: 'warning',
            title: 'Import Warnings',
            html: '<ul class="text-start ps-3">' + errorsList + '</ul>',
            confirmButtonColor: '#0d6efd'
        });
    @endif
});
</script>
@endpush

@push('styles')
<style>
/* Clean Blue Theme */
:root {
    --bs-primary: #0d6efd;
    --bs-primary-rgb: 13, 110, 253;
}

/* Navigation Tabs */
.nav-tabs .nav-link {
    color: #6c757d;
    border: none;
    border-bottom: 2px solid transparent;
    border-radius: 0;
    padding: 0.75rem 1rem;
    font-weight: 500;
}

.nav-tabs .nav-link:hover {
    border-color: transparent transparent var(--bs-primary);
    color: var(--bs-primary);
}

.nav-tabs .nav-link.active {
    color: var(--bs-primary);
    border-color: transparent transparent var(--bs-primary);
    background: none;
}

/* Upload Zone */
.upload-zone {
    border: 2px dashed #dee2e6;
    transition: all 0.2s ease;
    cursor: pointer;
}

.upload-zone:hover {
    border-color: var(--bs-primary);
    background-color: rgba(var(--bs-primary-rgb), 0.05);
}

.cursor-pointer {
    cursor: pointer;
}

/* Export Cards */
.export-card {
    transition: all 0.2s ease;
    border-color: #e9ecef !important;
}

.export-card:hover {
    border-color: var(--bs-primary) !important;
    box-shadow: 0 2px 10px rgba(var(--bs-primary-rgb), 0.1);
    transform: translateY(-1px);
}

/* Form Controls */
.form-select:focus,
.form-control:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.2rem rgba(var(--bs-primary-rgb), 0.15);
}

/* Button Enhancements */
.btn-primary {
    --bs-btn-bg: var(--bs-primary);
    --bs-btn-border-color: var(--bs-primary);
    --bs-btn-hover-bg: #0b5ed7;
    --bs-btn-hover-border-color: #0a58ca;
}

.btn-outline-primary {
    --bs-btn-color: var(--bs-primary);
    --bs-btn-border-color: var(--bs-primary);
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: var(--bs-primary);
    --bs-btn-hover-border-color: var(--bs-primary);
}

/* Card refinements */
.card {
    border-radius: 8px;
}

.card-header {
    border-radius: 8px 8px 0 0;
}

/* Responsive */
@media (max-width: 768px) {
    .export-card:hover {
        transform: none;
    }
    
    .col-lg-3 {
        margin-bottom: 1rem;
    }
}

/* Loading states */
.btn:disabled {
    opacity: 0.65;
}
</style>
@endpush

@endsection