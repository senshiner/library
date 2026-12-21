@if($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman hasil">
        @if($paginator->onFirstPage())
            <span class="pagination-step is-disabled" aria-disabled="true"><span class="pagination-label">Sebelumnya</span><span class="pagination-arrow" aria-hidden="true">‹</span></span>
        @else
            <a class="pagination-step" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><span class="pagination-label">Sebelumnya</span><span class="pagination-arrow" aria-hidden="true">‹</span></a>
        @endif

        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if($page === $paginator->currentPage())
                <span aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <a class="pagination-step" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><span class="pagination-label">Berikutnya</span><span class="pagination-arrow" aria-hidden="true">›</span></a>
        @else
            <span class="pagination-step is-disabled" aria-disabled="true"><span class="pagination-label">Berikutnya</span><span class="pagination-arrow" aria-hidden="true">›</span></span>
        @endif
    </nav>
@endif
