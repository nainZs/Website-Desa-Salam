<a class="skip-link" href="#konten">{{ data_get($cms, 'pengaturan.texts.text_18') }}</a>

<header class="site-header {{ $headerClass }}">
    <div class="container nav-row">
        <a class="brand" href="{{ route('desa-salam.beranda') }}">
            <img
                src="{{ \App\Support\SiteContent::image(data_get($cms, 'pengaturan.identity.logo')) }}"
                width="70"
                height="70"
                alt="{{ data_get($cms, 'pengaturan.texts.text_21') }}"
            >
            <span>
                {{ data_get($cms, 'pengaturan.identity.name') }}
                <small>{{ data_get($cms, 'pengaturan.identity.tagline') }}</small>
            </span>
        </a>

        <button class="menu-toggle icon-button" aria-label="Buka navigasi" aria-controls="navigasi-utama" aria-expanded="false">
            <svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <nav class="main-nav" id="navigasi-utama" aria-label="Navigasi utama">
            @foreach([
                'beranda' => data_get($cms, 'pengaturan.texts.text_4'),
                'potensi' => data_get($cms, 'pengaturan.texts.text_19'),
                'layanan' => data_get($cms, 'pengaturan.texts.text_9'),
                'berita' => data_get($cms, 'pengaturan.texts.text_20'),
                'umkm' => data_get($cms, 'pengaturan.texts.text_6'),
                'galeri' => data_get($cms, 'pengaturan.texts.text_7'),
                'ulasan' => 'Ulasan',
            ] as $page => $label)
                <a href="{{ route('desa-salam.'.$page) }}" @if($active === $page) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>
