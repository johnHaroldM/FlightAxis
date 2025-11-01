@extends('layouts.app')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Expense Details</h5>
                    <div>
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-light me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-light">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Description</h6>
                            <p class="mb-3">{{ $expense->description }}</p>
                            
                            <h6 class="text-muted mb-2">Category</h6>
                            <span class="badge bg-secondary">{{ $expense->category }}</span>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-2">Amount</h6>
                            <p class="h4 text-success mb-3">${{ number_format($expense->amount, 2) }}</p>
                            
                            <h6 class="text-muted mb-2">Date</h6>
                            <p class="mb-3">{{ $expense->date->format('F j, Y') }}</p>
                        </div>
                    </div>

                   <!-- Images Gallery -->
@php 
$images = $expense->media->filter(function($item) {
    return strpos($item->mime_type, 'image/') === 0;
});
@endphp

@if($images->count() > 0)
<div class="mb-4">
    <h6 class="small text-muted mb-2">Images ({{ $images->count() }})</h6>
    <div class="row g-2">
        @foreach($images as $image)
        <div class="col-md-4 col-sm-6">
            <div class="card border">
                <img src="{{ $image->getFileUrl() }}" 
                     alt="{{ $image->original_name }}" 
                     class="card-img-top"
                     style="height: 200px; object-fit: cover; cursor: pointer; border: 2px solid red;"
                     onload="console.log('Image loaded:', this.src)"
                     onerror="console.log('Image error:', this.src)"
                     onclick="openImageModal('{{ $image->getFileUrl() }}', '{{ $image->original_name }}')">
                <div class="card-body p-2">
                    <p class="card-text small text-muted mb-1 text-truncate" title="{{ $image->original_name }}">
                        {{ $image->original_name }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $image->getFormattedFileSize() }}</small>
                        <div class="btn-group" role="group">
                            <a href="{{ route('expenses.media.view', $image) }}" 
                               class="btn btn-sm btn-outline-primary" target="_blank" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('expenses.media.download', $image) }}" 
                               class="btn btn-sm btn-outline-secondary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-primary">
                            <i class="bi bi-pencil me-1"></i> Edit Expense
                        </a>
                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this expense and all its attachments?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<script>
function openImageModal(imageSrc, imageName) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModalTitle').textContent = imageName;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// Close modal when clicking outside the image
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        bootstrap.Modal.getInstance(this).hide();
    }
});
</script>

<style>
.card-img-top:hover {
    transform: scale(1.02);
    transition: transform 0.2s ease-in-out;
}

.modal-body img {
    max-width: 100%;
    max-height: 70vh;
    object-fit: contain;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
@endsection