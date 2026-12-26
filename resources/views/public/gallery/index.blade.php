@extends('layouts.public')
@section('title', 'Galeri — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Galeri Desa" description="Foto kegiatan, pelayanan, pembangunan, dan kebersamaan warga desa." :photos="$albums->map(fn ($album) => $album->cover_image ?: $album->firstPhoto?->image_path)->take(4)" />
<div class="container public-section">
    <div class="public-gallery-grid">
        @forelse ($albums as $album)<x-public.gallery-card :album="$album" />
        @empty<p class="public-empty-state">Belum ada album foto.</p>@endforelse
    </div>
    <div class="public-pagination">{{ $albums->links() }}</div>
</div>
@endsection
