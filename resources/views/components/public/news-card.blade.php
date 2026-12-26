@props(['news', 'compact' => false, 'variant' => 'default', 'heading' => 3])
@php($level = $heading === 2 ? 2 : 3)
<article @class(['public-news-card', 'public-news-card--'.$variant])>
    <div class="public-news-card__media">
        @if ($news->thumbnail && Storage::disk('public')->exists($news->thumbnail))
            <img src="{{ Storage::disk('public')->url($news->thumbnail) }}" alt="" loading="lazy">
        @else
            <div class="public-media-empty" aria-hidden="true"><x-admin.icon name="news" /></div>
        @endif
    </div>
    <div class="public-news-card__body">
        <h{{ $level }} class="public-card-title"><a class="stretched-link" href="{{ route('news.show', $news->slug) }}">{{ $news->title }}</a></h{{ $level }}>
        @if (!$compact)<p class="public-card-text">{{ Str::limit($news->excerpt ?: $news->content, $variant === 'lead' ? 240 : 130) }}</p>@endif
        <p class="public-metadata public-meta-row">
            <span class="public-category">{{ $news->category->name }}</span>
            <x-admin.date-text :date="$news->published_at" />
            @if ($variant === 'lead')<span>{{ number_format($news->views, 0, ',', '.') }} dilihat</span>@endif
        </p>
    </div>
</article>
