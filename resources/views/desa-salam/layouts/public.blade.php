<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="description" content="{{ data_get($cms, 'pengaturan.identity.description') }}">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} | {{ data_get($cms, 'pengaturan.identity.name') }}</title>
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
