@extends('layouts.public')
@section('title', $announcement->title.' — '.$siteSettings->get('site.name', config('app.name')))
@section('description', \Illuminate\Support\Str::limit($announcement->content, 155))
@section('content')
<div class="container public-reading public-reading--solo"><article class="public-paper">
    <x-public.breadcrumb :items="['Pengumuman' => route('announcements.index'), 'Detail' => null]" />
    <h1>{{ $announcement->title }}</h1>
    <p class="public-metadata public-meta-row">
        <span>Terbit {{ \App\Support\IndonesianDate::format($announcement->published_at, true) }} WIB</span>
        @if ($announcement->expires_at)<span class="public-expiry">Berlaku hingga {{ \App\Support\IndonesianDate::format($announcement->expires_at, true) }} WIB</span>@endif
    </p>
    <div class="public-plain-text public-reading-text">{{ $announcement->content }}</div>
    @if ($announcement->attachment_path)<div class="public-attachment"><x-admin.icon name="document" /><span>{{ $announcement->attachment_original_name ?: 'Lampiran pengumuman' }}</span><a class="btn btn-primary" href="{{ route('announcements.download', $announcement->slug) }}">Unduh lampiran</a></div>@endif
</article></div>
@endsection
