@extends('layouts.public')
@section('title', $album->title.' — '.$siteSettings->get('site.name', config('app.name')))
@section('description', \Illuminate\Support\Str::limit($album->description,155))
@section('content')
<div class="container public-section public-album">
<x-public.breadcrumb :items="['Galeri' => route('gallery.index'), 'Album' => null]" />
<h1>{{ $album->title }}</h1>
@if ($album->event_date)<p class="public-metadata">{{ \App\Support\IndonesianDate::format($album->event_date) }}</p>@endif
<p class="public-plain-text public-page-intro">{{ $album->description }}</p>
<div class="public-photo-grid" data-lightbox>
@forelse ($photos as $photo)
<figure class="public-photo-card">
@if (\Illuminate\Support\Facades\Storage::disk('public')->exists($photo->image_path))
<a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->image_path) }}" aria-label="Lihat gambar penuh: {{ $photo->alt_text ?: $photo->caption ?: $album->title }}">
<img class="public-photo-card__image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->image_path) }}" alt="{{ $photo->alt_text ?: $photo->caption ?: $album->title }}" loading="lazy"></a>
@else<div class="public-photo-card__image public-media-empty">Gambar tidak tersedia</div>@endif
@if ($photo->caption)<figcaption>{{ $photo->caption }}</figcaption>@endif
</figure>
@empty
<p class="public-empty-state">Belum ada foto di album ini.</p>
@endforelse
</div><div class="public-pagination">{{ $photos->links() }}</div>
</div>
@endsection
