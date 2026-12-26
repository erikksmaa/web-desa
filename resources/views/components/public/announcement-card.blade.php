@props(['item', 'heading' => 2, 'compact' => false])
@php($level = $heading === 3 ? 3 : 2)
<article class="public-notice">
    <h{{ $level }} class="public-card-title"><a href="{{ route('announcements.show', $item->slug) }}">{{ $item->title }}</a></h{{ $level }}>
    <p class="public-card-text">{{ Str::limit($item->content, $compact ? 110 : 220) }}</p>
    <p class="public-metadata public-meta-row">
        <span>Terbit <x-admin.date-text :date="$item->published_at" /></span>
        @if ($item->expires_at)<span class="public-expiry">Berlaku hingga {{ \App\Support\IndonesianDate::format($item->expires_at, true) }} WIB</span>@endif
        @if ($item->attachment_path)<span>Ada lampiran</span>@endif
    </p>
</article>
