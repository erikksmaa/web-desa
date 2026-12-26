@extends('layouts.public')
@section('title', 'Profil Desa — '.$siteSettings->get('site.name', config('app.name')))
@section('description', 'Visi, misi, dan sejarah desa.')
@section('content')
<x-public.page-header title="Profil Desa" :description="$siteSettings->get('site.tagline') ?: 'Arah pembangunan, sejarah, dan pemerintahan desa.'" />
@include('public.profile.nav')

<section class="container public-section public-direction" aria-label="Arah pembangunan desa">
    <div id="visi">
        <h2>Visi</h2>
        @if ($text = $siteSettings->get('village.vision'))<div class="public-plain-text public-vision-text">{{ $text }}</div>@else<p class="public-empty-state">Informasi visi belum tersedia.</p>@endif
    </div>
    <div id="misi">
        <h2>Misi</h2>
        @if ($text = $siteSettings->get('village.mission'))<div class="public-plain-text public-reading-text">{{ $text }}</div>@else<p class="public-empty-state">Informasi misi belum tersedia.</p>@endif
    </div>
</section>

<section class="public-board" id="sejarah" aria-labelledby="history-title">
    <div class="container public-section public-history">
        <h2 id="history-title">Sejarah Desa</h2>
        @if ($text = $siteSettings->get('village.history'))<div class="public-plain-text public-reading-text">{{ $text }}</div>@else<p class="public-empty-state">Informasi sejarah desa belum tersedia.</p>@endif
    </div>
</section>
@endsection
