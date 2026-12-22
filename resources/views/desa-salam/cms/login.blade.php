<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Masuk Admin | Desa Salam</title>
    @vite(['resources/js/desa-salam/cms.js','resources/css/desa-salam/theme-admin.css'])
</head>
<body class="cms-login">
    <main class="cms-login-card">
        <a href="{{ route('desa-salam.beranda') }}">
            <img
                src="{{ \App\Support\SiteContent::image(data_get(\App\Support\SiteContent::all(), 'pengaturan.identity.logo')) }}"
                alt="Logo desa"
                width="64"
                height="64"
            >
        </a>
        <span class="cms-kicker">Panel admin Desa Salam</span>
        <h1>Selamat datang kembali</h1>
        <p>Masuk untuk mengelola informasi dan konten website desa.</p>

        @if($errors->any())
            <div class="cms-errors" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label>
                Kata sandi
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <button class="button button-primary" type="submit">Masuk ke panel admin</button>
        </form>

        <a href="{{ route('desa-salam.beranda') }}">← Kembali ke website</a>
    </main>
</body>
</html>
