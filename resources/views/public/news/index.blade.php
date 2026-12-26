@extends('layouts.public')
@section('title', 'Berita — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
@php
    $featuredNews = $newsItems->onFirstPage() && ! $isFiltered ? $newsItems->first() : null;
    $newsGrid = $featuredNews ? $newsItems->getCollection()->reject(fn ($item) => $item->is($featuredNews)) : $newsItems->getCollection();
@endphp
<x-public.page-header title="Berita Desa" description="Kabar pemerintahan, pelayanan, pembangunan, dan kegiatan warga." :photos="$newsItems->pluck('thumbnail')->filter()->take(4)" />

<div class="container public-section">
    <form action="{{ route('news.index') }}" method="GET" class="public-filter" role="search">
        <div><label class="form-label" for="news-search">Cari berita</label><input class="form-control" id="news-search" name="search" type="search" maxlength="255" value="{{ request('search') }}"></div>
        <div><label class="form-label" for="news-category">Kategori</label><select class="form-select" id="news-category" name="category"><option value="">Semua kategori</option>@foreach ($categories as $id => $name)<option value="{{ $id }}" @selected((string) request('category') === (string) $id)>{{ $name }}</option>@endforeach</select></div>
        <div class="public-filter__actions"><button class="btn btn-primary" type="submit">Cari</button>@if ($isFiltered)<a class="btn btn-outline-secondary" href="{{ route('news.index') }}">Atur ulang</a>@endif</div>
    </form>

    @if ($featuredNews)
    <div @class(['public-headline', 'public-headline--solo' => $announcements->isEmpty()])>
        <x-public.news-card :news="$featuredNews" variant="headline" :heading="2" />
        @if ($announcements->isNotEmpty())
        <aside class="public-sidebox" aria-labelledby="news-announcements">
            <h2 id="news-announcements"><x-admin.icon name="announcement" />Pengumuman Terkini</h2>
            <ul>@foreach ($announcements as $item)<li><a href="{{ route('announcements.show', $item->slug) }}">{{ $item->title }}</a><span class="public-metadata"><x-admin.date-text :date="$item->published_at" /></span></li>@endforeach</ul>
        </aside>
        @endif
    </div>
    @endif

    <section aria-labelledby="news-list-heading">
        <h2 id="news-list-heading" @class(['public-list-title', 'visually-hidden' => $newsGrid->isEmpty()])><x-admin.icon name="news" />{{ $isFiltered ? 'Hasil Pencarian' : ($featuredNews ? 'Berita Lainnya' : 'Semua Berita') }}</h2>
        @if ($newsItems->isEmpty())
            <div class="public-empty-state"><p><strong>{{ $isFiltered ? 'Berita tidak ditemukan' : 'Belum ada berita' }}</strong></p><p>{{ $isFiltered ? 'Coba kata pencarian atau kategori lain.' : 'Berita yang telah diterbitkan akan tampil di halaman ini.' }}</p></div>
        @elseif ($newsGrid->isNotEmpty())
            <div class="public-news-grid">@foreach ($newsGrid as $news)<x-public.news-card :news="$news" />@endforeach</div>
        @endif
        <div class="public-pagination">{{ $newsItems->links() }}</div>
    </section>
</div>
@endsection
