@extends('desa-salam.layouts.public')

@section('content')

{{-- Judul halaman --}}
<section class="page-hero">
    <div class="container">
        <div>
            <span class="eyebrow">{{ data_get($cms, 'galeri.texts.text_1') }}</span>
            <h1>{{ data_get($cms, 'galeri.texts.text_2') }}</h1>
            <p>{{ data_get($cms, 'galeri.texts.text_3') }}</p>
            <a class="breadcrumb" href="{{ route('desa-salam.beranda') }}">{{ data_get($cms, 'galeri.texts.text_4') }}</a>
        </div>
    </div>
</section>

{{-- Daftar foto --}}
<section class="section" data-filter-scope>
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'galeri.texts.text_5') }}</span>
                <h2>{{ data_get($cms, 'galeri.texts.text_6') }}</h2>
            </div>
        </div>
        <p>{{ data_get($cms, 'galeri.texts.text_7') }}</p>

        {{-- Kategori --}}
        <div class="category-tabs" role="group" aria-label="Kategori galeri">
            <button data-category-tab="" aria-pressed="true">{{ data_get($cms, 'galeri.texts.text_8') }}</button>
            @foreach(collect($gallery)->pluck('category')->unique() as $category)
                <button data-category-tab="{{ $category }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
        </div>
        <p data-result-count class="result-count" role="status"></p>

        <div class="gallery-grid">
            @foreach($gallery as $item)
                @include('desa-salam.components.gallery-item', ['item' => $item])
            @endforeach
        </div>
        <p data-empty-state class="empty-state" hidden>{{ data_get($cms, 'galeri.texts.text_14') }}</p>
    </div>
</section>

@endsection
