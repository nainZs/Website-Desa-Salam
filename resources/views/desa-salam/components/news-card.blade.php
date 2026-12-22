<article
    class="news-card"
    data-search-item
    data-category="{{ $item['category'] }}"
    data-search="{{ $item['title'] }} {{ $item['category'] }} {{ $item['text'] }}"
>
    <a href="{{ route('desa-salam.artikel', ['slug' => $item['slug']]) }}" aria-label="Baca {{ $item['title'] }}">
        <img src="{{ \App\Support\SiteContent::image($item['image']) }}" width="450" height="245" alt="{{ $item['title'] }}" loading="lazy">
    </a>
    <div class="card-content">
        <div class="meta">
            <span>{{ $item['category'] }}</span>
            <time>{{ $item['date'] }}</time>
        </div>
        <h3><a href="{{ route('desa-salam.artikel', ['slug' => $item['slug']]) }}">{{ $item['title'] }}</a></h3>
        <p>{{ $item['text'] }}</p>
        <a class="text-link" href="{{ route('desa-salam.artikel', ['slug' => $item['slug']]) }}">
            {{ data_get($cms, 'berita.texts.text_25') }}
            @include('desa-salam.components.icon', ['icon' => 'arrow'])
        </a>
    </div>
</article>
