@extends('layouts.public')
@section('title', 'SOTK — '.$siteSettings->get('site.name', config('app.name')))
@section('description', 'Struktur organisasi dan tata kerja pemerintah desa.')
@section('content')
<x-public.page-header title="Struktur Organisasi dan Tata Kerja" :description="'Susunan organisasi pemerintahan '.$siteSettings->get('site.name', config('app.name')).'.'" />
@include('public.profile.nav')
<div class="container public-section">
<div class="public-organization-panel">
@if ($image = $siteSettings->image('sotk.image'))
<a href="{{ $image }}" aria-label="Buka gambar struktur organisasi ukuran penuh"><img src="{{ $image }}" class="img-fluid w-100 public-organization" alt="Bagan struktur organisasi pemerintah {{ $siteSettings->get('site.name', config('app.name')) }}"></a>
<p class="small text-muted mt-3 mb-0">Pilih gambar untuk melihat ukuran penuh. <a href="{{ route('profile.officials') }}">Lihat nama dan jabatan perangkat desa</a>.</p>
@else
<p class="public-empty-state">Struktur organisasi belum tersedia.</p>
@endif
</div>
</div>
@if ($officials->isNotEmpty())
<section class="public-board" aria-labelledby="organization-officials">
    <div class="container public-section">
        <x-public.section-heading id="organization-officials" icon="users" title="Aparat Pemerintah Desa" />
        @include('public.profile.officials-grid', ['withBiography' => false])
        <div class="public-more"><a class="btn btn-outline-primary" href="{{ route('profile.officials') }}">Lihat profil perangkat desa</a></div>
    </div>
</section>
@endif
@endsection
