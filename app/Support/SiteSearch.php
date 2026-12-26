<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\News;
use App\Models\VillageOfficial;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class SiteSearch
{
    public const MIN_LENGTH = 2;

    /** Label and icon of each result group, in display order. */
    public const TYPES = [
        'berita' => ['Berita', 'news'],
        'pengumuman' => ['Pengumuman', 'announcement'],
        'agenda' => ['Agenda', 'calendar'],
        'berkas' => ['Berkas', 'document'],
        'galeri' => ['Galeri', 'gallery'],
        'perangkat' => ['Perangkat desa', 'users'],
    ];

    private const PAGES = [
        ['Visi, misi, dan sejarah desa', 'profile.index', 'profil desa visi misi sejarah peta lokasi batas wilayah luas penduduk'],
        ['Struktur organisasi (SOTK)', 'profile.organization', 'sotk struktur organisasi tata kerja bagan pemerintah desa'],
        ['Perangkat desa', 'profile.officials', 'perangkat aparat kepala desa sekretaris kaur kasi kadus pamong'],
        ['Kalender agenda desa', 'agendas.index', 'agenda kalender jadwal kegiatan acara'],
        ['Berkas dan formulir', 'documents.index', 'berkas formulir unduh surat keterangan dokumen layanan'],
        ['Pengumuman', 'announcements.index', 'pengumuman pemberitahuan informasi'],
        ['Galeri foto', 'gallery.index', 'galeri foto album dokumentasi'],
    ];

    public static function query(string $type, string $term): Builder
    {
        [$query, $columns] = match ($type) {
            'berita' => [News::published()->with('category:id,name')->orderByDesc('published_at'), ['title', 'excerpt', 'content']],
            'pengumuman' => [Announcement::published()->orderByDesc('published_at'), ['title', 'content']],
            'agenda' => [Agenda::published()->orderByDesc('start_at'), ['title', 'description', 'location']],
            'berkas' => [Document::published()->with('category:id,name')->orderByDesc('published_at'), ['title', 'description']],
            'galeri' => [GalleryAlbum::published()->orderByDesc('event_date'), ['title', 'description']],
            'perangkat' => [VillageOfficial::active()->orderBy('sort_order'), ['name', 'position']],
        };

        // "!" works as the escape character on both MySQL and SQLite.
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';

        return $query->orderByDesc('id')->where(function (Builder $query) use ($columns, $pattern): void {
            foreach ($columns as $column) {
                $query->orWhereRaw($column." LIKE ? ESCAPE '!'", [$pattern]);
            }
        });
    }

    /**
     * @return array{title: string, url: string, meta: string, text: string}
     */
    public static function result(string $type, Model $item, string $term): array
    {
        return match ($type) {
            'berita' => [
                'title' => $item->title,
                'url' => route('news.show', $item->slug),
                'meta' => $item->category->name.', '.IndonesianDate::format($item->published_at),
                'text' => self::excerpt($item->excerpt.' '.$item->content, $term),
            ],
            'pengumuman' => [
                'title' => $item->title,
                'url' => route('announcements.show', $item->slug),
                'meta' => 'Terbit '.IndonesianDate::format($item->published_at),
                'text' => self::excerpt($item->content, $term),
            ],
            'agenda' => [
                'title' => $item->title,
                'url' => route('agendas.show', $item->slug),
                'meta' => IndonesianDate::format($item->start_at, true).' WIB'.($item->location ? ', '.$item->location : ''),
                'text' => self::excerpt((string) $item->description, $term),
            ],
            'berkas' => [
                'title' => $item->title,
                'url' => route('documents.index', ['search' => $item->title]),
                'meta' => $item->category->name.', '.HumanFileSize::format($item->file_size),
                'text' => self::excerpt((string) $item->description, $term),
            ],
            'galeri' => [
                'title' => $item->title,
                'url' => route('gallery.show', $item->slug),
                'meta' => $item->event_date ? IndonesianDate::format($item->event_date) : 'Album foto',
                'text' => self::excerpt((string) $item->description, $term),
            ],
            'perangkat' => [
                'title' => $item->name,
                'url' => route('profile.officials'),
                'meta' => $item->position,
                'text' => '',
            ],
        };
    }

    /**
     * @return list<array{title: string, url: string}>
     */
    public static function pages(string $term): array
    {
        $words = preg_split('/\s+/', Str::lower($term), -1, PREG_SPLIT_NO_EMPTY);

        return collect(self::PAGES)
            ->filter(fn (array $page): bool => Str::containsAll(Str::lower($page[0].' '.$page[2]), $words))
            ->map(fn (array $page): array => ['title' => $page[0], 'url' => route($page[1])])
            ->values()->all();
    }

    private static function excerpt(string $text, string $term): string
    {
        $text = Str::squish($text);

        $excerpt = Str::excerpt($text, $term, ['radius' => 90]);

        // Drop the words cut in half at both ends.
        return $excerpt ? preg_replace(['/^\.{3}\S*\s/u', '/\s\S*\.{3}$/u'], ['… ', ' …'], $excerpt) : Str::limit($text, 180);
    }
}
