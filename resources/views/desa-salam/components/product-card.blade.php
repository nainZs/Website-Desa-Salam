<article class="product-card" data-search-item data-category="{{ $item['category'] }}" data-search="{{ $item['title'] }}">
    <img src="{{ \App\Support\SiteContent::image($item['image']) }}" width="360" height="210" alt="{{ $item['title'] }}" loading="lazy">
    <div class="card-content">
        <span class="product-category">{{ $item['category'] }}</span>
        <h3>{{ $item['title'] }}</h3>
        <p>{{ $item['text'] }}</p>
        <div class="product-owner">Pemilik: {{ $item['owner'] }}</div>
        <button class="text-link" data-info-title="{{ $item['title'] }}" data-info-text="{{ $item['text'] }}">
            {{ data_get($cms, 'umkm.texts.text_13') }}
            @include('desa-salam.components.icon', ['icon' => 'arrow'])
        </button>
    </div>
</article>
