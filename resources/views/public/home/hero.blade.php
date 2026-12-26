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
            <article @class(['public-hero-slide', 'carousel-item' => $multiple, 'active' => $loop->first && $multiple]) @if ($multiple) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $banners->count() }}" @endif>
                @if ($banner->image_path && Storage::disk('public')->exists($banner->image_path))
                    <img class="public-hero-image" src="{{ Storage::disk('public')->url($banner->image_path) }}" alt="{{ $banner->title ?: 'Pemandangan '.$siteName }}" @if (!$loop->first) loading="lazy" @else fetchpriority="high" @endif>
                @endif
                <div class="container public-hero-copy">
                    <h2>{{ $banner->title ?: $siteName }}</h2>
                    <p>{{ $banner->subtitle ?: $defaultSubtitle }}</p>
                    @if ($banner->cta_label && \App\Support\SafeUrl::web($banner->cta_url))<a class="btn btn-amber" href="{{ $banner->cta_url }}">{{ $banner->cta_label }}</a>@endif
                </div>
            </article>
        @endforeach
        </div>
        @if ($multiple)
        <button class="public-hero-arrow public-hero-arrow--prev" type="button" data-bs-target="#village-hero" data-bs-slide="prev"><x-admin.icon name="chevron-left" /><span class="visually-hidden">Banner sebelumnya</span></button>
        <button class="public-hero-arrow public-hero-arrow--next" type="button" data-bs-target="#village-hero" data-bs-slide="next"><x-admin.icon name="chevron-right" /><span class="visually-hidden">Banner berikutnya</span></button>
        <div class="carousel-indicators public-hero-dots">
            @foreach ($banners as $banner)<button type="button" data-bs-target="#village-hero" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif aria-label="Banner {{ $loop->iteration }}"></button>@endforeach
        </div>
        @endif
    </div>
@else
    <div class="public-hero-slide">
        <div class="container public-hero-copy">
            <h1>Selamat datang di {{ $siteName }}</h1>
            <p>{{ $defaultSubtitle }}</p>
            <div class="public-hero-actions"><a class="btn btn-amber" href="{{ route('profile.index') }}">Kenali desa kami</a><a class="btn btn-outline-light" href="{{ route('news.index') }}">Baca berita desa</a></div>
        </div>
    </div>
@endif
</section>
