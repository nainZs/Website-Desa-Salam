@extends('desa-salam.layouts.public')
@section('content')
<section class="review-top">
    <div class="container review-columns">
        <div class="review-lead">
            <span class="eyebrow">Ulasan pengguna</span>
            <h1>Suara <em>warga</em></h1>
            <p>Bagikan pengalaman Anda saat mencari informasi di website Desa Salam. Masukan Anda membantu kami memperbaiki website ini.</p>
            <div class="rating-visual">
                <div class="rating-overview">
                    <strong>{{ $summary['total'] ? number_format($summary['average'],1,',','.') : '—' }}<small> / 5</small></strong>
                    <span>{{ $summary['total'] ? $summary['total'].' ulasan' : 'Belum ada ulasan' }}</span>
                </div>
                <div class="rating-distribution" aria-label="Sebaran nilai">
                    @foreach(range(5,1) as $score)
                        @php($votes = $summary['counts'][$score] ?? 0)
                        <div>
                            <span>{{ $score }} <span aria-hidden="true">★</span><span class="sr-only">bintang</span></span>
                            <span class="rating-track"><span style="width:{{ $summary['total'] ? 100*$votes/$summary['total'] : 0 }}%"></span></span>
                            <span>{{ $votes }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <a href="#daftar-ulasan" class="mss-guide">Lihat ulasan @include('desa-salam.components.icon',['icon'=>'down'])</a>
        </div>
        <form class="review-form" id="tulis-ulasan" method="post" action="{{ route('desa-salam.reviews.store') }}">
            @csrf
            <h2>Tulis ulasan</h2>
            @if(session('review_sent'))
                <div class="review-sent" role="status">{{ session('review_sent') }}</div>
            @endif
            @if($errors->any())
                <div class="review-invalid" role="alert">{{ $errors->first() }}</div>
            @endif
            <fieldset>
                <legend>Penilaian Anda</legend>
                <div class="rating-picker">
                    @foreach(['Sangat kurang','Kurang','Cukup','Baik','Sangat baik'] as $label)
                        <label title="{{ $label }}">
                            <input type="radio" name="rating" value="{{ $loop->iteration }}" required
                                aria-label="{{ $loop->iteration }} bintang, {{ $label }}" @checked(is_scalar(old('rating')) && (string)old('rating')===(string)$loop->iteration)>
                            @include('desa-salam.components.icon', ['icon'=>'star'])
                        </label>
                    @endforeach
                    <span data-rating-label aria-live="polite">Pilih bintang</span>
                </div>
            </fieldset>
            <label for="review-name">Nama tampilan <span>(opsional)</span></label>
            <input id="review-name" name="name" type="text" maxlength="60" value="{{ is_string(old('name')) ? old('name') : '' }}" autocomplete="off" placeholder="Kosongkan untuk tampil anonim">
            <label for="review-comment">Ulasan <span class="review-length" data-length>0 / 600</span></label>
            <textarea id="review-comment" name="comment" required minlength="5" maxlength="600" rows="4" aria-describedby="review-help" placeholder="Apa yang membantu Anda? Apa yang perlu kami perbaiki?">{{ is_string(old('comment')) ? old('comment') : '' }}</textarea>
            <div hidden aria-hidden="true"><input tabindex="-1" name="website" autocomplete="off" aria-label="Biarkan kosong"></div>
            <p id="review-help">Nama dan ulasan akan terlihat setelah disetujui admin. Hindari menulis NIK, nomor telepon, atau alamat pribadi.</p>
            <button class="button button-gold" type="submit">Kirim ulasan @include('desa-salam.components.icon',['icon'=>'arrow'])</button>
        </form>
    </div>
</section>
<section class="container review-list" id="daftar-ulasan">
    <div class="section-heading"><h2>Ulasan terbaru</h2></div>
    @if($reviews->count())
        <div class="card-grid three">
            @foreach($reviews as $review)
                @include('desa-salam.components.review-card')
            @endforeach
        </div>
    @else
        <div class="review-empty">
            @include('desa-salam.components.icon',['icon'=>'chat'])
            @if($summary['total'])
                <p>Tidak ada ulasan di halaman ini.</p><a class="text-link" href="{{ route('desa-salam.ulasan') }}#daftar-ulasan">Kembali ke halaman pertama</a>
            @else
                <p>Belum ada ulasan yang diterbitkan. Jadilah yang pertama berbagi pengalaman.</p>
            @endif
        </div>
    @endif
    @include('desa-salam.components.pager')
</section>
@endsection
