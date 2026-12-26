<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Website informasi desa.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $siteSettings->get('site.name', config('app.name')) }}">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('description', 'Website informasi desa.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('og_image')
    <meta property="og:image" content="@yield('og_image')">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="public-body d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable skip-link" href="#main-content">Lewati ke konten utama</a>
    @include('partials.public.navbar')
    @include('partials.public.ticker')
    <main id="main-content" class="flex-grow-1" tabindex="-1">
        @yield('content')
    </main>
    @include('partials.public.footer')
    @include('partials.public.visitor-widget')
    @include('partials.public.search-dialog')
    @stack('scripts')
</body>
</html>
