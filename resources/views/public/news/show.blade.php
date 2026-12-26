@extends('layouts.public')

@section('title', $news->title.' — '.$siteSettings->get('site.name', config('app.name')))
@section('description', $news->excerpt ?: \Illuminate\Support\Str::limit($news->content, 155))
@section('og_type', 'article')
@if ($news->thumbnail && Storage::disk('public')->exists($news->thumbnail))
@section('og_image', url(Storage::disk('public')->url($news->thumbnail)))
@endif

@section('content')
<div @class(['container', 'public-reading', 'public-reading--solo' => $relatedNews->isEmpty()])>
    <article class="public-paper">
        <x-public.breadcrumb :items="['Berita' => route('news.index'), \Illuminate\Support\Str::limit($news->title, 50) => null]" />
        <h1>{{ $news->title }}</h1>
        <p class="public-metadata public-meta-row">
            <span class="public-category">{{ $news->category->name }}</span>
            <span><x-admin.icon name="calendar" /><time datetime="{{ $news->published_at->toIso8601String() }}">{{ \App\Support\IndonesianDate::format($news->published_at, true) }} WIB</time></span>
            <span><x-admin.icon name="eye" />{{ number_format($news->views, 0, ',', '.') }} kali dilihat</span>
        </p>
        @if ($news->thumbnail && Storage::disk('public')->exists($news->thumbnail))
            <img class="public-article__image" src="{{ Storage::disk('public')->url($news->thumbnail) }}" alt="{{ $news->title }}">
        @endif
        <div class="public-plain-text public-reading-text">{{ $news->content }}</div>
    </article>
    @if ($relatedNews->isNotEmpty())
    <aside aria-labelledby="related-news-title">
        <h2 class="public-side-title" id="related-news-title">Berita terkait</h2>
        @foreach ($relatedNews as $related)<x-public.news-card :news="$related" variant="mini" />@endforeach
        <a class="btn btn-outline-primary" href="{{ route('news.index') }}">Lihat semua berita</a>
    </aside>
    @endif
</div>
@endsection
