{{-- Create this file: resources/views/pdf/partials/trashed-pdfs.blade.php --}}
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