@props(['item', 'past' => false, 'compact' => false])
<article @class(['public-agenda-card', 'public-agenda-card--past' => $past])>
    <div class="public-date-block" aria-hidden="true"><strong>{{ $item->start_at->format('j') }}</strong><span>{{ $item->start_at->translatedFormat('M Y') }}</span></div>
    <div class="public-agenda-card__body">
        <h3 class="public-card-title"><a href="{{ route('agendas.show', $item->slug) }}">{{ $item->title }}</a></h3>
        <p class="public-metadata"><x-admin.date-text :date="$item->start_at" time />@if ($item->end_at && !$compact) sampai @if ($item->end_at->isSameDay($item->start_at))<time datetime="{{ $item->end_at->toIso8601String() }}">{{ $item->end_at->format('H:i') }}</time>@else<x-admin.date-text :date="$item->end_at" time />@endif @endif WIB</p>
        @if ($item->location)<p class="public-metadata">{{ $item->location }}</p>@endif
        @if (!$compact && $item->description)<p class="public-card-text">{{ Str::limit($item->description, 180) }}</p>@endif
    </div>
</article>
