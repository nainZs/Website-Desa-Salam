@extends('desa-salam.layouts.public')

@section('content')

{{-- Judul halaman --}}
<section class="page-hero">
    <div class="container">
        <div>
            <span class="eyebrow">{{ data_get($cms, 'umkm.texts.text_1') }}</span>
            <h1>{{ data_get($cms, 'umkm.texts.text_2') }}</h1>
            <p>{{ data_get($cms, 'umkm.texts.text_3') }}</p>
            <a class="breadcrumb" href="{{ route('desa-salam.beranda') }}">{{ data_get($cms, 'umkm.texts.text_4') }}</a>
        </div>
    </div>
</section>

{{-- Daftar produk --}}
<section class="section" data-filter-scope>
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">{{ data_get($cms, 'umkm.texts.text_5') }}</span>
                <h2>{{ data_get($cms, 'umkm.texts.text_6') }}</h2>
            </div>
        </div>
        <p>{{ data_get($cms, 'umkm.texts.text_7') }}</p>

        {{-- Pencarian dan kategori --}}
        <div class="filter-bar">
            <label class="search-field">
                @include('desa-salam.components.icon', ['icon' => 'search'])
                <span class="sr-only">{{ data_get($cms, 'umkm.texts.text_8') }}</span>
                <input type="search" data-search-input placeholder="{{ data_get($cms, 'umkm.texts.text_8') }}">
            </label>
            <label>
                <span class="sr-only">{{ data_get($cms, 'umkm.texts.text_9') }}</span>
                <select data-category-filter>
                    <option value="">{{ data_get($cms, 'umkm.texts.text_10') }}</option>
                    @foreach(collect($coconuts)->pluck('category')->unique() as $category)
                        <option>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <p class="result-count" role="status" aria-live="polite" data-result-count></p>

        <div class="card-grid four light-products">
            @foreach($coconuts as $item)
                @include('desa-salam.components.product-card', ['item' => $item])
            @endforeach
        </div>
        <p class="empty-state" data-empty-state hidden>{{ data_get($cms, 'umkm.texts.text_12') }}</p>

        <div class="umkm-band" aria-hidden="true"></div>
    </div>
</section>

@endsection
