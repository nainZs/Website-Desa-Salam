@extends('desa-salam.layouts.public')

@section('content')

{{-- Judul artikel --}}
<section class="page-hero">
    <div class="container narrow">
        <a class="breadcrumb" href="{{ route('desa-salam.berita') }}">{{ data_get($cms, 'berita.texts.text_10') }}</a>
        <span class="eyebrow">{{ $article['category'] }} · {{ $article['date'] }}</span>
        <h1>{{ $article['title'] }}</h1>
        <p>{{ $article['text'] }}</p>
    </div>
</section>

{{-- Isi artikel --}}
<article class="section">
    <div class="container narrow article-body">
        <img
            class="rounded-image"
            src="{{ \App\Support\SiteContent::image($article['image']) }}"
            width="900"
            height="540"
            alt="{{ $article['title'] }}"
        >
        <p class="preserve-lines">{{ $article['body'] }}</p>
        <a class="button button-outline" href="{{ route('desa-salam.berita') }}#papan-informasi">Kembali ke papan informasi</a>
    </div>
</article>

@endsection
