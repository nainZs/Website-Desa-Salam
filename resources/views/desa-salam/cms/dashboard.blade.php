@extends('desa-salam.cms.layout')

@section('content')

{{-- Ringkasan jumlah konten --}}
<div class="admin-stats">
    @foreach([
        'Berita' => count($data['news']),
        'Produk UMKM' => count($data['products']),
        'Foto Galeri' => count($data['gallery']),
        'Layanan' => count($data['services']),
    ] as $label => $number)
        <article class="admin-stat">
            <span>{{ $label }}</span>
            <strong>{{ $number }}</strong>
            <small>Konten tersimpan</small>
        </article>
    @endforeach
</div>

<div class="dashboard-columns">
    <div class="panel-stack">
        <section class="admin-panel">
            <h2>Pintasan Cepat</h2>
            <div class="quick-admin-actions">
                @foreach([
                    ['berita', '', 'plus', 'Kelola Berita'],
                    ['berita', '#pengumuman', 'calendar', 'Buat Pengumuman'],
                    ['galeri', '', 'photo', 'Kelola Galeri'],
                    ['umkm', '', 'store', 'Kelola UMKM'],
                ] as [$target, $anchor, $icon, $label])
                    @can('manage-content', $target)
                        <a class="button button-outline" href="{{ route('admin.content.edit', $target) }}{{ $anchor }}">
                            @include('desa-salam.components.icon', ['icon' => $icon])
                            {{ $label }}
                        </a>
                    @endcan
                @endforeach
            </div>
        </section>

        @can('manage-content', 'berita')
            <section class="admin-panel">
                <div class="panel-heading">
                    <h2>Berita &amp; Papan Informasi</h2>
                    <a href="{{ route('admin.content.edit', 'berita') }}">Lihat Semua Berita →</a>
                </div>
                <div class="admin-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Judul Berita</th>
                                <th>Tanggal Rilis</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(array_slice($data['news'], 0, 4) as $news)
                                <tr>
                                    <td>
                                        <strong>{{ $news['title'] }}</strong>
                                        <small>{{ $news['category'] }}</small>
                                    </td>
                                    <td>{{ $news['date'] }}</td>
                                    <td><span class="badge badge-green">Tampil</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">Belum ada berita.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endcan
    </div>

    <div class="panel-stack">
        <section class="admin-panel">
            <div class="panel-heading">
                <h2>Ulasan Pengguna</h2>
                <a href="{{ route('admin.reviews.index') }}">Kelola →</a>
            </div>
            <div class="cms-rating-summary">
                @if($summary['total'])
                    <strong>{{ number_format($summary['average'], 1, ',', '.') }} <span aria-hidden="true">★</span></strong>
                @endif
                <span>{{ $summary['total'] ? $summary['total'].' ulasan terbit' : 'Belum ada ulasan terbit' }}</span>
            </div>
            <a class="cms-review-queue" href="{{ route('admin.reviews.index') }}">
                <span>Menunggu tinjauan</span>
                <strong>{{ $pending }}</strong>
            </a>
        </section>

        @can('manage-users')
            <section class="admin-panel">
                <h2>Aktivitas Terbaru</h2>
                <ol class="activity-timeline">
                    @forelse($audit as $log)
                        <li>
                            {{ $log->description }}
                            <small>{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
                        </li>
                    @empty
                        <li>Belum ada perubahan konten.</li>
                    @endforelse
                </ol>
            </section>
        @endcan
    </div>
</div>

@endsection
