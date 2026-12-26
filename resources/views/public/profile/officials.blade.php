@extends('layouts.public')
@section('title', 'Perangkat Desa — '.$siteSettings->get('site.name', config('app.name')))
@section('description', 'Daftar perangkat dan kepala desa.')
@section('content')
<x-public.page-header title="Perangkat Desa" :description="'Orang-orang yang melayani warga '.$siteSettings->get('site.name', config('app.name')).'.'" />
@include('public.profile.nav')
<div class="container public-section">
    <h2 class="visually-hidden">Daftar perangkat desa</h2>
    @include('public.profile.officials-grid', ['withBiography' => true])
    <div class="public-pagination">{{ $officials->links() }}</div>
</div>
@endsection
