@extends('layouts.public')
@section('title', 'Agenda — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Agenda Desa" description="Jadwal kegiatan dan pertemuan desa. Semua waktu dalam WIB." />
<section class="public-board" id="kalender" aria-labelledby="calendar-title">
    <div class="container public-section">
        <x-public.section-heading id="calendar-title" icon="calendar" title="Kalender Kegiatan" />
        <div class="public-calendar-layout">
            <x-public.calendar :calendar="$calendar" />
            <aside class="public-calendar-list" id="agenda-bulan-ini" aria-labelledby="month-title">
                <h3 id="month-title">Kegiatan {{ $calendar->label() }}</h3>
                @if ($calendar->agendas->isEmpty())
                    <p class="public-empty-state">Tidak ada kegiatan di bulan ini.</p>
                @else
                <ul>
                    @foreach ($calendar->agendas as $item)
                    <li><a href="{{ route('agendas.show', $item->slug) }}">{{ $item->title }}</a><span class="public-metadata">{{ $item->start_at->locale('id')->translatedFormat('l, j F') }} pukul {{ $item->start_at->format('H.i') }}</span></li>
                    @endforeach
                </ul>
                @endif
                @unless ($calendar->month->isSameMonth(now()))<a class="btn btn-outline-primary" href="{{ route('agendas.index') }}#kalender">Kembali ke bulan ini</a>@endunless
            </aside>
        </div>
    </div>
</section>
<div class="container public-section public-agenda-sections">
@foreach (['Agenda Mendatang / Berlangsung' => $upcoming, 'Agenda Sebelumnya' => $past] as $heading => $items)
<section>
    <h2 class="public-list-title">{{ $heading }}</h2>
    <div class="public-agenda-list">
        @forelse ($items as $item)<x-public.agenda-card :item="$item" :past="$loop->parent->last" />
        @empty<p class="public-empty-state">{{ $loop->last ? 'Belum ada agenda yang selesai.' : 'Belum ada kegiatan yang dijadwalkan.' }}</p>@endforelse
    </div>
    <div class="public-pagination">{{ $items->links() }}</div>
</section>
@endforeach
</div>
@endsection
