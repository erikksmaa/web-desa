@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <x-admin.page-header title="Pengguna" subtitle="Kelola akun administrator yang dapat masuk ke panel ini.">
        <x-slot:actions><a class="btn btn-primary" href="{{ route('admin.users.create') }}">Tambah administrator</a></x-slot:actions>
    </x-admin.page-header>

    <x-admin.card>
        <x-admin.search-form class="mb-4" :action="route('admin.users.index')" placeholder="Cari nama atau email…" />
        @if ($users->isEmpty())
            <x-admin.empty-state title="Administrator tidak ditemukan" message="Tidak ada akun yang sesuai dengan pencarian." />
        @else
            <x-admin.table>
                <x-slot:caption>Daftar administrator</x-slot:caption>
                <x-slot:head>
                    <tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Dibuat</th><th scope="col" class="text-end">Tindakan</th></tr>
                </x-slot:head>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }} @if ($user->is(auth()->user()))<span class="badge text-bg-light">Anda</span>@endif</td>
                        <td>{{ $user->email }}</td>
                        <td><x-admin.date-text :date="$user->created_at" /></td>
                        <td>
                            <x-admin.table-actions>
                                @if ($user->is(auth()->user()))
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.account.edit') }}">Akun saya</a>
                                @else
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Ubah</a>
                                    <x-admin.confirm-button :action="route('admin.users.destroy', $user)" :item="$user->name" message="Akun ini tidak dapat masuk lagi. Konten yang pernah dibuatnya tetap tersimpan." />
                                @endif
                            </x-admin.table-actions>
                        </td>
                    </tr>
                @endforeach
            </x-admin.table>
            {{ $users->links() }}
        @endif
    </x-admin.card>
@endsection
