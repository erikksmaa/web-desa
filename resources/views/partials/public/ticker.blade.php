@if ($tickerNews->isNotEmpty())
<section class="public-ticker" id="news-ticker" aria-label="Berita terbaru">
    <div class="container public-ticker__inner">
        <span class="public-ticker__label"><x-admin.icon name="news" />Berita terbaru</span>
        <div class="public-ticker__window">
            <div class="public-ticker__track" style="--ticker-duration: {{ max(24, (int) ($tickerNews->sum(fn ($news) => mb_strlen($news->title) + 18) / 7)) }}s">
                @foreach ([false, true] as $copy)
                <ul @if ($copy) aria-hidden="true" class="public-ticker__copy" @endif>
                    @foreach ($tickerNews as $news)<li><a href="{{ route('news.show', $news->slug) }}" @if ($copy) tabindex="-1" @endif><time datetime="{{ $news->published_at->toDateString() }}">{{ $news->published_at->locale('id')->translatedFormat('j M') }}</time>{{ $news->title }}</a></li>@endforeach
                </ul>
                @endforeach
            </div>
        </div>
        <x-public.slide-toggle target="news-ticker" subject="teks berjalan" />
    </div>
</section>
@endif
