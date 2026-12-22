@extends('desa-salam.layouts.public')

@section('content')

{{-- Judul halaman --}}
<section class="page-hero">
    <div class="container hero-split">
        <div>
            <span class="eyebrow">{{ data_get($cms, 'potensi.texts.text_1') }}</span>
            <h1>{{ data_get($cms, 'potensi.texts.text_2') }}</h1>
            <p>{{ data_get($cms, 'potensi.texts.text_3') }}</p>
            <a class="breadcrumb" href="{{ route('desa-salam.beranda') }}">{{ data_get($cms, 'potensi.texts.text_4') }}</a>
        </div>
        <img
            src="{{ \App\Support\SiteContent::image(data_get($cms, 'potensi.images.image_1')) }}"
            width="560"
            height="360"
            alt="{{ data_get($cms, 'potensi.texts.text_7') }}"
        >
    </div>
</section>

{{-- Daftar potensi --}}
<section class="section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'potensi.texts.text_5') }}</span>
                <h2>{{ data_get($cms, 'potensi.texts.text_6') }}</h2>
            </div>
        </div>

        <div class="card-grid three">
            @foreach($potentials as $item)
                @include('desa-salam.components.potential-card', ['item' => $item])
            @endforeach
        </div>
    </div>
</section>

@endsection
