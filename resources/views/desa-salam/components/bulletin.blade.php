@if(count($entries) || !$compact)
<section id="papan-informasi" class="notice-board {{ $compact ? 'notice-compact' : '' }}" aria-label="Papan informasi">
    <div class="notice-heading">
        <span class="notice-icon">@include('desa-salam.components.icon',['icon'=>'notice'])</span>
        <div>
            <h2>Papan informasi</h2>
            <span>Pengumuman dan kegiatan warga</span>
        </div>
    </div>
    <div class="notice-entries">
        @forelse($entries as $entry)
            <a href="{{ route('desa-salam.artikel', $entry['slug']) }}">
                <div>
                    <span>{{ $entry['category'] }} · {{ $entry['date'] }}</span>
                    <h3>{{ $entry['title'] }}</h3>
                    @unless($compact)<p>{{ $entry['text'] }}</p>@endunless
                </div>
                @include('desa-salam.components.icon',['icon'=>'arrow'])
            </a>
        @empty
            <p>Belum ada pengumuman. Informasi kegiatan berikutnya akan tampil di sini.</p>
        @endforelse
    </div>
</section>
@endif
