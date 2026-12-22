<nav class="quick-access" aria-label="Akses cepat">
    @foreach([
        ['layanan','phone','Layanan','Magelang Smart Service'],
        ['berita','news','Berita','Papan Informasi'],
        ['umkm','store','UMKM','Produk Lokal Unggulan'],
        ['galeri','photo','Galeri','Foto Dokumentasi'],
    ] as [$page,$symbol,$label,$description])
        <a href="{{ route('desa-salam.'.$page) }}">
            @include('desa-salam.components.icon', ['icon' => $symbol])
            <strong>{{ $label }}</strong>
            <span>{{ $description }}</span>
        </a>
    @endforeach
</nav>
