@extends('layouts.public')
@section('title', 'Beranda — '.$siteSettings->get('site.name', config('app.name')))
@section('description', $siteSettings->get('site.tagline') ?: 'Informasi resmi, berita, agenda, dan publikasi desa.')
@section('content')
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
            <a class="btn btn-outline-primary" href="{{ route('profile.officials') }}">Kenali perangkat desa</a>
        </div>
    </div>
</section>
@endif

<section class="public-board" aria-labelledby="home-news">
    <div class="container public-section">
        <x-public.section-heading id="home-news" icon="news" title="Berita Terbaru" />
        <div class="public-news-grid">
            @forelse ($newsItems as $news)<x-public.news-card :news="$news" />
            @empty<p class="public-empty-state">Belum ada berita. Kabar kegiatan desa akan tampil di sini.</p>@endforelse
        </div>
        @if ($newsItems->isNotEmpty())<div class="public-more"><a class="btn btn-primary" href="{{ route('news.index') }}">Lihat semua berita</a></div>@endif
    </div>
</section>

<div class="container public-section public-columns">
    <section aria-labelledby="home-announcements">
        <x-public.section-heading id="home-announcements" icon="announcement" title="Pengumuman" />
        <div class="public-notice-list">
            @forelse ($announcements as $item)<x-public.announcement-card :item="$item" :heading="3" compact />
            @empty<p class="public-empty-state">Tidak ada pengumuman yang sedang berlaku.</p>@endforelse
        </div>
        <a class="btn btn-outline-primary" href="{{ route('announcements.index') }}">Semua pengumuman</a>
    </section>
    <section aria-labelledby="home-agenda">
        <x-public.section-heading id="home-agenda" icon="calendar" title="Agenda Mendatang" />
        <div class="public-agenda-list">
            @forelse ($agendas as $item)<x-public.agenda-card :item="$item" compact />
            @empty<p class="public-empty-state">Belum ada kegiatan yang dijadwalkan.</p>@endforelse
        </div>
        <a class="btn btn-outline-primary" href="{{ route('agendas.index') }}">Semua agenda</a>
    </section>
</div>

<section class="public-board" aria-labelledby="home-documents">
    <div class="container public-section">
        <x-public.section-heading id="home-documents" icon="document" title="Berkas Publik" description="Formulir layanan, peraturan, dan laporan desa yang bisa diunduh siapa saja." />
        <div class="public-document-list">@forelse ($documents as $item)<x-public.document-item :item="$item" compact />@empty<p class="public-empty-state">Belum ada berkas yang dibagikan.</p>@endforelse</div>
        @if ($documents->isNotEmpty())<div class="public-more"><a class="btn btn-outline-primary" href="{{ route('documents.index') }}">Lihat semua berkas</a></div>@endif
    </div>
</section>

<section class="container public-section" aria-labelledby="home-gallery">
    <x-public.section-heading id="home-gallery" icon="gallery" title="Galeri Kegiatan" />
    <div class="public-gallery-grid">@forelse ($albums as $album)<x-public.gallery-card :album="$album" :heading="3" />@empty<p class="public-empty-state">Belum ada album foto.</p>@endforelse</div>
    @if ($albums->isNotEmpty())<div class="public-more"><a class="btn btn-primary" href="{{ route('gallery.index') }}">Lihat semua foto</a></div>@endif
</section>
@endsection
