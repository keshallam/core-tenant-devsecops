@if ($paginator->hasPages())
<div class="pill-pagination-track">

    @if ($paginator->onFirstPage())
        <span class="pill-nav-btn disabled"><i class="bi bi-chevron-left"></i></span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="pill-nav-btn">
            <i class="bi bi-chevron-left"></i>
        </a>
    @endif

    <div class="pill-page-numbers">
        @php
            $current = $paginator->currentPage();
            $last    = $paginator->lastPage();
            $window  = 1;
        @endphp

        @for ($page = 1; $page <= $last; $page++)
            @if ($page == 1 || $page == $last || ($page >= $current - $window && $page <= $current + $window))
                <a href="{{ $paginator->url($page) }}"
                   class="pill-page-num {{ $page == $current ? 'active' : '' }}">
                    {{ $page }}
                </a>
            @elseif ($page == $current - $window - 1 || $page == $current + $window + 1)
                <span class="pill-page-dots">...</span>
            @endif
        @endfor
    </div>

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="pill-nav-btn next">
            <span>Next</span> <i class="bi bi-chevron-right"></i>
        </a>
    @else
        <span class="pill-nav-btn next disabled"><span>Next</span> <i class="bi bi-chevron-right"></i></span>
    @endif

</div>
@endif