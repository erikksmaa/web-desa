@extends('layouts.public')
@section('title', 'Kredit foto — '.$siteSettings->get('site.name', config('app.name')))
@section('content')
<x-public.page-header title="Kredit Foto" description="Sumber foto contoh yang dipakai selama website belum memuat foto milik desa." />
<div class="container public-section">
    <p class="public-reading-text">Foto berikut berlisensi <a href="https://creativecommons.org/licenses/by/2.0/">Creative Commons Attribution 2.0</a> dan telah diperkecil atau dipotong. Foto ini hanya ilustrasi dan tidak diambil di desa ini.</p>
    <ul class="public-credits">
        @foreach ($credits as $credit)<li><strong>{{ $credit['use'] }}</strong><br><a href="{{ $credit['url'] }}">{{ $credit['title'] }}</a> oleh {{ $credit['author'] }}</li>@endforeach
    </ul>
</div>
@endsection
