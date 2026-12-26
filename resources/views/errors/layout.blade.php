<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <style>
        body { display: grid; min-height: 100vh; margin: 0; place-items: center; background: #f5f7f5; color: #25332c; font: 1rem/1.7 system-ui, sans-serif; }
        main { max-width: 32rem; padding: 2rem; text-align: center; }
        .code { margin: 0; color: #a76a14; font-weight: 700; letter-spacing: .1em; }
        h1 { margin: .25rem 0 1rem; font-size: 1.9rem; line-height: 1.25; }
        a { display: inline-block; margin-top: 1rem; padding: .7rem 1.25rem; border-radius: .5rem; background: #176344; color: #fff; font-weight: 600; text-decoration: none; }
        a:hover { background: #104a32; }
        a:focus-visible { outline: 3px solid #176344; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="code">@yield('code')</p>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a href="{{ url('/') }}">Kembali ke beranda</a>
    </main>
</body>
</html>
