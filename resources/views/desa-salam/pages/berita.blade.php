@extends('desa-salam.layouts.public')
@section('content')
<section class="page-hero board-hero">
    <div class="container hero-split">
        <div>
            <span class="eyebrow">Kabar Desa Salam</span>
            <h1>Berita &amp;<br><em>Papan Informasi</em></h1>
            <p>Temukan pengumuman, jadwal kegiatan, dan kabar terbaru dari Desa Salam.</p>
            <a class="mss-guide" href="#berita">Telusuri semua berita @include('desa-salam.components.icon',['icon'=>'down'])</a>
        </div>
        <img src="{{ \App\Support\SiteContent::image(data_get($cms, 'berita.images.image_2')) }}" width="560" height="360" alt="Kegiatan masyarakat Desa Salam">
    </div>
</section>
<div class="container">
    @include('desa-salam.components.bulletin',['entries'=>array_slice($announcements,0,5),'compact'=>false])
</div>
<section class="container news-directory" id="berita" data-filter-scope>
    <h2>Semua berita</h2>
    <div class="filter-bar">
        <label class="search-field">
            @include('desa-salam.components.icon',['icon'=>'search'])
            <span class="sr-only">Cari berita atau pengumuman</span>
            <input type="search" data-search-input placeholder="Cari berita atau pengumuman…">
        </label>
        <label>
            <span class="sr-only">Kategori</span>
            <select data-category-filter>
                <option value="">Semua kategori</option>
                @foreach(collect($news)->pluck('category')->filter()->unique() as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <p class="result-count" role="status" aria-live="polite" data-result-count></p>
    <div class="card-grid three">
        @foreach($news as $item)
            @include('desa-salam.components.news-card', ['item'=>$item])
        @endforeach
    </div>
    <p class="empty-state" data-empty-state hidden>Tidak ada berita yang cocok.</p>
</section>
@endsection
