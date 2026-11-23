@if ($paginator->hasPages())

<nav class="pill-pagination-track">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())

        <span class="pill-nav-btn prev disabled">
            <i class="bi bi-chevron-left"></i>
            <span>Previous</span>
        </span>

    @else

        <a href="{{ $paginator->previousPageUrl() }}" class="pill-nav-btn prev">
            <i class="bi bi-chevron-left"></i>
            <span>Previous</span>
        </a>

    @endif


    {{-- Nomor Halaman --}}
    <div class="pill-page-numbers">

        @foreach ($elements as $element)

            {{-- Titik (...) --}}
            @if (is_string($element))

                <span class="pill-page-dots">{{ $element }}</span>

            @endif

            {{-- Link halaman --}}
            @if (is_array($element))

                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())

                        <span class="pill-page-num active">{{ $page }}</span>

                    @else

                        <a href="{{ $url }}" class="pill-page-num">{{ $page }}</a>

                    @endif

                @endforeach

            @endif

        @endforeach

    </div>


    {{-- Next --}}
    @if ($paginator->hasMorePages())

        <a href="{{ $paginator->nextPageUrl() }}" class="pill-nav-btn next">
            <span>Next</span>
            <i class="bi bi-chevron-right"></i>
        </a>

    @else

        <span class="pill-nav-btn next disabled">
            <span>Next</span>
            <i class="bi bi-chevron-right"></i>
        </span>

    @endif

</nav>

@endif