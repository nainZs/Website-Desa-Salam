@php
    $active = $section ?? (request()->routeIs('admin.users.*') ? 'pengguna-admin' : 'dashboard');
    $initial = mb_strtoupper(mb_substr(auth()->user()->name, 0, 1));

    // Setiap menu: [kunci halaman aktif, ikon, label, alamat, boleh dilihat]
    $content = fn ($key, $icon, $label) => [
        $key, $icon, $label,
        route('admin.content.edit', $key),
        auth()->user()->can('manage-content', $key),
    ];
    $menu = [
        '' => [
            ['dashboard', 'dashboard', 'Dashboard', route('admin.dashboard'), true],
        ],
        'Website' => [
            $content('beranda', 'home', 'Beranda'),
            $content('profil', 'office', 'Profil Desa'),
            $content('potensi', 'leaf', 'Potensi Desa'),
        ],
        'Konten' => [
            $content('berita', 'document', 'Berita & Informasi'),
            ['ulasan', 'star', 'Ulasan Pengguna', route('admin.reviews.index'), auth()->user()->can('moderate-reviews')],
            $content('galeri', 'photo', 'Galeri'),
            $content('umkm', 'store', 'UMKM'),
        ],
        'Layanan Publik' => [
            $content('layanan', 'calendar', 'Layanan & Jam Kantor'),
        ],
        'Sistem' => [
            ['pengguna-admin', 'users', 'Pengguna Admin', route('admin.users.index'), auth()->user()->can('manage-users')],
            $content('pengaturan', 'settings', 'Pengaturan'),
        ],
    ];
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} | Admin Desa Salam</title>
    @vite(['resources/js/desa-salam/cms.js','resources/css/desa-salam/theme-admin.css'])
</head>
<body class="admin-body cms-body" data-admin-page="{{ $active }}">
    <a href="#konten" class="skip-link">Langsung ke konten</a>

    {{-- Menu samping --}}
    <aside class="admin-sidebar" id="cms-nav">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <strong>DESA SALAM</strong>
            <span>Panel admin website</span>
        </a>

        <nav aria-label="Navigasi administrator">
            @foreach($menu as $group => $links)
                @if($group !== '')
                    <span class="nav-label">{{ $group }}</span>
                @endif
                @foreach($links as [$key, $icon, $label, $url, $allowed])
                    @if($allowed)
                        <a href="{{ $url }}" @if($active === $key) aria-current="page" @endif>
                            @include('desa-salam.components.icon', ['icon' => $icon])
                            <span>{{ $label }}</span>
                        </a>
                    @endif
                @endforeach
            @endforeach
        </nav>

        <div class="sidebar-account">
            <span class="cms-initial" aria-hidden="true">{{ $initial }}</span>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span><i></i> Admin</span>
            </div>
        </div>
        <form class="cms-logout" method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </aside>

    <div class="admin-shell">
        {{-- Judul halaman dan pencarian menu --}}
        <header class="admin-topbar">
            <div>
                <button class="admin-menu icon-button" data-menu aria-label="Buka menu admin" aria-controls="cms-nav" aria-expanded="false">
                    @include('desa-salam.components.icon', ['icon' => 'menu'])
                </button>
                <h1>{{ $title }}</h1>
                <p>Kelola informasi dan konten website desa</p>
            </div>
            <div class="admin-header-actions">
                <label class="admin-global-search">
                    @include('desa-salam.components.icon', ['icon' => 'search'])
                    <span class="sr-only">Cari menu admin</span>
                    <input id="admin-menu-search" type="search" placeholder="Cari menu…" autocomplete="off">
                </label>
                <span class="badge badge-green">Admin</span>
                <span class="cms-initial" aria-hidden="true">{{ $initial }}</span>
            </div>
        </header>

        <main id="konten" tabindex="-1">
            <div class="admin-breadcrumb">
                <span>Panel Admin / {{ $title }}</span>
                <a href="{{ route('desa-salam.beranda') }}" class="admin-public-link" target="_blank" rel="noopener">
                    @include('desa-salam.components.icon', ['icon' => 'eye'])
                    Lihat Website
                </a>
            </div>

            @if(session('status'))
                <div class="cms-success" role="status">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="cms-errors" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer">
            <span>© {{ date('Y') }} Pemerintah Desa Salam</span>
            <span>Kecamatan Salam, Kabupaten Magelang</span>
        </footer>
    </div>
</body>
</html>
