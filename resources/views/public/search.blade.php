@extends('layouts.public')
@section('title', ($term !== '' ? 'Pencarian: '.$term : 'Pencarian').' — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
@php($total = array_sum($counts) + count($pages))
<x-public.page-header title="Pencarian" description="Cari berita, pengumuman, agenda, berkas, galeri, dan perangkat desa sekaligus." />
<div class="container public-section">
    <form action="{{ route('search') }}" method="GET" role="search" class="public-search-page">
        <label class="form-label" for="search-page-input">Kata pencarian</label>
        <div class="public-search-field">
            <x-admin.icon name="search" />
            <input class="form-control" id="search-page-input" name="q" type="search" maxlength="100" value="{{ $term }}" required>
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>
    @if (! $isSearching)
        <p class="public-empty-state">{{ $term === '' ? 'Ketik kata yang ingin dicari, misalnya posyandu, surat domisili, atau nama perangkat desa.' : 'Ketik sedikitnya '.\App\Support\SiteSearch::MIN_LENGTH.' huruf.' }}</p>
    @elseif ($total === 0)
        <div class="public-empty-state">
            <h2>Tidak ada hasil untuk “{{ $term }}”</h2>
            <p>Periksa ejaannya, atau coba kata yang lebih umum. Anda juga bisa membuka <a href="{{ route('documents.index') }}">berkas dan formulir</a> atau <a href="{{ route('news.index') }}">semua berita</a>.</p>
        </div>
    @else
        <p class="public-search-count" role="status">{{ number_format($type ? $counts[$type] : $total, 0, ',', '.') }} hasil untuk <strong>{{ $term }}</strong></p>
        <div class="public-search-types" role="group" aria-label="Saring menurut jenis">
            <a href="{{ route('search', ['q' => $term]) }}" @if (! $type) aria-current="true" @endif>Semua</a>
            @foreach (array_filter($counts) as $key => $count)<a href="{{ route('search', ['q' => $term, 'jenis' => $key]) }}" @if ($type === $key) aria-current="true" @endif>{{ \App\Support\SiteSearch::TYPES[$key][0] }} ({{ $count }})</a>@endforeach
        </div>
        @if ($pages)
        <section class="public-search-group" aria-labelledby="group-pages">
            <h2 id="group-pages"><x-admin.icon name="village" />Halaman</h2>
            <ul>@foreach ($pages as $page)<li><a href="{{ $page['url'] }}">{{ $page['title'] }}</a></li>@endforeach</ul>
        </section>
        @endif
        @foreach ($groups as $key => $items)
        <section class="public-search-group" aria-labelledby="group-{{ $key }}">
            <h2 id="group-{{ $key }}"><x-admin.icon :name="\App\Support\SiteSearch::TYPES[$key][1]" />{{ \App\Support\SiteSearch::TYPES[$key][0] }}</h2>
            <ul>
                @foreach ($items as $item)
                <li><a href="{{ $item['url'] }}">{{ $item['title'] }}</a><p class="public-metadata">{{ $item['meta'] }}</p>@if ($item['text'] !== '')<p class="public-card-text">{{ $item['text'] }}</p>@endif</li>
                @endforeach
            </ul>
            @if (! $type && $counts[$key] > $items->count())<a class="btn btn-outline-primary" href="{{ route('search', ['q' => $term, 'jenis' => $key]) }}">Lihat semua {{ $counts[$key] }} hasil</a>@endif
        </section>
        @endforeach
        @if ($paginator)<div class="public-pagination">{{ $paginator->links() }}</div>@endif
    @endif
</div>
@endsection
