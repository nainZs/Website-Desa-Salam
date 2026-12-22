<article class="service-card">
    <span class="service-symbol">
        <svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 3H5v18h14V8zM14 3v5h5M8 12h8M8 16h6"/>
        </svg>
    </span>
    <h3>{{ $item['title'] }}</h3>
    <p>{{ $item['text'] }}</p>
    <button class="text-link" data-service="{{ $item['id'] }}">
        {{ data_get($cms, 'layanan.texts.text_62') }}
        @include('desa-salam.components.icon', ['icon' => 'arrow'])
    </button>

    {{-- Isi jendela persyaratan, ditampilkan saat tombol di atas ditekan --}}
    <template id="syarat-{{ $item['id'] }}">
        <h2 id="dialog-title">{{ $item['title'] }}</h2>
        <p>{{ $item['text'] }}</p>
        <ul>
            @foreach($item['requirements'] as $requirement)
                <li>{{ $requirement }}</li>
            @endforeach
        </ul>
        <div class="info-box">Periksa persyaratan terbaru di aplikasi atau hubungi kantor desa.</div>
        <a class="button button-primary" href="{{ config('services.magelang.play_store') }}" target="_blank" rel="noopener noreferrer">Buka MSS di Google Play ↗</a>
    </template>
</article>
