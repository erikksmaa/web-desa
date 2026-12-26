@php
    $siteName = $siteSettings->get('site.name', config('app.name'));
    $defaultSubtitle = $siteSettings->get('site.tagline') ?: 'Informasi, pelayanan, dan kabar desa untuk seluruh masyarakat.';
    $slides = $banners->map(fn ($banner) => [
        'title' => $banner->title ?: $siteName,
        'subtitle' => $banner->subtitle ?: $defaultSubtitle,
        'image' => $banner->image_path && Storage::disk('public')->exists($banner->image_path) ? Storage::disk('public')->url($banner->image_path) : null,
        'label' => $banner->cta_label && \App\Support\SafeUrl::web($banner->cta_url) ? $banner->cta_label : null,
        'url' => $banner->cta_url,
    ]);
    // Slide bawaan, dipakai selama belum ada banner aktif di panel admin.
    if ($slides->isEmpty()) {
        $slides = collect([
            ['Selamat datang di '.$siteName, $defaultSubtitle, 'hero-desa.jpg', 'Kenali desa kami', route('profile.index')],
            ['Kabar desa, langsung dari balai desa', 'Baca berita kegiatan, pembangunan, dan pelayanan untuk warga.', 'sawah-desa.jpg', 'Baca berita desa', route('news.index')],
            ['Ikuti kegiatan warga', 'Lihat jadwal musyawarah, posyandu, dan kerja bakti di kalender desa.', 'header-desa.jpg', 'Buka kalender agenda', route('agendas.index')],
        ])->map(fn ($slide) => ['title' => $slide[0], 'subtitle' => $slide[1], 'image' => Vite::asset('resources/images/'.$slide[2]), 'label' => $slide[3], 'url' => $slide[4]]);
    }
    $multiple = $slides->count() > 1;
@endphp
<section class="public-hero" aria-label="Selamat datang">
    <h1 class="visually-hidden">Selamat datang di {{ $siteName }}</h1>
    <div id="village-hero" @class(['carousel slide carousel-fade' => $multiple]) @if ($multiple) data-slider data-bs-interval="false" role="region" aria-roledescription="carousel" aria-label="Sorotan desa" @endif>
        <div @class(['carousel-inner' => $multiple])>
        @foreach ($slides as $slide)
            <article @class(['public-hero-slide', 'carousel-item' => $multiple, 'active' => $loop->first && $multiple]) @if ($multiple) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $slides->count() }}" @endif>
                @if ($slide['image'])<img class="public-hero-image" src="{{ $slide['image'] }}" alt="" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>@endif
                <div class="container public-hero-copy">
                    <h2>{{ $slide['title'] }}</h2>
                    <p>{{ $slide['subtitle'] }}</p>
                    @if ($slide['label'])<a class="btn btn-amber" href="{{ $slide['url'] }}">{{ $slide['label'] }}</a>@endif
                </div>
            </article>
        @endforeach
        </div>
        @if ($multiple)
        <div class="container public-hero-controls">
            <div class="carousel-indicators public-hero-tabs">
                @foreach ($slides as $slide)<button type="button" data-bs-target="#village-hero" data-bs-slide-to="{{ $loop->index }}" @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif><span class="public-slide-bar" aria-hidden="true"></span><span class="public-hero-tabs__label">{{ $slide['title'] }}</span></button>@endforeach
            </div>
            <div class="public-hero-buttons">
                <x-public.slide-toggle target="village-hero" subject="pergantian gambar" />
                <button class="public-motion-toggle" type="button" data-bs-target="#village-hero" data-bs-slide="prev"><x-admin.icon name="chevron-left" /><span class="visually-hidden">Gambar sebelumnya</span></button>
                <button class="public-motion-toggle" type="button" data-bs-target="#village-hero" data-bs-slide="next"><x-admin.icon name="chevron-right" /><span class="visually-hidden">Gambar berikutnya</span></button>
            </div>
        </div>
        @endif
    </div>
</section>
