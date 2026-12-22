<button
    class="gallery-item"
    data-search-item
    data-category="{{ $item['category'] }}"
    data-search="{{ $item['caption'] }}"
    data-gallery-src="{{ \App\Support\SiteContent::image($item['image']) }}"
    data-gallery-caption="{{ $item['caption'] }}"
    aria-label="Perbesar {{ $item['caption'] }}"
>
    <img src="{{ \App\Support\SiteContent::image($item['image']) }}" width="360" height="260" alt="{{ $item['caption'] }}" loading="lazy">
    <span>{{ $item['caption'] }}</span>
</button>
