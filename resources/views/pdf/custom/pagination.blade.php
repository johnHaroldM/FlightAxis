@if ($paginator->hasPages())
    <nav aria-label="Pagination Navigation">
        <ul class="pagination justify-content-center">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">Previous</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link pagination-link" 
                       href="{{ $paginator->previousPageUrl() }}&tab={{ request()->get('tab', 'active') }}"
                       data-page="{{ $paginator->currentPage() - 1 }}"
                       data-tab="{{ request()->get('tab', 'active') }}">
                        Previous
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link pagination-link" 
                                   href="{{ $url }}&tab={{ request()->get('tab', 'active') }}"
                                   data-page="{{ $page }}"
                                   data-tab="{{ request()->get('tab', 'active') }}">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link pagination-link" 
                       href="{{ $paginator->nextPageUrl() }}&tab={{ request()->get('tab', 'active') }}"
                       data-page="{{ $paginator->currentPage() + 1 }}"
                       data-tab="{{ request()->get('tab', 'active') }}">
                        Next
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">Next</span>
                </li>
            @endif
        </ul>
    </nav>
@endif