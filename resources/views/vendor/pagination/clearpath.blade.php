@if ($paginator->hasPages())
    <nav class="pagination-bar" role="navigation" aria-label="Pagination">
        <p class="pagination-summary tabular">
            Showing <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            of <strong>{{ $paginator->total() }}</strong> bookings
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn is-disabled" aria-disabled="true">&larr; Prev</span>
            @else
                <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-ellipsis" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-btn is-current tabular" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-btn tabular" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rarr;</a>
            @else
                <span class="page-btn is-disabled" aria-disabled="true">Next &rarr;</span>
            @endif
        </div>
    </nav>
@elseif ($paginator->total() > 0)
    <div class="pagination-bar">
        <p class="pagination-summary tabular">
            Showing all <strong>{{ $paginator->total() }}</strong> {{ \Illuminate\Support\Str::plural('booking', $paginator->total()) }}
        </p>
    </div>
@endif
