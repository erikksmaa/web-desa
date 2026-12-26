@extends('layouts.admin')

@section('title', 'Ubah Administrator')

@section('content')
    <x-admin.page-header title="Ubah Administrator" />
    <x-admin.card>
        @include('admin.users._form', ['action' => route('admin.users.update', $user), 'method' => 'PATCH'])
    </x-admin.card>
@endsection
