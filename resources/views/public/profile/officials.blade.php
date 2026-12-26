@extends('layouts.public')
@section('title', 'Perangkat Desa — '.$siteSettings->get('site.name', config('app.name')))
@section('description', 'Daftar perangkat dan kepala desa.')
@section('content')
<x-public.page-header title="Perangkat Desa" :description="'Orang-orang yang melayani warga '.$siteSettings->get('site.name', config('app.name')).'.'" />
@include('public.profile.nav')
<div class="container public-section">
    <div class="public-official-grid">
        @forelse ($officials as $official)
        <article @class(['public-official', 'public-official--head' => $official->is_village_head])>
            <x-public.portrait :official="$official" />
            <div>
                <h2>{{ $official->name }}</h2>
                <p class="public-official__position">{{ $official->position }}</p>
                @if ($official->is_village_head && strcasecmp($official->position, 'Kepala Desa') !== 0)<p class="public-official__position">Kepala Desa</p>@endif
                @if ($official->biography)<p class="public-plain-text public-card-text">{{ Str::limit($official->biography, 320) }}</p>@endif
            </div>
        </article>
        @empty
        <p class="public-empty-state">Informasi perangkat desa belum tersedia.</p>
        @endforelse
    </div>
    <div class="public-pagination">{{ $officials->links() }}</div>
</div>
@endsection
