<!-- resources/views/import-csv.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <h2 class="mb-4 text-primary fw-bold fs-4">Financial Data Management</h2>
            
            <!-- Notifications -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('import_errors'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong><i class="bi bi-exclamation-circle-fill me-2"></i>Import Warnings:</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <ul class="mt-2 mb-0">
                        @foreach(session('import_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- Import Section -->
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-bottom border-3 border-primary py-2">
                            <h4 class="m-0 text-dark fs-5">Import Financial Records</h4>
                        </div>
                        <div class="card-body p-3">
                            <form action="{{ route('import.csv') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="csv_file" class="form-label fw-bold fs-6">Select CSV File to Import:</label>
                                    <input type="file" name="csv_file" id="csv_file" 
                                        class="form-control @error('csv_file') is-invalid @enderror">
                                    @error('csv_file')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-upload me-2"></i>Import Data
                                    </button>
                                </div>
                                
                                <div class="mt-3 p-3 bg-light rounded">
                                    <h6 class="fw-bold mb-2 fs-6">Expected CSV Format:</h6>
                                    <p class="text-muted small mb-1">Required headers:</p>
                                    <p class="small mb-0 text-dark">
                                        Invoice no., Date Issued, Currency, Amount, Status, Client, Description, Expenses, Revenue, Remarks
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Export Section -->
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom border-3 border-success py-2">
                            <h4 class="m-0 text-dark fs-5">Export Financial Data</h4>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <!-- General Export Options -->
                                <div class="col-md-12">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-success-subtle p-2 rounded me-3">
                                                    <i class="bi bi-file-earmark-spreadsheet text-success fs-5"></i>
                                                </div>
                                                <h5 class="card-title mb-0 fs-6">All Invoices</h5>
                                            </div>
                                            <p class="card-text text-muted small">Export a comprehensive list of all invoices with client information</p>
                                            <a href="{{ route('export.invoices') }}" class="btn btn-outline-success btn-sm d-flex align-items-center justify-content-center">
                                                <i class="bi bi-download me-1"></i>Export All Invoices
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                <!-- Client-Specific Export (Full Row) -->
                                <div class="col-12">
                                    <div class="card border-0 shadow-sm">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-success-subtle p-2 rounded me-3">
                                                    <i class="bi bi-people text-success fs-5"></i>
                                                </div>
                                                <h5 class="card-title mb-0 fs-6">Client-Specific Export</h5>
                                            </div>
                                            <p class="card-text text-muted small">Generate a detailed export for a specific client</p>
                                            
                                            <form action="{{ route('export.by-client') }}" method="GET" class="mt-2">
                                                <div class="row g-2 align-items-end">
                                                    <div class="col-md-8">
                                                        <label for="client_select" class="form-label fw-bold fs-6 mb-1">Select Client:</label>
                                                        <select name="client_id" id="client_select" class="form-select">
                                                            <option value="">-- Select a Client --</option>
                                                            @foreach(App\Models\Client::orderBy('client_name')->get() as $client)
                                                                <option value="{{ $client->id }}">{{ $client->client_name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="submit" class="btn btn-outline-success w-100 d-flex align-items-center justify-content-center">
                                                            <i class="bi bi-download me-1"></i>Export Client Data
                                                        </button>
                                                    </div>
                                                </div>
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
<script>
    // Optional JavaScript for enhanced UX
    document.addEventListener('DOMContentLoaded', function() {
        // Validate file selection
        const fileInput = document.getElementById('csv_file');
        const importBtn = fileInput.closest('form').querySelector('button[type="submit"]');
        
        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const fileName = this.files[0].name;
                const fileExt = fileName.split('.').pop().toLowerCase();
                
                if (fileExt !== 'csv') {
                    alert('Please select a valid CSV file.');
                    this.value = '';
                }
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* Font size adjustments */
    body {
        font-size: 14px;
    }
    
    .card-title {
        font-size: 16px;
    }
    
    .form-label {
        font-size: 14px;
    }
    
    .btn {
        font-size: 14px;
    }
    
    .fs-6 {
        font-size: 15px !important;
    }
    
    .fs-5 {
        font-size: 17px !important;
    }
    
    .fs-4 {
        font-size: 20px !important;
    }
    
    .small {
        font-size: 12px !important;
    }
    
    /* Animation and spacing */
    .card {
        transition: all 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-3px);
    }
    
    .border-3 {
        border-width: 3px !important;
    }
    
    /* More professional compact spacing */
    .card-body {
        padding: 1rem;
    }
    
    .form-control, .form-select {
        padding: 0.375rem 0.75rem;
        font-size: 14px;
    }
    
    /* Button adjustments */
    .btn {
        padding: 0.375rem 0.75rem;
    }
</style>
@endpush

@endsection