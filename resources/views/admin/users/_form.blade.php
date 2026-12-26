@php($isNew = $method === 'POST')
<x-admin.validation-summary />
<form method="POST" action="{{ $action }}">
    @csrf
    @unless ($isNew) @method($method) @endunless
    <x-admin.form.input name="name" label="Nama" :value="$user->name" maxlength="255" autocomplete="off" required />
    <x-admin.form.input name="email" label="Email" type="email" :value="$user->email" maxlength="255" autocomplete="off" required />
    <x-admin.form.input name="password" :label="$isNew ? 'Kata sandi' : 'Kata sandi baru'" type="password" maxlength="255" autocomplete="new-password" :required="$isNew" :help="'Minimal 10 karakter, berisi huruf dan angka.'.($isNew ? '' : ' Kosongkan jika tidak diubah.')" />
    <x-admin.form.input name="password_confirmation" label="Ulangi kata sandi" type="password" maxlength="255" autocomplete="new-password" :required="$isNew" />
    <button class="btn btn-primary" type="submit">Simpan administrator</button>
    <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a>
</form>
