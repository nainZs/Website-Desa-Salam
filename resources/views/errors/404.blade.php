@extends('desa-salam.layouts.public', array_merge(\App\Support\SiteContent::publicData(), [
    'active' => '',
    'title' => 'Halaman tidak ditemukan',
    'headerClass' => '',
    'bodyClass' => '',
    'hidden' => true,
]))

@section('content')

<section class="page-hero not-found">
    <div class="container narrow">
        <span class="not-found-code" aria-hidden="true">404</span>
        <h1>Halaman tidak ditemukan</h1>
        <p>Alamatnya mungkin salah ketik, atau halamannya sudah dipindahkan. Coba mulai lagi dari Beranda.</p>
        <div class="not-found-actions">
            <a class="button button-gold" href="{{ route('desa-salam.beranda') }}">Kembali ke Beranda</a>
            <a class="button button-outline" href="{{ route('desa-salam.berita') }}">Lihat berita desa</a>
        </div>
    </div>
</section>

@endsection
