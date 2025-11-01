{{-- resources/views/partials/deleted-invoices-pagination.blade.php --}}
@once
<style>
    .deleted-invoices-pagination-wrapper {
        --pagination-primary: #0d6efd;
        --pagination-primary-dark: #0a58ca;
        --pagination-primary-light: #b6d7ff;
        --pagination-border: #e3ebf0;
        --pagination-hover-bg: #f8fafc;
        --pagination-disabled: #94a3b8;
        --delete-hover-bg: #c82333;
        --restore-hover-bg: #138496;
    }

    /* Pagination Info Styling */
    .deleted-invoices-pagination-wrapper .pagination-info {
        background-color: #f8f9fa;
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        margin-top: 1rem;
    }

    .deleted-invoices-pagination-wrapper .pagination-info .text-muted {
        color: #6c757d !important;
        font-size: 0.875rem !important;
        font-weight: 500;
    }

    /* Professional Pagination Styling */
    .deleted-invoices-pagination-wrapper .pagination-professional {
        gap: 3px;
        margin-bottom: 0;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-link {
        position: relative;
        padding: 0.5rem 0.875rem;
        font-size: 0.875rem;
        font-weight: 500;
        line-height: 1.25;
        color: #475569;
        background-color: #ffffff;
        border: 1px solid var(--pagination-border);
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-link:hover {
        color: var(--pagination-primary);
        background-color: var(--pagination-hover-bg);
        border-color: var(--pagination-primary-light);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px 0 rgba(13, 110, 253, 0.15);
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-link:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        border-color: var(--pagination-primary);
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item.active .page-link {
        color: #ffffff;
        background: linear-gradient(135deg, var(--pagination-primary) 0%, var(--pagination-primary-dark) 100%);
        border-color: var(--pagination-primary);
        font-weight: 600;
        box-shadow: 0 4px 12px 0 rgba(13, 110, 253, 0.3);
        transform: translateY(-1px);
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item.active .page-link:hover {
        background: linear-gradient(135deg, var(--pagination-primary-dark) 0%, #084298 100%);
        transform: translateY(-1px);
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item.disabled .page-link {
        color: var(--pagination-disabled);
        background-color: #f8fafc;
        border-color: #e2e8f0;
        cursor: not-allowed;
        box-shadow: none;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item.disabled .page-link:hover {
        transform: none;
        box-shadow: none;
        background-color: #f8fafc;
        border-color: #e2e8f0;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item:first-child .page-link,
    .deleted-invoices-pagination-wrapper .pagination-professional .page-item:last-child .page-link {
        font-weight: 600;
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item:first-child .page-link:hover,
    .deleted-invoices-pagination-wrapper .pagination-professional .page-item:last-child .page-link:hover {
        background: linear-gradient(135deg, var(--pagination-primary-light) 0%, #ffffff 100%);
    }

    /* Dots styling */
    .deleted-invoices-pagination-wrapper .pagination-professional .page-item .page-link[aria-disabled="true"] {
        background: transparent;
        border: none;
        color: var(--pagination-disabled);
        font-weight: 600;
        letter-spacing: 2px;
        box-shadow: none;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-item .page-link[aria-disabled="true"]:hover {
        background: transparent;
        transform: none;
        box-shadow: none;
    }

    /* Icons */
    .deleted-invoices-pagination-wrapper .pagination-professional .page-link i {
        font-size: 0.75rem;
        line-height: 1;
    }

    /* Button Styles for Actions */
    .deleted-invoices-pagination-wrapper .permanent-delete-invoice {
        cursor: pointer !important;
        pointer-events: auto !important;
    }

    .deleted-invoices-pagination-wrapper .permanent-delete-invoice:hover {
        background-color: var(--delete-hover-bg) !important;
        color: #fff !important;
    }

    .deleted-invoices-pagination-wrapper .restore-invoice:hover {
        background-color: var(--restore-hover-bg) !important;
        color: #fff !important;
    }

    .deleted-invoices-pagination-wrapper .btn-group .btn {
        margin-right: 0 !important;
    }

    /* Table Styles */
    .deleted-invoices-pagination-wrapper .table-responsive {
        border-radius: 0.375rem !important;
        border: 1px solid #dee2e6 !important;
    }

    .deleted-invoices-pagination-wrapper .table thead th {
        background-color: #f8f9fa !important;
        border-bottom: 2px solid #dee2e6 !important;
        font-weight: 600 !important;
    }

    .deleted-invoices-pagination-wrapper .badge {
        font-size: 0.75em !important;
        padding: 0.375rem 0.75rem !important;
    }

    /* Mobile responsiveness */
    @media (max-width: 576px) {
        .deleted-invoices-pagination-wrapper .pagination-professional {
            gap: 2px;
        }
        
        .deleted-invoices-pagination-wrapper .pagination-professional .page-link {
            padding: 0.375rem 0.625rem;
            font-size: 0.8rem;
            min-width: 36px;
            height: 36px;
        }

        .deleted-invoices-pagination-wrapper .pagination-info {
            padding: 0.5rem 0.75rem;
        }

        .deleted-invoices-pagination-wrapper .pagination-info .text-muted {
            font-size: 0.8rem !important;
        }
    }

    /* Animation for page numbers */
    .deleted-invoices-pagination-wrapper .pagination-professional .page-link {
        overflow: hidden;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s;
    }

    .deleted-invoices-pagination-wrapper .pagination-professional .page-link:hover::before {
        left: 100%;
    }
</style>
@endonce

<div class="deleted-invoices-pagination-wrapper">
    @if($deletedInvoices->hasPages())
    <div class="pagination-info">
        <div class="row">
            <div class="col-md-6">
                <span class="text-muted">
                    Showing {{ $deletedInvoices->firstItem() ?? 0 }} to {{ $deletedInvoices->lastItem() ?? 0 }} 
                    of {{ $deletedInvoices->total() }} entries
                </span>
            </div>
            <div class="col-md-6">
                <nav aria-label="Pagination Navigation" class="d-flex justify-content-end">
                    <ul class="pagination pagination-professional">
                        {{-- Previous Page Link --}}
                        @if ($deletedInvoices->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link" aria-disabled="true">
                                    <i class="bi bi-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $deletedInvoices->previousPageUrl() }}" rel="prev" aria-label="Previous Page">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($deletedInvoices->getUrlRange(1, $deletedInvoices->lastPage()) as $page => $url)
                            @if ($page == $deletedInvoices->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($deletedInvoices->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $deletedInvoices->nextPageUrl() }}" rel="next" aria-label="Next Page">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link" aria-disabled="true">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    @endif
</div>