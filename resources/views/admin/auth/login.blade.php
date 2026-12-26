<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin — {{ config('app.name') }}</title>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-body admin-login">
    <main class="admin-login__panel">
        <div class="admin-brand-wrap">
            <x-village-mark class="admin-brand-mark" />
            <p class="admin-brand mb-0">{{ config('app.name') }}</p>
        </div>
        <div class="admin-login__form">
            <h1>Masuk Admin</h1>
            <p class="text-muted mb-4">Gunakan akun administrator untuk mengelola informasi desa.</p>
            <x-admin.validation-summary />
            <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
                @csrf
                <x-admin.form.input name="email" label="Email" type="email" :value="old('email')" maxlength="255" autocomplete="username" required autofocus />
                <x-admin.form.input name="password" label="Kata sandi" type="password" maxlength="1024" autocomplete="current-password" required />
                <button class="btn btn-primary w-100 mt-2" type="submit">Masuk</button>
            </form>
        </div>
        <a href="{{ route('home') }}">Kembali ke beranda</a>
    </main>
    <div class="admin-login__scene" aria-hidden="true"><x-village-scene /></div>
    @include('partials.admin.feedback')
</body>
</html>
