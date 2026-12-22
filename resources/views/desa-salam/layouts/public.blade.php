@php
    $siteName = data_get($cms, 'pengaturan.identity.name');
    $description = \Illuminate\Support\Str::limit($article['text'] ?? data_get($cms, 'pengaturan.identity.description'), 160);
    $shareImage = \App\Support\SiteContent::image($article['image'] ?? 'sawah-hero.webp');
    // Mesin pencari hanya diizinkan saat website sudah online (APP_ENV=production).
    $indexable = app()->isProduction() && empty($hidden);
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="description" content="{{ $description }}">
    @if($indexable)
        <link rel="canonical" href="{{ url()->current() }}">
    @else
        <meta name="robots" content="noindex,nofollow">
    @endif
    <title>{{ $title }} | {{ $siteName }}</title>

    {{-- Pratinjau saat tautan dibagikan di WhatsApp atau media sosial --}}
    <meta property="og:type" content="{{ isset($article) ? 'article' : 'website' }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ \App\Support\SiteContent::image(data_get($cms, 'pengaturan.identity.logo')) }}">
    @vite(['resources/js/desa-salam/app.js','resources/css/desa-salam/theme-public.css'])
</head>
<body class="public-body {{ $bodyClass }}">
    @include('desa-salam.components.header')

    <main id="konten" tabindex="-1">
        @yield('content')
    </main>

    @include('desa-salam.components.footer')
</body>
</html>
