<article class="potential-card">
    <img src="{{ \App\Support\SiteContent::image($item['image']) }}" width="416" height="220" alt="{{ $item['title'] }}" loading="lazy">
    <div class="card-content">
        <h3>{{ $item['title'] }}</h3>
        <h4>{{ $item['subtitle'] }}</h4>
        <p>{{ $item['text'] }}</p>
        <button class="text-link" data-info-title="{{ $item['subtitle'] }}" data-info-text="{{ $item['text'] }}">
            {{ data_get($cms, 'potensi.texts.text_8') }}
            @include('desa-salam.components.icon', ['icon' => 'arrow'])
        </button>
    </div>
</article>
