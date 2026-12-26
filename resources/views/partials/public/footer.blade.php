@php
    $siteName = $siteSettings->get('site.name', config('app.name'));
    $address = $siteSettings->get('village.address');
    $phone = $siteSettings->get('village.phone');
    $email = $siteSettings->get('village.email');
    $hours = $siteSettings->get('village.office_hours');
@endphp
<footer class="public-footer">
    <div class="container public-footer__main">
        <div class="public-footer__brand">
            <div class="public-footer-brand">
                @if ($logo = $siteSettings->image('site.logo'))<img class="public-footer-logo" src="{{ $logo }}" alt="">@else<x-village-logo class="public-footer-wordmark" />@endif
                <h2>{{ $siteName }}</h2>
            </div>
            <p class="public-plain-text public-footer-description">{{ $siteSettings->get('footer.description') ?: ($siteSettings->get('site.tagline') ?: 'Informasi, pelayanan, dan kabar desa untuk seluruh masyarakat.') }}</p>
            <ul class="public-social-links">
                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $key => $label)
                @if (\App\Support\SafeUrl::web($url = $siteSettings->get('social.'.$key)))<li><a href="{{ $url }}"><x-admin.icon :name="$key" />{{ $label }}</a></li>@endif
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="public-footer-heading">Jelajahi</h2>
            <ul class="public-footer-links">
                @foreach (['home' => 'Beranda', 'profile.index' => 'Profil Desa', 'profile.organization' => 'Struktur Organisasi', 'profile.officials' => 'Perangkat Desa', 'gallery.index' => 'Galeri'] as $route => $label)<li><a href="{{ route($route) }}">{{ $label }}</a></li>@endforeach
            </ul>
        </div>
        <div>
            <h2 class="public-footer-heading">Informasi</h2>
            <ul class="public-footer-links">
                @foreach (['news.index' => 'Berita', 'announcements.index' => 'Pengumuman', 'agendas.index' => 'Kalender Agenda', 'documents.index' => 'Berkas Publik', 'search' => 'Pencarian'] as $route => $label)<li><a href="{{ route($route) }}">{{ $label }}</a></li>@endforeach
            </ul>
        </div>
        @if ($address || $phone || $email || $hours)
        <div class="public-footer__contact">
            @if ($address || $phone || $email)
            <h2 class="public-footer-heading">Kontak Desa</h2>
            <div class="public-footer-contact">
                @if ($address)<p><x-admin.icon name="pin" /><span class="public-plain-text">{{ $address }}</span></p>@endif
                @if ($phone)<p><x-admin.icon name="phone" />{{ $phone }}</p>@endif
                @if ($email)<p><x-admin.icon name="mail" />@if (filter_var($email, FILTER_VALIDATE_EMAIL))<a href="mailto:{{ $email }}">{{ $email }}</a>@else{{ $email }}@endif</p>@endif
            </div>
            @endif
            @if ($hours)
            <h2 class="public-footer-heading public-footer-heading--next">Jam Pelayanan</h2>
            <div class="public-footer-contact"><p><x-admin.icon name="clock" /><span class="public-plain-text">{{ $hours }}</span></p></div>
            @endif
        </div>
        @endif
    </div>
    @if ($visitorStats)
    <div class="container" data-footer-visitors>
        <div class="public-footer-stats">
            <h2 class="public-footer-heading">Pengunjung website</h2>
            <dl>
                @foreach (['Sedang online' => 'online', 'Hari ini' => 'today', 'Kemarin' => 'yesterday', 'Bulan ini' => 'month', 'Total' => 'total'] as $label => $key)
                <div><dd>{{ number_format($visitorStats[$key], 0, ',', '.') }}</dd><dt>{{ $label }}</dt></div>
                @endforeach
            </dl>
        </div>
    </div>
    @endif
    <div class="public-footer-bottom"><div class="container">
        <p>&copy; {{ date('Y') }} Pemerintah {{ $siteName }}</p>
        @if ($siteSettings->get(\App\Support\SiteSettings::DEMO_CREDITS))<a href="{{ route('photo-credits') }}">Kredit foto</a>@endif
    </div></div>
</footer>
