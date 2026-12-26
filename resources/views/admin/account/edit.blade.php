@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
    <x-admin.page-header title="Akun Saya" subtitle="Perbarui identitas dan kata sandi yang Anda gunakan untuk masuk." />
    <x-admin.card>
        <x-admin.validation-summary />
        <form method="POST" action="{{ route('admin.account.update') }}">
            @csrf
            @method('PATCH')
            <x-admin.form.input name="name" label="Nama" :value="$user->name" maxlength="255" autocomplete="name" required />
            <x-admin.form.input name="email" label="Email" type="email" :value="$user->email" maxlength="255" autocomplete="username" required />
            <x-admin.form.input name="password" label="Kata sandi baru" type="password" maxlength="255" autocomplete="new-password" help="Minimal 10 karakter, berisi huruf dan angka. Kosongkan jika tidak diubah. Perangkat lain akan keluar otomatis." />
            <x-admin.form.input name="password_confirmation" label="Ulangi kata sandi baru" type="password" maxlength="255" autocomplete="new-password" />
            <x-admin.form.input name="current_password" label="Kata sandi saat ini" type="password" maxlength="255" autocomplete="current-password" help="Diperlukan untuk menyimpan setiap perubahan." required />
            <button class="btn btn-primary" type="submit">Simpan akun</button>
        </form>
    </x-admin.card>
@endsection
