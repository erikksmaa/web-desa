@props(['label', 'total', 'published', 'draft', 'publishedLabel' => 'Terbit', 'draftLabel' => 'Draf', 'url' => null])

<div {{ $attributes->class(['admin-stat']) }}>
    <p class="admin-stat__label">@if ($url)<a class="stretched-link" href="{{ $url }}">{{ $label }}</a>@else{{ $label }}@endif</p>
    <p class="admin-stat__value">{{ number_format($total, 0, ',', '.') }}</p>
    <p class="admin-stat__details">
        <span>{{ number_format($published, 0, ',', '.') }} {{ strtolower($publishedLabel) }}</span>
        <span @class(['admin-stat__draft' => $draft > 0])>{{ number_format($draft, 0, ',', '.') }} {{ strtolower($draftLabel) }}</span>
    </p>
</div>
