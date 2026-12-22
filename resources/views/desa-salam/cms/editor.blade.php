@extends('desa-salam.cms.layout')

@php
    $groupNames = [
        'pageTitle' => 'Judul tab browser',
        'texts' => 'Informasi yang dapat diperbarui',
        'images' => 'Gambar halaman',
        'identity' => 'Identitas website',
        'contact' => 'Kontak desa',
        'village' => 'Informasi, visi & misi desa',
        'officials' => 'Perangkat desa',
        'stats' => 'Statistik ringkas',
        'news' => 'Berita dan pengumuman',
        'potentials' => 'Daftar potensi desa',
        'gallery' => 'Daftar foto galeri',
        'products' => 'Daftar produk UMKM',
        'services' => 'Informasi persyaratan',
        'schedule' => 'Jam pelayanan',
    ];
    $current = \App\Support\SiteContent::editableData(
        $section,
        array_replace(\App\Support\SiteContent::definitions()[$section]['defaults'], $row->data),
    );
@endphp

@section('content')

{{-- Petunjuk --}}
<section class="cms-panel cms-intro">
    <p>
        Perubahan teks dan gambar berlaku setelah Anda menekan <strong>Simpan perubahan</strong>.
        Gambar yang diunggah perlu dipilih pada kolom gambar yang sesuai.
    </p>
    <small>Versi konten: {{ $row->revision }} · {{ $row->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
</section>

@if($section === 'berita')
    <section class="cms-panel cms-board" id="pengumuman">
        <div>
            <h2>Papan informasi</h2>
            <p>
                Pilih kategori <strong>Pengumuman</strong> atau <strong>Kegiatan</strong> untuk menampilkan tulisan di papan informasi.
                Sertakan hari, jam, dan lokasi di deskripsi singkat. Urutan teratas muncul lebih dulu.
            </p>
        </div>
        <div class="news-buttons">
            <button type="button" class="button button-outline" data-add-news>+ Buat berita</button>
            <button type="button" class="button button-primary" data-add-notice>+ Buat pengumuman</button>
        </div>
        <datalist id="news-categories">
            @foreach(['Pengumuman', 'Kegiatan', 'Pemerintahan', 'Kesehatan', 'Infrastruktur', 'UMKM'] as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>
    </section>
@elseif($section === 'layanan')
    <section class="cms-panel cms-board">
        <div>
            <h2>Magelang Smart Service</h2>
            <p>Warga mengajukan layanan melalui aplikasi MSS. Gunakan halaman ini untuk memperbarui persyaratan dan jam kantor.</p>
        </div>
        <a href="{{ config('services.magelang.play_store') }}" target="_blank" rel="noopener noreferrer" class="button button-outline">Lihat di Google Play ↗</a>
    </section>
@endif

{{-- Formulir konten --}}
<form method="post" action="{{ route('admin.content.update', $section) }}" class="cms-editor" data-editor>
    @csrf
    @method('PUT')
    <input type="hidden" name="revision" value="{{ old('revision', $row->revision) }}">

    @foreach($definition['defaults'] as $group => $template)
        <details class="cms-panel" open>
            <summary>{{ $groupNames[$group] ?? $group }}</summary>
            @include('desa-salam.cms.fields', [
                'template' => $template,
                'value' => old('data.'.$group, $current[$group]),
                'path' => 'data['.$group.']',
                'keypath' => $group,
                'fieldLabel' => '',
                'depth' => 0,
            ])
        </details>
    @endforeach

    <div class="cms-save">
        <button type="submit" class="button button-primary">Simpan perubahan</button>
        <span data-save-status role="status">Belum ada perubahan.</span>
    </div>
</form>

{{-- Unggah gambar --}}
<section class="cms-panel">
    <h2>Unggah gambar</h2>
    <p>JPG, PNG, WebP atau GIF, maksimal 5 MB dan 6000 × 6000 piksel.</p>
    <form class="cms-upload" data-upload action="{{ route('admin.media.upload', $section) }}" method="post" enctype="multipart/form-data">
        @csrf
        <label>
            Pilih gambar
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
        </label>
        <button type="submit" class="button button-primary">Unggah gambar</button>
        <p role="status" data-upload-status></p>
    </form>
    <div class="cms-media" data-media-grid>
        @foreach($media as $asset)
            <figure>
                <img src="{{ \App\Support\SiteContent::image($asset->path) }}" alt="{{ $asset->name }}">
                <figcaption>{{ $asset->name }}</figcaption>
            </figure>
        @endforeach
    </div>
</section>

@endsection
