@props(['id', 'title', 'url' => null, 'linkLabel' => 'Lihat semua', 'description' => null])
<div class="public-section-heading">
    <div>
        <h2 id="{{ $id }}">{{ $title }}</h2>
        @if ($description)<p>{{ $description }}</p>@endif
    </div>
    @if ($url)<a href="{{ $url }}" class="public-text-link">{{ $linkLabel }}<span class="visually-hidden"> {{ strtolower($title) }}</span></a>@endif
</div>
