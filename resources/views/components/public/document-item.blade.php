@props(['item', 'compact' => false])
@php($level = $compact ? 3 : 2)
<article class="public-document-row">
    <span class="public-file-type">{{ strtoupper(pathinfo($item->original_filename, PATHINFO_EXTENSION)) ?: 'FILE' }}</span>
    <div class="public-document-row__body">
        <h{{ $level }} class="public-card-title">{{ $item->title }}</h{{ $level }}>
        @if (!$compact && $item->description)<p class="public-plain-text public-card-text">{{ $item->description }}</p>@endif
        <p class="public-metadata public-meta-row">
            <span>{{ $item->category->name }}</span>
            <x-admin.date-text :date="$item->published_at" />
            <span>{{ \App\Support\HumanFileSize::format($item->file_size) }}</span>
            <span>{{ number_format($item->download_count, 0, ',', '.') }} unduhan</span>
        </p>
    </div>
    <a class="btn btn-outline-primary" href="{{ route('documents.download', $item) }}">Unduh<span class="visually-hidden"> berkas: {{ $item->title }}</span></a>
</article>
