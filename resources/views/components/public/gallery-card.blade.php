@props(['album', 'heading' => 2])
@php($level = $heading === 3 ? 3 : 2)
<article class="public-gallery-card">
    @if ($cover = $album->coverUrl())<img class="public-gallery-card__image" src="{{ $cover }}" alt="" loading="lazy">
    @else<div class="public-gallery-card__image public-media-empty" aria-hidden="true"><x-admin.icon name="gallery" /></div>@endif
    <div class="public-gallery-card__body">
        <h{{ $level }} class="public-card-title"><a class="stretched-link" href="{{ route('gallery.show', $album->slug) }}">{{ $album->title }}</a></h{{ $level }}>
        <p class="public-metadata public-meta-row">
            <span>{{ $album->photos_count }} foto</span>
            @if ($album->event_date)<x-admin.date-text :date="$album->event_date" />@endif
        </p>
    </div>
</article>
