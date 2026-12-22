@extends('desa-salam.layouts.public')

@section('content')

{{-- Bagian utama: sambutan dan foto desa --}}
<section
    class="home-hero"
    style="background-image:linear-gradient(90deg,#122a2bc7,#224f4d66),url('{{ \App\Support\SiteContent::image(data_get($cms, 'beranda.images.image_1')) }}')"
>
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="location-pill">{{ data_get($cms, 'beranda.texts.text_1') }}</span>
            <h1>
                {{ data_get($cms, 'beranda.texts.text_2') }}<br>
                {{ data_get($cms, 'beranda.texts.text_3') }} <em>{{ data_get($cms, 'beranda.texts.text_4') }}</em>
            </h1>
            <p>{{ data_get($cms, 'beranda.texts.text_5') }}</p>

            <div class="button-row">
                <a class="button button-gold" href="{{ route('desa-salam.potensi') }}">{{ data_get($cms, 'beranda.texts.text_6') }}</a>
                <a class="button button-light" href="{{ route('desa-salam.profil') }}">{{ data_get($cms, 'beranda.texts.text_7') }}</a>
            </div>
        </div>

        <figure class="hero-picture">
            <img
                src="{{ \App\Support\SiteContent::image(data_get($cms, 'beranda.images.image_2')) }}"
                width="564"
                height="376"
                alt="{{ data_get($cms, 'beranda.texts.text_8') }}"
            >
            <figcaption>{{ data_get($cms, 'beranda.texts.text_8') }}</figcaption>
        </figure>
    </div>
</section>

{{-- Akses cepat --}}
<div class="container quick-container">
    @include('desa-salam.components.quick-access')
</div>

{{-- Tentang desa dan statistik --}}
<section class="section about-section">
    <div class="container about-grid">
        <div>
            <div class="section-heading">
                <div>
                    <span class="section-pill">{{ data_get($cms, 'beranda.texts.text_17') }}</span>
                    <h2>
                        {{ data_get($cms, 'beranda.texts.text_18') }}<br>
                        {{ data_get($cms, 'beranda.texts.text_19') }}
                    </h2>
                </div>
            </div>
            <p>{{ $village['description'] }}</p>
            <p>{{ $village['story'] }}</p>
        </div>

        <div class="stats-grid">
            @foreach($stats as $stat)
                <article class="stat-card">
                    <img src="{{ \App\Support\SiteContent::image($stat['icon']) }}" alt="" loading="lazy">
                    <strong>{{ $stat['value'] }}<small>{{ $stat['unit'] }}</small></strong>
                    <span>{{ $stat['label'] }}</span>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Potensi desa --}}
<section class="section section-dark">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'beranda.texts.text_20') }}</span>
                <h2>
                    {{ data_get($cms, 'beranda.texts.text_21') }}<br>
                    {{ data_get($cms, 'beranda.texts.text_4') }}
                </h2>
            </div>
            <a class="text-link" href="{{ route('desa-salam.potensi') }}">
                {{ data_get($cms, 'beranda.texts.text_22') }}
                @include('desa-salam.components.icon', ['icon' => 'arrow'])
            </a>
        </div>

        <div class="card-grid three">
            @foreach($potentials as $item)
                @include('desa-salam.components.potential-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

{{-- Berita dan papan informasi --}}
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">Berita &amp; Papan Informasi</span>
                <h2>
                    {{ data_get($cms, 'beranda.texts.text_24') }}<br>
                    {{ data_get($cms, 'beranda.texts.text_4') }}
                </h2>
            </div>
            <a class="text-link" href="{{ route('desa-salam.berita') }}">
                {{ data_get($cms, 'beranda.texts.text_22') }}
                @include('desa-salam.components.icon', ['icon' => 'arrow'])
            </a>
        </div>

        @include('desa-salam.components.bulletin', [
            'entries' => array_slice($announcements, 0, 3),
            'compact' => true,
        ])

        @if(!$announcements && !$homeNews)
            <p class="empty-state">Belum ada berita yang diterbitkan.</p>
        @endif

        <div class="card-grid four home-news">
            @foreach($homeNews as $item)
                @include('desa-salam.components.news-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

{{-- Produk UMKM --}}
<section class="section section-dark">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'beranda.texts.text_25') }}</span>
                <h2>
                    {{ data_get($cms, 'beranda.texts.text_26') }}<br>
                    <em>{{ data_get($cms, 'beranda.texts.text_27') }}</em>
                </h2>
            </div>
            <a class="text-link" href="{{ route('desa-salam.umkm') }}">
                {{ data_get($cms, 'beranda.texts.text_22') }}
                @include('desa-salam.components.icon', ['icon' => 'arrow'])
            </a>
        </div>

        <div class="card-grid four">
            @foreach($products as $item)
                @include('desa-salam.components.product-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

{{-- Galeri foto --}}
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'beranda.texts.text_17') }}</span>
                <h2>
                    {{ data_get($cms, 'beranda.texts.text_28') }}<br>
                    <em>{{ data_get($cms, 'beranda.texts.text_4') }}</em>
                </h2>
            </div>
            <a class="text-link" href="{{ route('desa-salam.galeri') }}">
                {{ data_get($cms, 'beranda.texts.text_22') }}
                @include('desa-salam.components.icon', ['icon' => 'arrow'])
            </a>
        </div>

        <div class="gallery-grid">
            @foreach($gallery as $item)
                @include('desa-salam.components.gallery-item', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

{{-- Ulasan warga --}}
@include('desa-salam.components.home-reviews')

@endsection
