@extends('layouts.public')
@section('title', 'Pengumuman — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Pengumuman" description="Informasi resmi dan pemberitahuan terbaru dari pemerintah desa." />
<div class="container public-section">
    <div class="public-notice-list public-notice-list--wide">
        @forelse ($announcements as $item)<x-public.announcement-card :item="$item" />
        @empty<p class="public-empty-state">Tidak ada pengumuman yang sedang berlaku.</p>@endforelse
    </div>
    <div class="public-pagination">{{ $announcements->links() }}</div>
</div>
@endsection
