<article class="review-card">
    <div class="review-author">
        <span class="review-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->name ?: 'A', 0, 1)) }}</span>
        <div><strong>{{ $review->name ?: 'Anonim' }}</strong>
        <time datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->timezone('Asia/Jakarta')->locale('id')->isoFormat('D MMMM YYYY') }}</time></div>
    </div>
    <div class="review-stars" role="img" aria-label="{{ $review->rating }} dari 5 bintang">
        @for($i=1; $i<=5; $i++)
            <span @class(['filled'=>$i<=$review->rating])>@include('desa-salam.components.icon',['icon'=>'star'])</span>
        @endfor
    </div>
    <p>{{ $review->comment }}</p>
</article>
