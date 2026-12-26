@extends('layouts.public')
@section('title', 'Agenda — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Agenda Desa" description="Jadwal kegiatan dan pertemuan desa. Semua waktu dalam WIB." />
<div class="container public-section">
@foreach (['Agenda Mendatang / Berlangsung' => $upcoming, 'Agenda Sebelumnya' => $past] as $heading => $items)
<section @class(['public-past-agendas' => $loop->last])>
    <h2 class="public-list-title">{{ $heading }}</h2>
    <div class="public-agenda-list public-agenda-list--wide">
        @forelse ($items as $item)<x-public.agenda-card :item="$item" :past="$loop->parent->last" />
        @empty<p class="public-empty-state">{{ $loop->last ? 'Belum ada agenda yang selesai.' : 'Belum ada kegiatan yang dijadwalkan.' }}</p>@endforelse
    </div>
    <div class="public-pagination">{{ $items->links() }}</div>
</section>
@endforeach
</div>
@endsection
