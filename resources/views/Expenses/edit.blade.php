@extends('layouts.app')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Expense</h5>
                    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('expenses.update', $expense) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('description') is-invalid @enderror" 
                                id="description" name="description" value="{{ old('description', $expense->description) }}" required
                                placeholder="What was this expense for?">
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" min="0" class="form-control @error('amount') is-invalid @enderror" 
                                        id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required
                                        placeholder="0.00">
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                    id="date" name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                id="category" name="category" list="categoryOptions" value="{{ old('category', $expense->category) }}" 
                                placeholder="Select or enter a category" required>
                            <datalist id="categoryOptions">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                                <option value="Food">
                                <option value="Transportation">
                                <option value="Utilities">
                                <option value="Entertainment">
                                <option value="Healthcare">
                                <option value="Shopping">
                                <option value="Other">
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Enter an existing category or create a new one</div>
                        </div>

                        <!-- Existing Media Section -->
                        @if($expense->media->count() > 0)
                        <div class="mb-3">
                            <label class="form-label">Current Attachments</label>
                            <div class="existing-media d-flex flex-wrap gap-2">
                                @foreach($expense->media as $media)
                                <div class="media-item border rounded p-2 position-relative" style="max-width: 200px;">
                                    <button type="button" class="btn-close position-absolute top-0 end-0 m-1" 
                                            onclick="deleteMedia({{ $media->id }})" title="Delete file"></button>
                                    
                                    @if($media->isImage())
                                        <img src="{{ $media->getFileUrl() }}" alt="{{ $media->original_name }}" 
                                             class="img-fluid rounded mb-2" style="height: 100px; object-fit: cover;">
                                    @else
                                        <div class="file-preview d-flex align-items-center justify-content-center bg-light rounded mb-2" style="height: 100px;">
                                            <div class="text-center">
                                                <i class="bi bi-file-earmark fs-2 text-muted"></i>
                                                <div class="small text-muted">{{ strtoupper(pathinfo($media->original_name, PATHINFO_EXTENSION)) }}</div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="small text-muted text-truncate" title="{{ $media->original_name }}">
                                        {{ $media->original_name }}
                                    </div>
                                    <div class="small text-muted">{{ $media->getFormattedFileSize() }}</div>
                                    
                                    <div class="mt-2">
                                        <a href="{{ route('expenses.media.view', $media) }}" class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('expenses.media.download', $media) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- New Media Upload Section -->
                        <div class="mb-3">
                            <label for="media" class="form-label">Add New Attachments</label>
                            <div class="media-upload-container">
                                <input type="file" class="form-control @error('media.*') is-invalid @enderror" 
                                    id="media" name="media[]" multiple accept="image/*,.pdf,.doc,.docx,.txt">
                                @error('media.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    You can upload additional files (images, PDFs, documents). Maximum 10MB per file.
                                    <br>Supported formats: JPEG, PNG, GIF, PDF, DOC, DOCX, TXT
                                </div>
                            </div>
                            
                            <!-- Preview container for new files -->
                            <div id="mediaPreview" class="mt-3"></div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Update Expense
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.media-upload-container {
    position: relative;
}

.media-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.media-preview-item {
    position: relative;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 8px;
    background: #f8f9fa;
    max-width: 150px;
}

.media-preview-item img {
    width: 100%;
    height: 100px;
    object-fit: cover;
    border-radius: 4px;
}

.file-info {
    font-size: 0.8rem;
    color: #666;
    margin-top: 5px;
    word-break: break-all;
}

.remove-file {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.file-preview {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e9ecef;
    height: 100px;
    border-radius: 4px;
    color: #6c757d;
    font-size: 0.8rem;
    text-align: center;
}

.existing-media .media-item {
    background: #f8f9fa;
}
</style>

<script>
// Handle new file preview
document.getElementById('media').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    const previewContainer = document.getElementById('mediaPreview');
    previewContainer.innerHTML = '';

    if (files.length > 0) {
        const previewDiv = document.createElement('div');
        previewDiv.className = 'media-preview';
        
        files.forEach((file, index) => {
            const previewItem = document.createElement('div');
            previewItem.className = 'media-preview-item';
            
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'remove-file';
            removeBtn.innerHTML = '×';
            removeBtn.onclick = () => removeFile(index);
            
            previewItem.appendChild(removeBtn);
            
            if (file.type.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.onload = () => URL.revokeObjectURL(img.src);
                previewItem.appendChild(img);
            } else {
                const fileDiv = document.createElement('div');
                fileDiv.className = 'file-preview';
                fileDiv.innerHTML = `<i class="bi bi-file-earmark"></i><br>${getFileTypeIcon(file.type)}`;
                previewItem.appendChild(fileDiv);
            }
            
            const fileInfo = document.createElement('div');
            fileInfo.className = 'file-info';
            fileInfo.textContent = `${file.name} (${formatFileSize(file.size)})`;
            previewItem.appendChild(fileInfo);
            
            previewDiv.appendChild(previewItem);
        });
        
        previewContainer.appendChild(previewDiv);
    }
});

function removeFile(index) {
    const input = document.getElementById('media');
    const files = Array.from(input.files);
    files.splice(index, 1);
    
    // Create new FileList
    const dt = new DataTransfer();
    files.forEach(file => dt.items.add(file));
    input.files = dt.files;
    
    // Trigger change event to update preview
    input.dispatchEvent(new Event('change', { bubbles: true }));
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getFileTypeIcon(mimeType) {
    if (mimeType.includes('pdf')) return 'PDF';
    if (mimeType.includes('doc')) return 'DOC';
    if (mimeType.includes('text')) return 'TXT';
    return 'FILE';
}

// Handle existing media deletion
function deleteMedia(mediaId) {
    if (confirm('Are you sure you want to delete this file?')) {
        fetch(`/expense-media/${mediaId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the media item from the DOM
                event.target.closest('.media-item').remove();
                
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show mt-3';
                alert.innerHTML = `
                    File deleted successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.card-body').prepend(alert);
                
                // Auto-hide alert after 3 seconds
                setTimeout(() => {
                    alert.remove();
                }, 3000);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the file.');
        });
    }
}
</script>
@endsection