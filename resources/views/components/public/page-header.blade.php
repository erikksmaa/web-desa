@props(['title', 'description' => null, 'photos' => []])
@php($urls = \App\Support\HeaderPhotos::urls($photos))
<header class="public-page-header">
    <div id="page-photos" class="carousel slide carousel-fade public-page-photos" data-bs-interval="false" @if (count($urls) > 1) data-slider @endif>
        <div class="carousel-inner" aria-hidden="true">
            @foreach ($urls as $url)<div @class(['carousel-item', 'active' => $loop->first])><img src="{{ $url }}" alt="" @unless ($loop->first) loading="lazy" @endunless></div>@endforeach
        </div>
    </div>
    <div class="container public-page-header__inner">
        <x-public.breadcrumb :items="[$title => null]" />
        <h1>{{ $title }}</h1>
        @if ($description)<p class="public-page-intro">{{ $description }}</p>@endif
        @if (count($urls) > 1)
        <div class="public-page-controls">
            <div class="carousel-indicators public-page-dots" data-slider-for="page-photos">
                @foreach ($urls as $url)<button type="button" data-bs-target="#page-photos" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Foto latar {{ $loop->iteration }}"><span class="public-slide-bar" aria-hidden="true"></span></button>@endforeach
            </div>
            <x-public.slide-toggle target="page-photos" subject="pergantian foto latar" />
        </div>
        @endif
    </div>
</header>
