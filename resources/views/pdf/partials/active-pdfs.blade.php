{{-- Create this file: resources/views/pdf/partials/active-pdfs.blade.php --}}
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