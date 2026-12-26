@extends('layouts.public')
@section('title', 'Beranda — '.$siteSettings->get('site.name', config('app.name')))
@section('description', $siteSettings->get('site.tagline') ?: 'Informasi resmi, berita, agenda, dan publikasi desa.')
@section('content')
@include('public.home.hero')

<nav class="public-shortcuts" aria-label="Akses cepat">
    <div class="container public-shortcuts__list">
        @foreach ([
            ['documents.index', 'document', 'Berkas dan formulir', 'Unduh dokumen resmi desa'],
            ['announcements.index', 'announcement', 'Pengumuman', 'Pemberitahuan untuk warga'],
            ['agendas.index', 'calendar', 'Agenda', 'Jadwal kegiatan desa'],
            ['profile.officials', 'users', 'Perangkat desa', 'Siapa yang melayani Anda'],
        ] as [$route, $icon, $label, $hint])
            <a href="{{ route($route) }}"><x-admin.icon :name="$icon" /><span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span></a>
        @endforeach
    </div>
</nav>

<section class="container public-section" aria-labelledby="home-news">
    <x-public.section-heading id="home-news" title="Berita Terbaru" :url="route('news.index')" link-label="Semua berita" />
    @if ($newsItems->isEmpty())
        <p class="public-empty-state">Belum ada berita. Kabar kegiatan desa akan tampil di sini.</p>
    @else
        <div @class(['public-news-front', 'public-news-front--single' => $newsItems->count() === 1])>
            @foreach ($newsItems as $news)<x-public.news-card :news="$news" :variant="$loop->first ? 'lead' : 'row'" />@endforeach
        </div>
    @endif
</section>

<div class="public-board">
    <div class="container public-section public-board__columns">
        <section aria-labelledby="home-announcements">
            <x-public.section-heading id="home-announcements" title="Pengumuman" :url="route('announcements.index')" />
            <div class="public-notice-list">
                @forelse ($announcements as $item)<x-public.announcement-card :item="$item" :heading="3" compact />
                @empty<p class="public-empty-state">Tidak ada pengumuman yang sedang berlaku.</p>@endforelse
            </div>
        </section>
        <section aria-labelledby="home-agenda">
            <x-public.section-heading id="home-agenda" title="Agenda Mendatang" :url="route('agendas.index')" />
            <div class="public-agenda-list">
                @forelse ($agendas as $item)<x-public.agenda-card :item="$item" compact />
                @empty<p class="public-empty-state">Belum ada kegiatan yang dijadwalkan.</p>@endforelse
            </div>
        </section>
    </div>
</div>

@if ($villageHead || $siteSettings->get('village.head_welcome'))
<section class="container public-section" aria-labelledby="welcome-title">
    <div @class(['public-welcome', 'public-welcome--solo' => ! $villageHead])>
        @if ($villageHead)
        <div class="public-welcome__person">
            <x-public.portrait :official="$villageHead" />
            <p class="public-welcome__name">{{ $villageHead->name }}</p>
            <p class="public-metadata">{{ $villageHead->position }}</p>
        </div>
        @endif
        <div>
            <h2 id="welcome-title">Sambutan Kepala Desa</h2>
            @if ($text = $siteSettings->get('village.head_welcome'))<div class="public-plain-text public-welcome__text">{{ $text }}</div>@endif
            <a class="btn btn-outline-primary" href="{{ route('profile.officials') }}">Kenali perangkat desa</a>
        </div>
    </div>
</section>
@endif

<section class="public-rule-top" aria-labelledby="home-documents">
    <div class="container public-section">
        <x-public.section-heading id="home-documents" title="Berkas Publik" description="Formulir layanan, peraturan, dan laporan desa yang bisa diunduh siapa saja." :url="route('documents.index')" link-label="Semua berkas" />
        <div class="public-document-list">@forelse ($documents as $item)<x-public.document-item :item="$item" compact />@empty<p class="public-empty-state">Belum ada berkas yang dibagikan.</p>@endforelse</div>
    </div>
</section>

<section class="public-rule-top" aria-labelledby="home-gallery">
    <div class="container public-section">
        <x-public.section-heading id="home-gallery" title="Galeri Kegiatan" :url="route('gallery.index')" link-label="Semua album" />
        <div class="public-gallery-grid">@forelse ($albums as $album)<x-public.gallery-card :album="$album" :heading="3" />@empty<p class="public-empty-state">Belum ada album foto.</p>@endforelse</div>
    </div>
</section>
@endsection
