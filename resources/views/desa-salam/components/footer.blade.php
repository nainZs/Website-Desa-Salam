<footer class="site-footer" id="kontak">
    <div class="container footer-grid">
        {{-- Identitas desa --}}
        <div>
            <a class="brand footer-brand" href="{{ route('desa-salam.beranda') }}">
                <img src="{{ \App\Support\SiteContent::image(data_get($cms, 'pengaturan.identity.logo')) }}" width="58" height="58" alt="">
                <span>
                    {{ data_get($cms, 'pengaturan.identity.name') }}
                    <small>{{ data_get($cms, 'pengaturan.identity.tagline') }}</small>
                </span>
            </a>
            <p>{{ data_get($cms, 'pengaturan.texts.text_1') }}</p>
            @include('desa-salam.components.contact-links')
            @env('local')
                <small class="prototype-label">PRATINJAU LOKAL</small>
            @endenv
        </div>

        {{-- Halaman --}}
        <div>
            <h3>{{ data_get($cms, 'pengaturan.texts.text_3') }}</h3>
            <a href="{{ route('desa-salam.beranda') }}">{{ data_get($cms, 'pengaturan.texts.text_4') }}</a>
            <a href="{{ route('desa-salam.profil') }}">{{ data_get($cms, 'pengaturan.texts.text_5') }}</a>
            <a href="{{ route('desa-salam.umkm') }}">{{ data_get($cms, 'pengaturan.texts.text_6') }}</a>
            <a href="{{ route('desa-salam.galeri') }}">{{ data_get($cms, 'pengaturan.texts.text_7') }}</a>
            <a href="{{ route('desa-salam.ulasan') }}">Ulasan</a>
        </div>

        {{-- Layanan --}}
        <div>
            <h3>{{ data_get($cms, 'pengaturan.texts.text_9') }}</h3>
            <a href="{{ route('desa-salam.layanan') }}">{{ data_get($cms, 'pengaturan.texts.text_10') }}</a>
            <a href="{{ config('services.magelang.play_store') }}" target="_blank" rel="noopener noreferrer">Magelang Smart Service ↗</a>
            @if(!empty($cms['layanan']['services']))
                <a href="{{ route('desa-salam.layanan') }}#administrasi">Persyaratan</a>
            @endif
            <a href="{{ route('desa-salam.berita') }}#papan-informasi">Berita &amp; Papan Informasi</a>
        </div>

        {{-- Jam pelayanan --}}
        <div>
            <h3>{{ data_get($cms, 'pengaturan.texts.text_14') }}</h3>
            <p>
                {{ data_get($cms, 'layanan.schedule.monday_days') }}<br>
                <strong>{{ data_get($cms, 'layanan.schedule.monday_hours') }}</strong>
            </p>
            <p>
                {{ data_get($cms, 'layanan.schedule.friday_days') }}<br>
                <strong>{{ data_get($cms, 'layanan.schedule.friday_hours') }}</strong>
            </p>
            <small>{{ data_get($cms, 'layanan.texts.text_14') }}</small>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>{{ data_get($cms, 'pengaturan.texts.text_16') }}</span>
        <span>{{ data_get($cms, 'pengaturan.texts.text_17') }}</span>
    </div>
</footer>

{{-- Jendela detail, dipakai galeri, produk, potensi, dan persyaratan layanan --}}
<dialog class="detail-dialog" id="detail-dialog" aria-labelledby="dialog-title">
    <button class="icon-button dialog-close" aria-label="Tutup dialog">
        <svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 6 12 12M6 18 18 6"/>
        </svg>
    </button>
    <div id="dialog-body"></div>
</dialog>

<div class="toast" role="status" aria-live="polite" hidden></div>
<button class="back-top icon-button" aria-label="Kembali ke atas" hidden>↑</button>
