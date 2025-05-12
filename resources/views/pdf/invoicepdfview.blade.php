@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold text-primary">
                <i class="bi bi-file-earmark-text me-2"></i>Invoice Viewer
            </h4>
            @if(!$noData)
                <a href="{{ $pdfPath }}" download="{{ $fileName }}" class="btn btn-primary px-4">
                    <i class="bi bi-download me-2"></i> Download PDF
                </a>
            @endif
        </div>
        
        <div class="card-body p-0">
            @if($noData)
                <div class="alert alert-danger m-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    No data found for the requested invoice.
                </div>
            @else
                <!-- Tab Menu -->
                <ul class="nav nav-tabs nav-fill" id="invoiceTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="current-tab" data-bs-toggle="tab" data-bs-target="#current" 
                            type="button" role="tab" aria-controls="current" aria-selected="true">
                            <i class="bi bi-file-pdf me-2"></i>Current Invoice
                        </button>
                    </li>
                    @if($allPdfs->count() > 1)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" 
                            type="button" role="tab" aria-controls="history" aria-selected="false">
                            <i class="bi bi-clock-history me-2"></i>Version History
                            <span class="badge bg-secondary rounded-pill ms-1">{{ $allPdfs->count() - 1 }}</span>
                        </button>
                    </li>
                    @endif
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" 
                            type="button" role="tab" aria-controls="details" aria-selected="false">
                            <i class="bi bi-info-circle me-2"></i>Invoice Details
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content" id="invoiceTabContent">
                    <!-- Current Invoice Tab -->
                    <div class="tab-pane fade show active" id="current" role="tabpanel" aria-labelledby="current-tab">
                        <div class="pdf-container" style="height: 70vh;">
                            <iframe 
                                src="{{ $pdfPath }}" 
                                style="width: 100%; height: 100%; border: none; transition: all 0.4s ease; opacity: 0; transform: translateY(20px);" 
                                onload="this.style.opacity='1'; this.style.transform='translateY(0)';">
                            </iframe>
                        </div>
                    </div>

                    <!-- Version History Tab -->
                    @if($allPdfs->count() > 1)
                    <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                        <div class="p-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Filename</th>
                                            <th scope="col">Date Created</th>
                                            <th scope="col" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($allPdfs->skip(1) as $key => $pdf)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                                    {{ basename($pdf->file_path) }}
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($pdf->created_at)->format('M d, Y h:i A') }}</td>
                                                <td class="text-end">
                                                    <a href="{{ asset($pdf->file_path) }}" class="btn btn-sm btn-outline-primary me-2" target="_blank">
                                                        <i class="bi bi-eye me-1"></i> View
                                                    </a>
                                                    <a href="{{ asset($pdf->file_path) }}" download class="btn btn-sm btn-outline-secondary">
                                                        <i class="bi bi-download me-1"></i> Download
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Invoice Details Tab -->
                    <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                        <div class="p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card mb-3">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0"><i class="bi bi-file-text me-2"></i>Invoice Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Invoice Number</span>
                                                    <span class="fw-bold">{{ basename($fileName, '.pdf') }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Created Date</span>
                                                    <span>{{ \Carbon\Carbon::parse($allPdfs->first()->created_at)->format('M d, Y') }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>File Size</span>
                                                    <span>{{ file_exists(public_path($pdfPath)) ? round(filesize(public_path($pdfPath)) / 1024, 2) . ' KB' : 'Unknown' }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Versions Available</span>
                                                    <span>{{ $allPdfs->count() }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h5 class="card-title mb-0"><i class="bi bi-gear me-2"></i>Actions</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="d-grid gap-3">
                                                <a href="{{ $pdfPath }}" download="{{ $fileName }}" class="btn btn-primary">
                                                    <i class="bi bi-download me-2"></i> Download Current Invoice
                                                </a>
                                                <a href="{{ $pdfPath }}" target="_blank" class="btn btn-outline-primary">
                                                    <i class="bi bi-printer me-2"></i> Print Invoice
                                                </a>
                                                <button type="button" class="btn btn-outline-secondary" 
                                                    onclick="window.location.href='{{ url()->previous() }}'">
                                                    <i class="bi bi-arrow-left me-2"></i> Back to Invoices
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .pdf-container {
        background-color: #f8f9fa;
        border-radius: 0 0 0.375rem 0.375rem;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.075);
    }
    
    .nav-tabs .nav-link {
        border: none;
        color: #495057;
        padding: 1rem 1.5rem;
        transition: all 0.3s ease;
    }

    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom: 2px solid #0d6efd;
        background-color: transparent;
        font-weight: 500;
    }

    .nav-tabs .nav-link:hover:not(.active) {
        background-color: rgba(13, 110, 253, 0.05);
        border-bottom: 1px solid #dee2e6;
    }

    .table th {
        font-weight: 500;
    }
</style>

@endsection