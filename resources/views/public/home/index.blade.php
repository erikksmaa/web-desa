@extends('layouts.public')
@section('title', 'Beranda — '.$siteSettings->get('site.name', config('app.name')))
@section('description', $siteSettings->get('site.tagline') ?: 'Informasi resmi, berita, agenda, dan publikasi desa.')
@section('content')
@php
    $figures = array_filter(['Luas desa' => $siteSettings->get('village.area'), 'Jumlah penduduk' => $siteSettings->get('village.population'), 'Jumlah keluarga' => $siteSettings->get('village.families'), 'Pembagian wilayah' => $siteSettings->get('village.hamlets')]);
    $map = $siteSettings->get('map.embed_url');
    $map = \App\Support\SafeUrl::map($map) ? $map : null;
@endphp
@include('public.home.hero')

<nav class="container public-shortcuts" aria-label="Akses cepat">
    @foreach ([
        ['documents.index', 'document', 'Berkas dan formulir', 'Unduh dokumen resmi desa'],
        ['announcements.index', 'announcement', 'Pengumuman', 'Pemberitahuan untuk warga'],
        ['agendas.index', 'calendar', 'Agenda', 'Jadwal kegiatan desa'],
        ['profile.officials', 'users', 'Perangkat desa', 'Siapa yang melayani Anda'],
    ] as [$route, $icon, $label, $hint])
        <a href="{{ route($route) }}"><span class="public-icon"><x-admin.icon :name="$icon" /></span><span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span></a>
    @endforeach
</nav>

@if ($villageHead || $siteSettings->get('village.head_welcome'))
<section class="container public-section public-section--first" aria-labelledby="welcome-title">
    <div @class(['public-welcome', 'public-welcome--solo' => ! $villageHead])>
        @if ($villageHead)<x-public.portrait :official="$villageHead" />@endif
        <div>
            <h2 id="welcome-title">Sambutan Kepala Desa</h2>
            @if ($villageHead)<p class="public-welcome__name">{{ $villageHead->name }}</p><p class="public-metadata">{{ $villageHead->position }}</p>@endif
            @if ($text = $siteSettings->get('village.head_welcome'))<div class="public-plain-text public-welcome__text">{{ $text }}</div>@endif
            <a class="btn btn-outline-primary" href="{{ route('profile.index') }}">Baca profil desa</a>
        </div>
    </div>
</section>
@endif

@if ($figures)
<section class="public-figure-band" aria-labelledby="home-figures">
    <div class="container">
        <h2 id="home-figures">Desa dalam angka</h2>
        <dl>@foreach ($figures as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
    </div>
</section>
@endif

<section class="public-board" aria-labelledby="home-news">
    <div class="container public-section">
        <div class="public-heading-row">
            <x-public.section-heading id="home-news" icon="news" title="Berita Terbaru" />
            @if ($newsItems->isNotEmpty())<a class="btn btn-outline-primary" href="{{ route('news.index') }}">Lihat semua berita</a>@endif
        </div>
        @if ($newsItems->isEmpty())
            <p class="public-empty-state">Belum ada berita. Kabar kegiatan desa akan tampil di sini.</p>
        @else
        <div @class(['public-news-lead', 'public-news-lead--solo' => $newsItems->count() === 1])>
            <x-public.news-card :news="$newsItems->first()" variant="headline" />
            @if ($newsItems->count() > 1)<div>@foreach ($newsItems->skip(1) as $news)<x-public.news-card :news="$news" variant="mini" />@endforeach</div>@endif
        </div>
        @endif
    </div>
</section>

<section class="container public-section" aria-labelledby="home-announcements">
    <div class="public-heading-row">
        <x-public.section-heading id="home-announcements" icon="announcement" title="Pengumuman" />
        @if ($announcements->isNotEmpty())<a class="btn btn-outline-primary" href="{{ route('announcements.index') }}">Semua pengumuman</a>@endif
    </div>
    <div class="public-notice-list public-notice-list--pair">
        @forelse ($announcements as $item)<x-public.announcement-card :item="$item" :heading="3" compact />
        @empty<p class="public-empty-state">Tidak ada pengumuman yang sedang berlaku.</p>@endforelse
    </div>
</section>

<section class="public-board" aria-labelledby="home-agenda">
    <div class="container public-section">
        <div class="public-heading-row">
            <x-public.section-heading id="home-agenda" icon="calendar" title="Agenda Mendatang" />
            <a class="btn btn-outline-primary" href="{{ route('agendas.index') }}">Buka kalender lengkap</a>
        </div>
        <div class="public-agenda-split">
            <x-public.calendar :calendar="$calendar" compact />
            <div class="public-agenda-list">
                @forelse ($agendas as $item)<x-public.agenda-card :item="$item" compact />
                @empty<p class="public-empty-state">Belum ada kegiatan yang dijadwalkan.</p>@endforelse
            </div>
        </div>
    </div>
</section>

<section class="container public-section" aria-labelledby="home-documents">
    <div class="public-heading-row">
        <x-public.section-heading id="home-documents" icon="document" title="Berkas Publik" description="Formulir layanan, peraturan, dan laporan desa yang bisa diunduh siapa saja." />
        @if ($documents->isNotEmpty())<a class="btn btn-outline-primary" href="{{ route('documents.index') }}">Lihat semua berkas</a>@endif
    </div>
    <div class="public-document-list">@forelse ($documents as $item)<x-public.document-item :item="$item" compact />@empty<p class="public-empty-state">Belum ada berkas yang dibagikan.</p>@endforelse</div>
</section>

<section class="public-gallery-band" aria-labelledby="home-gallery">
    <div class="container public-section">
        <div class="public-heading-row">
            <x-public.section-heading id="home-gallery" icon="gallery" title="Galeri Kegiatan" />
            @if ($albums->isNotEmpty())<a class="btn btn-outline-light" href="{{ route('gallery.index') }}">Lihat semua foto</a>@endif
        </div>
        <div @class(['public-gallery-grid', 'public-gallery-grid--mosaic' => $albums->count() === 5])>@forelse ($albums as $album)<x-public.gallery-card :album="$album" :heading="3" />@empty<p class="public-empty-state">Belum ada album foto.</p>@endforelse</div>
    </div>
</section>

@if ($officials->isNotEmpty())
<section class="container public-section" aria-labelledby="home-officials">
    <div class="public-heading-row">
        <x-public.section-heading id="home-officials" icon="users" title="Perangkat Desa" />
        <a class="btn btn-outline-primary" href="{{ route('profile.officials') }}">Kenali perangkat desa</a>
    </div>
    <div class="public-official-strip">@include('public.profile.officials-grid', ['withBiography' => false])</div>
</section>
@endif

@if ($map)
<section class="public-board" aria-labelledby="home-location">
    <div class="container public-section">
        <x-public.section-heading id="home-location" icon="pin" title="Lokasi Desa" />
        <iframe class="public-map" src="{{ $map }}" title="Peta lokasi {{ $siteSettings->get('site.name', config('app.name')) }}" loading="lazy" referrerpolicy="no-referrer" sandbox="allow-scripts allow-same-origin allow-popups" allowfullscreen></iframe>
    </div>
</section>
@endif
@endsection
