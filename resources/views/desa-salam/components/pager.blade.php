@if($reviews->hasPages())
    <nav class="review-pager" aria-label="Halaman ulasan">
        @if($reviews->onFirstPage())<span aria-disabled="true">← Sebelumnya</span>
        @else<a href="{{ $reviews->previousPageUrl() }}" rel="prev">← Sebelumnya</a>@endif
        <span>{{ $reviews->currentPage() }} / {{ $reviews->lastPage() }}</span>
        @if($reviews->hasMorePages())<a href="{{ $reviews->nextPageUrl() }}" rel="next">Berikutnya →</a>
        @else<span aria-disabled="true">Berikutnya →</span>@endif
    </nav>
@endif
