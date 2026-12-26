@props(['news', 'variant' => 'default', 'heading' => 3])
@php($level = $heading === 2 ? 2 : 3)
<article @class(['public-news-card', 'public-news-card--'.$variant])>
    <div class="public-news-card__media">
        @if ($news->thumbnail && Storage::disk('public')->exists($news->thumbnail))
            <img src="{{ Storage::disk('public')->url($news->thumbnail) }}" alt="" loading="lazy">
        @else
            <div class="public-media-empty" aria-hidden="true"><x-admin.icon name="news" /></div>
        @endif
        @if ($variant !== 'mini')<span class="public-badge">{{ $news->category->name }}</span>@endif
    </div>
    <div class="public-news-card__body">
        <h{{ $level }} class="public-card-title"><a class="stretched-link" href="{{ route('news.show', $news->slug) }}">{{ $news->title }}</a></h{{ $level }}>
        <p class="public-metadata public-meta-row">
            <span><x-admin.icon name="calendar" /><x-admin.date-text :date="$news->published_at" /></span>
            <span><x-admin.icon name="eye" />{{ number_format($news->views, 0, ',', '.') }} dilihat</span>
        </p>
        @if ($variant !== 'mini')
            <p class="public-card-text">{{ Str::limit($news->excerpt ?: $news->content, $variant === 'headline' ? 260 : 120) }}</p>
            <span class="public-card-more" aria-hidden="true">Baca selengkapnya</span>
        @endif
    </div>
</article>
