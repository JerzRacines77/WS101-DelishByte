@if ($paginator->hasPages())
    <nav class="pagination-wrap" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pagination-link pagination-disabled" aria-disabled="true">previous</span>
        @else
            <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">previous</a>
        @endif

        <span class="pagination-status">page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">next</a>
        @else
            <span class="pagination-link pagination-disabled" aria-disabled="true">next</span>
        @endif
    </nav>
@endif
