@extends('desa-salam.layouts.public')

@section('content')

{{-- Judul halaman --}}
<section class="page-hero">
    <div class="container hero-split">
        <div>
            <span class="eyebrow">{{ data_get($cms, 'profil.texts.text_1') }}</span>
            <h1>{{ data_get($cms, 'profil.texts.text_2') }}</h1>
            <p>{{ data_get($cms, 'profil.texts.text_3') }}</p>
            <a class="breadcrumb" href="{{ route('desa-salam.beranda') }}">{{ data_get($cms, 'profil.texts.text_4') }}</a>
        </div>
        <img
            src="{{ \App\Support\SiteContent::image(data_get($cms, 'profil.images.image_1')) }}"
            width="560"
            height="360"
            alt="{{ data_get($cms, 'profil.texts.text_10') }}"
        >
    </div>
</section>

{{-- Tentang desa dan statistik --}}
<section class="section">
    <div class="container about-grid">
        <div>
            <div class="section-heading">
                <div>
                    <span class="section-pill">{{ data_get($cms, 'profil.texts.text_5') }}</span>
                    <h2>{{ data_get($cms, 'profil.texts.text_6') }}</h2>
                </div>
            </div>
            <p>{{ $village['description'] }}</p>
            <p>{{ $village['story'] }}</p>
        </div>

        <div class="stats-grid" id="statistik">
            @foreach($stats as $stat)
                <article class="stat-card">
                    <img src="{{ \App\Support\SiteContent::image($stat['icon']) }}" alt="">
                    <strong>{{ $stat['value'] }}<small>{{ $stat['unit'] }}</small></strong>
                    <span>{{ $stat['label'] }}</span>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Visi dan misi --}}
<section class="section section-dark">
    <div class="container two-columns">
        <article>
            <span class="eyebrow">{{ data_get($cms, 'profil.texts.text_7') }}</span>
            <h2>{{ data_get($cms, 'profil.texts.text_8') }}</h2>
            <p>{{ $village['vision'] }}</p>
        </article>
        <article>
            <h2>{{ data_get($cms, 'profil.texts.text_9') }}</h2>
            <p class="preserve-lines">{{ $village['mission'] }}</p>
        </article>
    </div>
</section>

{{-- Perangkat desa, tampil setelah diisi di Admin > Profil Desa --}}
@php($filledOfficials = array_filter($officials ?? [], fn ($person) => trim($person['name']) !== ''))
@if($filledOfficials)
    <section class="section" id="perangkat-desa">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-pill">Pemerintah Desa</span>
                    <h2>Perangkat {{ data_get($cms, 'pengaturan.identity.name') }}</h2>
                </div>
            </div>
            <ul class="officials-grid">
                @foreach($filledOfficials as $person)
                    <li class="official-card">
                        <img src="{{ \App\Support\SiteContent::image($person['image']) }}" width="400" height="500" alt="" loading="lazy">
                        <h3>{{ $person['name'] }}</h3>
                        @if(trim($person['position']) !== '')
                            <p>{{ $person['position'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

@endsection
