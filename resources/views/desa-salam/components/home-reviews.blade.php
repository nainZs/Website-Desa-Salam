<section class="home-reviews" id="ulasan">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-pill">Ulasan pengguna</span>
                <h2>{{ $summary['total'] ? 'Suara warga' : 'Bagaimana pengalaman Anda?' }}</h2>
                @if($summary['total'])
                    <p class="home-rating"><strong><span aria-hidden="true">★</span> {{ number_format($summary['average'], 1, ',', '.') }} / 5</strong> dari {{ $summary['total'] }} ulasan</p>
                @else
                    <p>Jadilah yang pertama memberi masukan untuk website Desa Salam.</p>
                @endif
            </div>
            <a class="button button-primary" href="{{ route('desa-salam.ulasan') }}#tulis-ulasan">
                @include('desa-salam.components.icon',['icon'=>'chat']) Tulis ulasan
            </a>
        </div>
        @if($summary['total'])
            <div class="card-grid three">
                @foreach($reviews as $review)
                    @include('desa-salam.components.review-card')
                @endforeach
            </div>
            <a class="text-link" href="{{ route('desa-salam.ulasan') }}#daftar-ulasan">Lihat semua ulasan @include('desa-salam.components.icon',['icon'=>'arrow'])</a>
        @endif
    </div>
</section>
