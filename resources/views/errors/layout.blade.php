<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <style>
        body { display: grid; min-height: 100vh; margin: 0; place-items: center; border-top: 12px solid #1546a0; box-shadow: inset 0 6px 0 #c8321f, inset 0 11px 0 #ffc72c; box-sizing: border-box; background: #fff; color: #0c2340; font: 1.0625rem/1.6 system-ui, sans-serif; }
        main { max-width: 34rem; padding: 2rem; }
        .code { margin: 0; color: #1546a0; font-size: 4rem; font-weight: 800; line-height: 1; }
        h1 { margin: .75rem 0; font-size: 2rem; line-height: 1.15; }
        a { display: inline-block; margin-top: 1rem; padding: .7rem 1.25rem; border-radius: .375rem; background: #1546a0; color: #fff; font-weight: 600; text-decoration: none; }
        a:hover { background: #0f357c; }
        a:focus-visible { outline: 3px solid #1546a0; outline-offset: 3px; }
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
