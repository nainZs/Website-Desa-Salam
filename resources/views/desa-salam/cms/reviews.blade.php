@extends('desa-salam.cms.layout')
@section('content')
<section class="cms-panel cms-board">
    <div>
        <h2>Moderasi ulasan</h2>
        <p>Terbitkan pengalaman warga, termasuk kritik yang relevan. Tolak spam dan kiriman yang memuat data pribadi. Hanya ulasan terbit yang masuk dalam rata-rata.</p>
    </div>
    <div class="cms-rating-summary">
        @if($summary['total'])
            <strong>{{ number_format($summary['average'],1,',','.') }} <span aria-hidden="true">★</span></strong>
        @endif
        <span>{{ $summary['total'] ? $summary['total'].' ulasan terbit' : 'Belum ada ulasan terbit' }}</span>
    </div>
</section>
<nav class="moderation-tabs" aria-label="Status ulasan">
    @foreach($statuses as $key=>$label)
        <a href="{{ route('admin.reviews.index',['status'=>$key]) }}" @if($status===$key) aria-current="page" @endif>{{ $label }} <span>{{ $counts[$key]??0 }}</span></a>
    @endforeach
</nav>
@forelse($reviews as $review)
    <section class="cms-panel review-moderation">
        @include('desa-salam.components.review-card')
        <div>
            @if($review->moderated_at)
                <p>{{ $statuses[$status] }} · {{ $review->moderator?->name ?? 'Admin' }} · {{ $review->moderated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
            @endif
            <form method="post" action="{{ route('admin.reviews.update',$review) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="previous" value="{{ $status }}">
                @if($status!=='rejected')
                    <button class="button button-danger" type="submit" name="status" value="rejected">{{ $status==='approved'?'Tarik dari publik':'Tolak' }}</button>
                @endif
                @if($status!=='approved')
                    <button class="button button-primary" type="submit" name="status" value="approved">Terbitkan</button>
                @endif
            </form>
        </div>
    </section>
@empty
    <div class="cms-panel review-empty">
        @include('desa-salam.components.icon',['icon'=>'chat'])
        <p>{{ ['pending'=>'Tidak ada ulasan yang menunggu tinjauan.', 'approved'=>'Belum ada ulasan yang diterbitkan.', 'rejected'=>'Belum ada ulasan yang ditolak.'][$status] }}</p>
        @if($reviews->currentPage()>1)<a href="{{ $reviews->url(1) }}">Kembali ke halaman pertama</a>@endif
    </div>
@endforelse
@include('desa-salam.components.pager')
@endsection
