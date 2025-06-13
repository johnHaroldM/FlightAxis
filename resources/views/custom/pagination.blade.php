{{-- resources/views/custom/pagination.blade.php --}}
@if ($paginator->hasPages())
    <style>
        .pagination-professional {
            --pagination-primary: #0d6efd;
            --pagination-primary-dark: #0a58ca;
            --pagination-primary-light: #b6d7ff;
            --pagination-border: #e3ebf0;
            --pagination-hover-bg: #f8fafc;
            --pagination-disabled: #94a3b8;
            gap: 3px;
            margin-bottom: 0;
        }

        .pagination-professional .page-link {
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

        .pagination-professional .page-link:hover {
            color: var(--pagination-primary);
            background-color: var(--pagination-hover-bg);
            border-color: var(--pagination-primary-light);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px 0 rgba(13, 110, 253, 0.15);
        }

        .pagination-professional .page-link:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
            border-color: var(--pagination-primary);
        }

        .pagination-professional .page-item.active .page-link {
            color: #ffffff;
            background: linear-gradient(135deg, var(--pagination-primary) 0%, var(--pagination-primary-dark) 100%);
            border-color: var(--pagination-primary);
            font-weight: 600;
            box-shadow: 0 4px 12px 0 rgba(13, 110, 253, 0.3);
            transform: translateY(-1px);
        }

        .pagination-professional .page-item.active .page-link:hover {
            background: linear-gradient(135deg, var(--pagination-primary-dark) 0%, #084298 100%);
            transform: translateY(-1px);
        }

        .pagination-professional .page-item.disabled .page-link {
            color: var(--pagination-disabled);
            background-color: #f8fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
            box-shadow: none;
        }

        .pagination-professional .page-item.disabled .page-link:hover {
            transform: none;
            box-shadow: none;
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }

        .pagination-professional .page-item:first-child .page-link,
        .pagination-professional .page-item:last-child .page-link {
            font-weight: 600;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        }

        .pagination-professional .page-item:first-child .page-link:hover,
        .pagination-professional .page-item:last-child .page-link:hover {
            background: linear-gradient(135deg, var(--pagination-primary-light) 0%, #ffffff 100%);
        }

        /* Dots styling */
        .pagination-professional .page-item .page-link[aria-disabled="true"] {
            background: transparent;
            border: none;
            color: var(--pagination-disabled);
            font-weight: 600;
            letter-spacing: 2px;
            box-shadow: none;
        }

        .pagination-professional .page-item .page-link[aria-disabled="true"]:hover {
            background: transparent;
            transform: none;
            box-shadow: none;
        }

        /* Icons */
        .pagination-professional .page-link i {
            font-size: 0.75rem;
            line-height: 1;
        }

        /* Mobile responsiveness */
        @media (max-width: 576px) {
            .pagination-professional {
                gap: 2px;
            }
            
            .pagination-professional .page-link {
                padding: 0.375rem 0.625rem;
                font-size: 0.8rem;
                min-width: 36px;
                height: 36px;
            }
        }

        /* Animation for page numbers */
        .pagination-professional .page-link {
            overflow: hidden;
        }

        .pagination-professional .page-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }

        .pagination-professional .page-link:hover::before {
            left: 100%;
        }
    </style>

    <nav aria-label="Pagination Navigation" class="d-flex justify-content-center">
        <ul class="pagination pagination-professional">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link" aria-disabled="true">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous Page">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item">
                        <span class="page-link" aria-disabled="true">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next Page">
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
@endif