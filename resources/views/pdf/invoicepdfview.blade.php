@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0 fw-bold text-primary">
                <i class="bi bi-file-earmark-text me-2"></i>Invoice Viewer
            </h4>
            @if(!$noData)
                <div class="btn-group">
                    <a href="{{ $pdfPath }}" download="{{ $fileName }}" class="btn btn-primary px-4">
                        <i class="bi bi-download me-2"></i> Download PDF
                    </a>
                    <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="visually-hidden">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="showTrashTab()">
                            <i class="bi bi-trash me-2"></i>Manage Deleted Files
                        </a></li>
                    </ul>
                </div>
            @endif
        </div>
        
        <div class="card-body p-0">
            @if($noData)
                <div class="alert alert-danger m-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    No data found for the requested invoice.
                    @if(isset($error))
                        <br><small>{{ $error }}</small>
                    @endif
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
                            <i class="bi bi-clock-history me-2"></i>All Versions
                            <span class="badge bg-secondary rounded-pill ms-1">{{ $activePdfs ?? $allPdfs->count() }}</span>
                        </button>
                    </li>
                    @endif
                    @if(isset($trashedPdfs) && $trashedPdfs > 0)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="trash-tab" data-bs-toggle="tab" data-bs-target="#trash" 
                            type="button" role="tab" aria-controls="trash" aria-selected="false">
                            <i class="bi bi-trash me-2"></i>Deleted Files
                            <span class="badge bg-danger rounded-pill ms-1">{{ $trashedPdfs }}</span>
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
                        <div class="p-3 bg-light">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Currently showing: <strong>{{ $fileName }}</strong>
                            </small>
                        </div>
                    </div>

                    <!-- All Versions Tab -->
                   @if($allPdfs->count() > 1)
    <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Active Invoice Versions
                </h5>
                <div class="text-muted">
                    <small>{{ $activePdfs ?? 0 }} active files</small>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Filename</th>
                            <th scope="col">Date Created</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activePaginatedPdfs as $key => $pdf)
                            @php
                                $pdfFileName = basename($pdf->file_path);
                                $isCurrentPdf = ($pdfFileName === $fileName);
                                // Calculate the correct index for pagination
                                $displayIndex = ($activePaginatedPdfs->currentPage() - 1) * $activePaginatedPdfs->perPage() + $key + 1;
                            @endphp
                            <tr class="{{ $isCurrentPdf ? 'table-primary' : '' }}">
                                <td>{{ $displayIndex }}</td>
                                <td>
                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                    {{ $pdfFileName }}
                                    @if($isCurrentPdf)
                                        <span class="badge bg-primary ms-2">Current</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pdf->created_at)->format('M d, Y h:i A') }}</td>
                                <td>
                                    @if(\Storage::disk('public')->exists(str_replace('storage/', '', $pdf->file_path)))
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-warning">Missing</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if(\Storage::disk('public')->exists(str_replace('storage/', '', $pdf->file_path)))
                                        <a href="{{ asset($pdf->file_path) }}" class="btn btn-sm btn-outline-primary me-2" target="_blank">
                                            <i class="bi bi-eye me-1"></i> View
                                        </a>
                                        <a href="{{ asset($pdf->file_path) }}" download class="btn btn-sm btn-outline-secondary me-2">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    @else
                                        <span class="text-muted small me-2">File not found</span>
                                    @endif
                                    @if(!$isCurrentPdf)
                                        <button class="btn btn-sm btn-outline-danger" onclick="deletePDF({{ $pdf->id }})">
                                            <i class="bi bi-trash me-1"></i> Delete
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                        No active invoice versions found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($activePaginatedPdfs->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $activePaginatedPdfs->appends(request()->query())->links('custom.pagination') }}
                </div>
            @endif
            
            <div class="mt-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Showing {{ $activePaginatedPdfs->count() }} of {{ $activePdfs ?? 0 }} active files. 
                    Files are ordered by creation date (newest first).
                </small>
            </div>
        </div>
    </div>
@endif

                    <!-- Trash Tab -->
                  @if(isset($trashedPdfs) && $trashedPdfs > 0)
    <div class="tab-pane fade" id="trash" role="tabpanel" aria-labelledby="trash-tab">
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 text-danger">
                    <i class="bi bi-trash me-2"></i>Deleted Files
                </h5>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-success" onclick="bulkRestore()" id="bulkRestoreBtn" disabled>
                        <i class="bi bi-arrow-clockwise me-1"></i> Restore Selected
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="bulkForceDelete()" id="bulkForceDeleteBtn" disabled>
                        <i class="bi bi-trash-fill me-1"></i> Delete Selected Forever
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="emptyTrash()">
                        <i class="bi bi-trash3-fill me-1"></i> Empty Trash
                    </button>
                </div>
            </div>
            
            <div class="alert alert-warning" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                These files have been deleted but can be restored. Use "Delete Forever" to permanently remove them.
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">
                                <input type="checkbox" class="form-check-input" id="selectAllTrash" onchange="toggleAllTrash(this)">
                            </th>
                            <th scope="col">#</th>
                            <th scope="col">Filename</th>
                            <th scope="col">Date Created</th>
                            <th scope="col">Date Deleted</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trashedPaginatedPdfs as $key => $pdf)
                            @php
                                $pdfFileName = basename($pdf->file_path);
                                // Calculate the correct index for pagination
                                $displayIndex = ($trashedPaginatedPdfs->currentPage() - 1) * $trashedPaginatedPdfs->perPage() + $key + 1;
                            @endphp
                            <tr class="table-danger">
                                <td>
                                    <input type="checkbox" class="form-check-input trash-checkbox" 
                                           value="{{ $pdf->id }}" onchange="updateTrashBulkButtons()">
                                </td>
                                <td>{{ $displayIndex }}</td>
                                <td>
                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                    <del>{{ $pdfFileName }}</del>
                                    <span class="badge bg-danger ms-2">Deleted</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pdf->created_at)->format('M d, Y h:i A') }}</td>
                                <td>{{ \Carbon\Carbon::parse($pdf->deleted_at)->format('M d, Y h:i A') }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-success me-2" onclick="restorePDF({{ $pdf->id }})" title="Restore file">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Restore
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="forceDeletePDF({{ $pdf->id }})" title="Delete permanently">
                                        <i class="bi bi-trash-fill me-1"></i> Delete Forever
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-trash display-6 d-block mb-2"></i>
                                        No deleted files found.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination for trash -->
            @if($trashedPaginatedPdfs->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $trashedPaginatedPdfs->appends(request()->query())->links('custom.pagination') }}
                </div>
            @endif

            <div class="mt-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Showing {{ $trashedPaginatedPdfs->count() }} of {{ $trashedPdfs ?? 0 }} deleted files.
                    Select files using checkboxes to perform bulk operations. 
                    Files in trash can be restored or permanently deleted.
                </small>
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
                                            <h5 class="card-title mb-0"><i class="bi bi-file-text me-2"></i>Current Invoice Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Current Filename</span>
                                                    <span class="fw-bold">{{ $fileName }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Invoice Number</span>
                                                    <span class="fw-bold">{{ pathinfo($fileName, PATHINFO_FILENAME) }}</span>
                                                </li>
                                                @php
                                                    $currentPdf = $allPdfs->first(function($pdf) use ($fileName) {
                                                        return basename($pdf->file_path) === $fileName;
                                                    });
                                                @endphp
                                                @if($currentPdf)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Created Date</span>
                                                    <span>{{ \Carbon\Carbon::parse($currentPdf->created_at)->format('M d, Y h:i A') }}</span>
                                                </li>
                                                @endif
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>File Size</span>
                                                    @php
                                                        $filePath = str_replace(asset('storage/'), '', $pdfPath);
                                                        $fullPath = storage_path('app/public/' . $filePath);
                                                    @endphp
                                                    <span>{{ file_exists($fullPath) ? round(filesize($fullPath) / 1024, 2) . ' KB' : 'Unknown' }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Total Versions</span>
                                                    <span>{{ $totalPdfs ?? $allPdfs->count() }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Active Versions</span>
                                                    <span class="text-success">{{ $activePdfs ?? $allPdfs->whereNull('deleted_at')->count() }}</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span>Deleted Versions</span>
                                                    <span class="text-danger">{{ $trashedPdfs ?? $allPdfs->whereNotNull('deleted_at')->count() }}</span>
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
                                                @if(isset($trashedPdfs) && $trashedPdfs > 0)
                                                <button type="button" class="btn btn-outline-warning" onclick="showTrashTab()">
                                                    <i class="bi bi-trash me-2"></i> Manage Deleted Files ({{ $trashedPdfs }})
                                                </button>
                                                @endif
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

    .table-primary {
        --bs-table-bg: rgba(13, 110, 253, 0.1);
    }

    .table-danger {
        --bs-table-bg: rgba(220, 53, 69, 0.1);
    }

    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        color: #0d6efd;
        border: 1px solid #dee2e6;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function showTrashTab() {
    // Switch to trash tab
    const trashTab = document.getElementById('trash-tab');
    if (trashTab) {
        trashTab.click();
    }
}

function deletePDF(receiptFileId) {
    Swal.fire({
        title: 'Delete PDF?',
        text: 'Are you sure you want to delete this PDF? It can be restored later.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/pdf/${receiptFileId}/delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to delete PDF',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while deleting the PDF',
                    icon: 'error'
                });
            });
        }
    });
}

function restorePDF(receiptFileId) {
    Swal.fire({
        title: 'Restore PDF?',
        text: 'Are you sure you want to restore this PDF?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, restore it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/pdf/${receiptFileId}/restore`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to restore PDF',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while restoring the PDF',
                    icon: 'error'
                });
            });
        }
    });
}

function forceDeletePDF(receiptFileId) {
    Swal.fire({
        title: 'Permanently Delete PDF?',
        text: 'Are you sure you want to permanently delete this PDF? This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete forever!',
        cancelButtonText: 'Cancel',
        dangerMode: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/pdf/${receiptFileId}/force-delete`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to permanently delete PDF',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while permanently deleting the PDF',
                    icon: 'error'
                });
            });
        }
    });
}

function showAlert(type, message) {
    const icon = type === 'success' ? 'success' : 'error';
    const title = type === 'success' ? 'Success!' : 'Error!';
    
    Swal.fire({
        title: title,
        text: message,
        icon: icon,
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

// Bulk operations for trash
function toggleAllTrash(checkbox) {
    const trashCheckboxes = document.querySelectorAll('.trash-checkbox');
    trashCheckboxes.forEach(cb => cb.checked = checkbox.checked);
    updateTrashBulkButtons();
}

function updateTrashBulkButtons() {
    const selectedCheckboxes = document.querySelectorAll('.trash-checkbox:checked');
    const bulkRestoreBtn = document.getElementById('bulkRestoreBtn');
    const bulkForceDeleteBtn = document.getElementById('bulkForceDeleteBtn');
    
    if (selectedCheckboxes.length > 0) {
        bulkRestoreBtn.disabled = false;
        bulkForceDeleteBtn.disabled = false;
        bulkRestoreBtn.textContent = `Restore Selected (${selectedCheckboxes.length})`;
        bulkForceDeleteBtn.textContent = `Delete Selected Forever (${selectedCheckboxes.length})`;
    } else {
        bulkRestoreBtn.disabled = true;
        bulkForceDeleteBtn.disabled = true;
        bulkRestoreBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Restore Selected';
        bulkForceDeleteBtn.innerHTML = '<i class="bi bi-trash-fill me-1"></i> Delete Selected Forever';
    }
}

function bulkRestore() {
    const selectedIds = Array.from(document.querySelectorAll('.trash-checkbox:checked')).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select files to restore.',
            icon: 'info'
        });
        return;
    }
    
    Swal.fire({
        title: `Restore ${selectedIds.length} files?`,
        text: `Are you sure you want to restore ${selectedIds.length} selected files?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, restore them!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/pdf/bulk-restore', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ ids: selectedIds })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to restore selected files',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while restoring files',
                    icon: 'error'
                });
            });
        }
    });
}

function bulkForceDelete() {
    const selectedIds = Array.from(document.querySelectorAll('.trash-checkbox:checked')).map(cb => cb.value);
    
    if (selectedIds.length === 0) {
        Swal.fire({
            title: 'No Selection',
            text: 'Please select files to delete.',
            icon: 'info'
        });
        return;
    }
    
    Swal.fire({
        title: `Permanently Delete ${selectedIds.length} files?`,
        text: `Are you sure you want to PERMANENTLY delete ${selectedIds.length} selected files? This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete forever!',
        cancelButtonText: 'Cancel',
        dangerMode: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/pdf/bulk-force-delete', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ ids: selectedIds })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Deleted!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to delete selected files',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while deleting files',
                    icon: 'error'
                });
            });
        }
    });
}

function emptyTrash() {
    Swal.fire({
        title: 'Empty Trash?',
        text: 'Are you sure you want to empty the trash? This will PERMANENTLY delete ALL trashed files and cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, empty trash!',
        cancelButtonText: 'Cancel',
        dangerMode: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('/pdf/empty-trash', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Trash Emptied!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.error || 'Failed to empty trash',
                        icon: 'error'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred while emptying trash',
                    icon: 'error'
                });
            });
        }
    });
}


// Add this JavaScript to your invoice viewer page
$(document).ready(function() {
    // Handle pagination for active PDFs
    $(document).on('click', '#history .pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        loadActivePdfs(url);
    });

    // Handle pagination for trashed PDFs
    $(document).on('click', '#trash .pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        loadTrashedPdfs(url);
    });

    // Function to load active PDFs via AJAX
    function loadActivePdfs(url) {
        $.ajax({
            url: url,
            type: 'GET',
            data: {
                'ajax': 'active_pdfs'
            },
            beforeSend: function() {
                $('#history').html('<div class="text-center p-4"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>');
            },
            success: function(response) {
                $('#history').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error loading active PDFs:', error);
                $('#history').html('<div class="alert alert-danger m-4">Error loading data. Please try again.</div>');
            }
        });
    }

    // Function to load trashed PDFs via AJAX
    function loadTrashedPdfs(url) {
        $.ajax({
            url: url,
            type: 'GET',
            data: {
                'ajax': 'trashed_pdfs'
            },
            beforeSend: function() {
                $('#trash').html('<div class="text-center p-4"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>');
            },
            success: function(response) {
                $('#trash').html(response);
            },
            error: function(xhr, status, error) {
                console.error('Error loading trashed PDFs:', error);
                $('#trash').html('<div class="alert alert-danger m-4">Error loading data. Please try again.</div>');
            }
        });
    }
});

// Additional functions for bulk operations (if not already present)
function updateTrashBulkButtons() {
    const checkedBoxes = document.querySelectorAll('.trash-checkbox:checked');
    const bulkRestoreBtn = document.getElementById('bulkRestoreBtn');
    const bulkForceDeleteBtn = document.getElementById('bulkForceDeleteBtn');
    
    if (checkedBoxes.length > 0) {
        bulkRestoreBtn.disabled = false;
        bulkForceDeleteBtn.disabled = false;
    } else {
        bulkRestoreBtn.disabled = true;
        bulkForceDeleteBtn.disabled = true;
    }
}

function toggleAllTrash(checkbox) {
    const trashCheckboxes = document.querySelectorAll('.trash-checkbox');
    trashCheckboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateTrashBulkButtons();
}

function showTrashTab() {
    const trashTab = document.getElementById('trash-tab');
    const trashTabPane = document.getElementById('trash');
    
    // Remove active class from all tabs
    document.querySelectorAll('.nav-link').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Remove active class from all tab panes
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('show', 'active');
    });
    
    // Activate trash tab
    trashTab.classList.add('active');
    trashTabPane.classList.add('show', 'active');
}
</script>

@endsection