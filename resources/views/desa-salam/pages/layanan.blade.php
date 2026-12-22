@extends('desa-salam.layouts.public')
@section('content')
<section class="page-hero mss-hero">
    <div class="container mss-intro">
        <div>
            <span class="eyebrow">Layanan digital · Kabupaten Magelang</span>
            <h1>Magelang<br><em>Smart Service</em></h1>
            <p>Urus kebutuhan pelayanan desa melalui aplikasi Magelang Smart Service (MSS). Pilih layanan yang Anda perlukan dan ikuti petunjuk di aplikasi.</p>
            <div class="mss-actions">
                <a class="button button-gold" href="{{ config('services.magelang.play_store') }}" target="_blank" rel="noopener noreferrer">
                    @include('desa-salam.components.icon', ['icon'=>'download']) Unduh di Google Play
                </a>
                <a class="mss-guide" href="#panduan">Cara menggunakan @include('desa-salam.components.icon', ['icon'=>'down'])</a>
            </div>
        </div>
        <div class="mss-visual">
            <img src="{{ \App\Support\SiteContent::image(data_get($cms, 'layanan.images.image_1')) }}" width="600" height="385" alt="Pelayanan di kantor Desa Salam">
            <a class="mss-qr" href="{{ config('services.magelang.play_store') }}" target="_blank" rel="noopener noreferrer">
                <img src="{{ asset('assets/desa-salam/mss-google-play.svg') }}" width="147" height="147" alt="Kode QR unduh MSS di Google Play">
                <span><strong>Pindai dengan<br>kamera ponsel</strong>Google Play · Android</span>
            </a>
        </div>
    </div>
</section>
<section class="mss-steps" id="panduan">
    <div class="container">
        <h2 class="sr-only">Cara menggunakan Magelang Smart Service</h2>
        <ol>
            @foreach([
                ['phone','Pasang aplikasi','Buka Google Play di ponsel Android dan cari Magelang Smart Service dari Diskominfo Kabupaten Magelang.'],
                ['tiles','Pilih layanan','Gunakan kolom pencarian atau pilih kategori seperti SimpelNdeso, PPID, atau Mall Pelayanan Publik.'],
                ['check','Ikuti petunjuk','Masuk jika diminta, periksa persyaratan, lalu ikuti langkah pengajuan di aplikasi.'],
            ] as [$symbol, $heading, $description])
                <li>
                    <span class="mss-symbol">@include('desa-salam.components.icon', ['icon'=>$symbol])</span>
                    <div><h3>{{ $loop->iteration }}. {{ $heading }}</h3><p>{{ $description }}</p></div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
<section class="container mss-office" id="jam-kantor">
    <div>
        <span class="section-pill">Jam pelayanan</span>
        <h2>{{ data_get($cms, 'layanan.texts.text_14') }}</h2>
        <p>{{ data_get($cms, 'layanan.texts.text_33') }}<br>{{ data_get($cms, 'layanan.texts.text_34') }}</p>
    </div>
    <dl>
        @foreach(['monday','friday'] as $day)
            <div><dt>{{ $cms['layanan']['schedule'][$day.'_days'] }}</dt><dd>{{ $cms['layanan']['schedule'][$day.'_hours'] }}</dd></div>
        @endforeach
        <div><dt>Istirahat</dt><dd>{{ data_get($cms, 'layanan.texts.text_12') }}</dd></div>
    </dl>
</section>
@if(count($services))
<section class="container mss-docs" id="administrasi">
    <div class="section-heading">
        <div><span class="section-pill">Informasi administrasi</span><h2>Persyaratan layanan</h2></div>
    </div>
    <div class="card-grid four">
        @foreach($services as $item)
            @include('desa-salam.components.service-card', ['item'=>$item])
        @endforeach
    </div>
</section>
@endif
@endsection
