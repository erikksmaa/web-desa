@extends('layouts.admin')

@section('title', 'Tambah Administrator')

@section('content')
    <x-admin.page-header title="Tambah Administrator" />
    <x-admin.card>
        @include('admin.users._form', ['action' => route('admin.users.store'), 'method' => 'POST'])
    </x-admin.card>
@endsection
