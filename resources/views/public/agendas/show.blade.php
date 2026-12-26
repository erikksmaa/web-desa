@extends('layouts.public')
@section('title', $agenda->title.' — '.$siteSettings->get('site.name', config('app.name')))
@section('description', \Illuminate\Support\Str::limit($agenda->description,155))
@section('content')
<div class="container public-reading public-reading--solo"><article class="public-paper">
    <x-public.breadcrumb :items="['Agenda' => route('agendas.index'), 'Detail' => null]" />
    <h1>{{ $agenda->title }}</h1>
    <dl class="public-event-details">
        <div><dt>Mulai</dt><dd>{{ \App\Support\IndonesianDate::format($agenda->start_at, true) }} WIB</dd></div>
        @if ($agenda->end_at)<div><dt>Selesai</dt><dd>{{ \App\Support\IndonesianDate::format($agenda->end_at, true) }} WIB</dd></div>@endif
        @if ($agenda->location)<div><dt>Lokasi</dt><dd>{{ $agenda->location }}</dd></div>@endif
    </dl>
    <div class="public-plain-text public-reading-text">{{ $agenda->description }}</div>
</article></div>
@endsection
