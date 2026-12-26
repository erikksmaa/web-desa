@php
    $siteName = $siteSettings->get('site.name', config('app.name'));
    $multiple = $banners->count() > 1;
    $defaultSubtitle = $siteSettings->get('site.tagline') ?: 'Informasi, pelayanan, dan kabar desa untuk seluruh masyarakat.';
@endphp
<section class="public-hero" aria-label="Selamat datang">
@if ($banners->isNotEmpty())
    <h1 class="visually-hidden">Selamat datang di {{ $siteName }}</h1>
    <div id="village-hero" @class(['carousel slide carousel-fade' => $multiple]) @if ($multiple) data-bs-interval="false" role="region" aria-roledescription="carousel" aria-label="Banner informasi desa" @endif>
        <div @class(['carousel-inner' => $multiple])>
        @foreach ($banners as $banner)
            @php($hasImage = $banner->image_path && Storage::disk('public')->exists($banner->image_path))
            <article @class(['public-hero-slide', 'carousel-item' => $multiple, 'active' => $loop->first && $multiple]) @if ($multiple) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $banners->count() }}" @endif>
                <div class="public-hero-media">
                @if ($hasImage)
                    <img src="{{ Storage::disk('public')->url($banner->image_path) }}" alt="{{ $banner->title ?: 'Pemandangan '.$siteName }}" @if (!$loop->first) loading="lazy" @else fetchpriority="high" @endif>
                @else
                    <x-village-scene />
                @endif
                </div>
                @include('public.home.hull')
                <div class="container public-hero-copy">
                    <h2>{{ $banner->title ?: $siteName }}</h2>
                    <p>{{ $banner->subtitle ?: $defaultSubtitle }}</p>
                    @if ($banner->cta_label && \App\Support\SafeUrl::web($banner->cta_url))<a class="btn btn-sun" href="{{ $banner->cta_url }}">{{ $banner->cta_label }}</a>@endif
                </div>
            </article>
        @endforeach
        </div>
        @if ($multiple)
        <div class="public-hero-controls">
            <button type="button" data-bs-target="#village-hero" data-bs-slide="prev"><x-admin.icon name="chevron-left" /><span class="visually-hidden">Banner sebelumnya</span></button>
            <button type="button" data-bs-target="#village-hero" data-bs-slide="next"><x-admin.icon name="chevron-right" /><span class="visually-hidden">Banner berikutnya</span></button>
        </div>
        @endif
    </div>
@else
    <div class="public-hero-slide">
        <div class="public-hero-media"><x-village-scene /></div>
        @include('public.home.hull')
        <div class="container public-hero-copy">
            <h1>Selamat datang di {{ $siteName }}</h1>
            <p>{{ $defaultSubtitle }}</p>
            <div class="d-flex flex-wrap gap-3"><a class="btn btn-sun" href="{{ route('profile.index') }}">Kenali desa kami</a><a class="btn btn-outline-light" href="{{ route('news.index') }}">Baca berita desa</a></div>
        </div>
    </div>
@endif
</section>
