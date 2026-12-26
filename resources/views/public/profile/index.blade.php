@extends('layouts.public')
@section('title', 'Profil Desa — '.$siteSettings->get('site.name', config('app.name')))
@section('description', 'Visi, misi, dan sejarah desa.')
@section('content')
<x-public.page-header title="Profil Desa" :description="$siteSettings->get('site.tagline') ?: 'Arah pembangunan, sejarah, dan pemerintahan desa.'" />
@include('public.profile.nav')

<section class="container public-section public-direction" aria-label="Arah pembangunan desa">
    <div id="visi" class="public-vision">
        <h2>Visi</h2>
        @if ($text = $siteSettings->get('village.vision'))<div class="public-plain-text public-vision-text">{{ $text }}</div>@else<p>Informasi visi belum tersedia.</p>@endif
    </div>
    <div id="misi" class="public-paper">
        <h2>Misi</h2>
        @if ($text = $siteSettings->get('village.mission'))<ul class="public-mission-text">@foreach (array_filter(array_map(trim(...), explode("\n", $text))) as $line)<li>{{ $line }}</li>@endforeach</ul>@else<p class="public-empty-state">Informasi misi belum tersedia.</p>@endif
    </div>
</section>

<section class="public-board" id="sejarah" aria-labelledby="history-title">
    <div class="container public-section public-history">
        <x-public.section-heading id="history-title" title="Sejarah Desa" />
        @if ($text = $siteSettings->get('village.history'))<div class="public-plain-text public-reading-text">{{ $text }}</div>@else<p class="public-empty-state">Informasi sejarah desa belum tersedia.</p>@endif
    </div>
</section>

@php
    $borders = array_filter(['Utara' => $siteSettings->get('village.border_north'), 'Timur' => $siteSettings->get('village.border_east'), 'Selatan' => $siteSettings->get('village.border_south'), 'Barat' => $siteSettings->get('village.border_west')]);
    $figures = array_filter(['Luas desa' => $siteSettings->get('village.area'), 'Jumlah penduduk' => $siteSettings->get('village.population'), 'Jumlah keluarga' => $siteSettings->get('village.families'), 'Pembagian wilayah' => $siteSettings->get('village.hamlets')]);
    $map = $siteSettings->get('map.embed_url');
    $map = \App\Support\SafeUrl::map($map) ? $map : null;
@endphp
@if ($borders || $figures || $map)
<section class="container public-section" id="lokasi" aria-labelledby="location-title">
    <x-public.section-heading id="location-title" icon="map" title="Peta Lokasi" />
    <div @class(['public-location', 'public-location--solo' => ! $map || ! ($borders || $figures)])>
        @if ($borders || $figures)
        <div class="public-paper">
            @if ($figures)<dl class="public-figures">@foreach ($figures as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>@endif
            @if ($borders)<h3>Batas desa</h3><dl class="public-borders">@foreach ($borders as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>@endif
        </div>
        @endif
        @if ($map)<iframe class="public-map" src="{{ $map }}" title="Peta lokasi {{ $siteSettings->get('site.name', config('app.name')) }}" loading="lazy" referrerpolicy="no-referrer" sandbox="allow-scripts allow-same-origin allow-popups" allowfullscreen></iframe>@endif
    </div>
</section>
@endif
@endsection
