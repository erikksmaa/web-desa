<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Setting;
use App\Models\VillageOfficial;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Installs and removes the sample content in database/demo.
 *
 * Every created row, changed setting and hidden placeholder is listed in one manifest, so removal touches
 * nothing else. Sample rows that an administrator has edited are treated as theirs and kept.
 */
final class DemoContent
{
    private const MANIFEST = 'demo.manifest';

    private const DIRECTORY = 'demo';

    /** Values written by SettingSeeder that count as "not filled in yet". */
    private const PLACEHOLDER_SETTINGS = ['site.name' => 'Website Desa', 'site.tagline' => 'Website informasi desa'];

    /** @var array{records: array<class-string, list<int>>, hidden: list<array{class-string, int, string, mixed, mixed}>, settings: array<string, array{exists: bool, previous: ?string, value: string}>} */
    private array $manifest = ['records' => [], 'hidden' => [], 'settings' => []];

    /** @var array<string, string> */
    private array $credits = [];

    public function isInstalled(): bool
    {
        return Setting::where('key', self::MANIFEST)->exists();
    }

    /**
     * @return array{created: int, hidden: int}
     */
    public function install(): array
    {
        if ($this->isInstalled()) {
            throw new DomainException('Data contoh sudah terpasang.');
        }

        $content = require database_path('demo/content.php');
        try {
            DB::transaction(function () use ($content): void {
                $this->hideSeederPlaceholders();
                $this->createSettings($content['settings']);
                $this->createBanners($content['banners']);
                $this->createOfficials($content['officials']);
                $this->createNews($content['news_categories'], $content['news']);
                $this->createAnnouncements($content['announcements']);
                $this->createAgendas($content['agendas']);
                $this->createDocuments($content['document_categories'], $content['documents']);
                $this->createAlbums($content['albums']);
                $this->storeJson(self::MANIFEST, $this->manifest);
                $this->storeJson(SiteSettings::DEMO_CREDITS, $this->creditList());
            });
        } catch (Throwable $exception) {
            $this->deleteDirectories();
            throw $exception;
        }

        return ['created' => array_sum(array_map(count(...), $this->manifest['records'])), 'hidden' => count($this->manifest['hidden'])];
    }

    /**
     * @return array{deleted: int, kept: list<string>}
     */
    public function remove(): array
    {
        $manifest = json_decode(Setting::where('key', self::MANIFEST)->value('value') ?? '', true);
        if (! $manifest) {
            throw new DomainException('Data contoh belum terpasang.');
        }

        $deleted = 0;
        $kept = [];
        $files = ['public' => [], 'local' => []];
        DB::transaction(function () use ($manifest, &$deleted, &$kept, &$files): void {
            // Categories go last, once the content that refers to them is gone.
            $isCategory = fn (string $class): bool => in_array($class, [NewsCategory::class, DocumentCategory::class], true);
            $records = collect($manifest['records'])->sortBy(fn (array $ids, string $class): bool => $isCategory($class));
            foreach ($records as $class => $ids) {
                foreach ($this->query($class)->findMany($ids) as $record) {
                    if ($this->belongsToAdministrator($record)) {
                        $kept[] = $record->title ?? $record->name;

                        continue;
                    }
                    foreach ($this->files($record) as [$disk, $path]) {
                        $files[$disk][] = $path;
                    }
                    in_array(SoftDeletes::class, class_uses_recursive($record), true) ? $record->forceDelete() : $record->delete();
                    $deleted++;
                }
            }
            foreach ($manifest['hidden'] as [$class, $id, $column, $before, $after]) {
                $class::withoutTimestamps(fn () => $class::whereKey($id)->where($column, $after)->update([$column => $before]));
            }
            foreach ($manifest['settings'] as $key => $change) {
                $setting = Setting::where('key', $key)->where('value', $change['value']);
                $change['exists'] ? $setting->update(['value' => $change['previous']]) : $setting->delete();
            }
            Setting::where('key', self::MANIFEST)->delete();
            // The credits stay while a kept record may still show one of the sample photos.
            if (! $kept) {
                Setting::where('key', SiteSettings::DEMO_CREDITS)->delete();
            }
        });

        if ($kept) {
            FileUploads::remove('public', $files['public']);
            FileUploads::remove('local', $files['local']);
        } else {
            $this->deleteDirectories();
        }

        return compact('deleted', 'kept');
    }

    private function belongsToAdministrator(Model $record): bool
    {
        return match (true) {
            $record instanceof NewsCategory => News::withTrashed()->where('news_category_id', $record->id)->exists(),
            $record instanceof DocumentCategory => Document::withTrashed()->where('document_category_id', $record->id)->exists(),
            $record instanceof GalleryAlbum && $record->photos()->where('image_path', 'not like', self::DIRECTORY.'/%')->exists() => true,
            default => ! $record->updated_at->equalTo($record->created_at),
        };
    }

    /**
     * @return list<array{string, string}>
     */
    private function files(Model $record): array
    {
        $files = match (true) {
            $record instanceof News => [['public', $record->thumbnail]],
            $record instanceof Banner => [['public', $record->image_path]],
            $record instanceof VillageOfficial => [['public', $record->photo_path]],
            $record instanceof Document => [['local', $record->file_path]],
            $record instanceof GalleryAlbum => $record->photos()->get()->map(fn (GalleryPhoto $photo): array => ['public', $photo->image_path])->all(),
            default => [],
        };

        return array_values(array_filter($files, fn (array $file): bool => str_starts_with((string) $file[1], self::DIRECTORY.'/')));
    }

    /**
     * Hides the "(Contoh)" rows of the development seeders, unless a real file was uploaded to them.
     */
    private function hideSeederPlaceholders(): void
    {
        $placeholders = [
            [News::query()->whereNull('thumbnail')->where('content', 'like', 'Data fiktif untuk pengembangan%'), 'title', 'status', News::STATUS_DRAFT],
            [Announcement::query()->whereNull('attachment_path')->where('content', 'like', 'Pengumuman fiktif untuk pengembangan%'), 'title', 'status', Announcement::STATUS_DRAFT],
            [Agenda::query()->where('description', 'like', 'Agenda fiktif untuk pengembangan%'), 'title', 'status', Agenda::STATUS_DRAFT],
            [Document::query()->whereNull('file_size')->where('description', 'like', 'Placeholder pengembangan%'), 'title', 'status', Document::STATUS_DRAFT],
            [VillageOfficial::query()->whereNull('photo_path')->where('biography', 'like', 'Profil fiktif untuk pengembangan%'), 'name', 'is_active', false],
        ];

        foreach ($placeholders as [$query, $name, $column, $hidden]) {
            foreach ($query->where($name, 'like', '%Contoh%')->where($column, '!=', $hidden)->get() as $record) {
                $this->manifest['hidden'][] = [$record::class, $record->id, $column, $record->getAttribute($column), $hidden];
                $record::withoutTimestamps(fn () => $record->update([$column => $hidden]));
            }
        }
    }

    private function createSettings(array $settings): void
    {
        $fields = collect(SiteSettings::FIELDS)->keyBy(0);
        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if (filled($setting?->value) && $setting->value !== (self::PLACEHOLDER_SETTINGS[$key] ?? null)) {
                continue;
            }
            $this->manifest['settings'][$key] = ['exists' => $setting !== null, 'previous' => $setting?->value, 'value' => $value];
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => $fields[$key][1], 'group' => $fields[$key][2]]);
        }
    }

    private function createBanners(array $banners): void
    {
        foreach ($banners as $index => $banner) {
            $this->create(Banner::class, [
                'title' => $banner['title'],
                'subtitle' => $banner['subtitle'],
                'image_path' => $this->image($banner['image'], 'banners/'.($index + 1), 'Slider beranda'),
                'cta_label' => $banner['cta'][0],
                'cta_url' => route($banner['cta'][1]),
                'is_active' => true,
                'sort_order' => 0,
            ]);
        }
    }

    private function createOfficials(array $officials): void
    {
        $hasHead = VillageOfficial::active()->where('is_village_head', true)->exists();
        foreach ($officials as $index => [$name, $position, $biography]) {
            if ($index === 0 && $hasHead) {
                continue;
            }
            $this->create(VillageOfficial::class, [
                'name' => $name,
                'position' => $position,
                'biography' => $biography,
                'photo_path' => $this->image('perangkat-'.($index + 1), 'officials/'.($index + 1)),
                'is_village_head' => $index === 0,
                'is_active' => true,
                'sort_order' => $index,
            ]);
        }
    }

    private function createNews(array $categories, array $items): void
    {
        $categoryIds = $this->categories(NewsCategory::class, $categories);
        foreach ($items as $index => $item) {
            $this->create(News::class, [
                'news_category_id' => $categoryIds[$item['category']],
                'title' => $item['title'],
                'slug' => UniqueSlug::generate($this->query(News::class), $item['title']),
                'excerpt' => $item['excerpt'],
                'content' => $item['content'],
                'thumbnail' => $this->image($item['image'], 'news/'.($index + 1), 'Berita: '.$item['title']),
                'status' => News::STATUS_PUBLISHED,
                'published_at' => $this->publishedAt($item['days']),
                'views' => $item['views'],
            ]);
        }
    }

    private function createAnnouncements(array $items): void
    {
        foreach ($items as $item) {
            $this->create(Announcement::class, [
                'title' => $item['title'],
                'slug' => UniqueSlug::generate($this->query(Announcement::class), $item['title']),
                'content' => $item['content'],
                'status' => Announcement::STATUS_PUBLISHED,
                'published_at' => $this->publishedAt($item['days']),
                'expires_at' => $item['expires'] ? now()->addDays($item['expires'])->setTime(23, 59) : null,
            ]);
        }
    }

    private function createAgendas(array $items): void
    {
        foreach ($items as $item) {
            $day = now()->startOfWeek(CarbonInterface::MONDAY)->addWeeks($item['week'])->addDays($item['day']);
            $this->create(Agenda::class, [
                'title' => $item['title'],
                'slug' => UniqueSlug::generate($this->query(Agenda::class), $item['title']),
                'description' => $item['description'],
                'location' => $item['location'],
                'start_at' => $day->copy()->setTimeFromTimeString($item['start']),
                'end_at' => $day->copy()->addDays($item['days'] ?? 0)->setTimeFromTimeString($item['end']),
                'status' => Agenda::STATUS_PUBLISHED,
            ]);
        }
    }

    private function createDocuments(array $categories, array $items): void
    {
        $categoryIds = $this->categories(DocumentCategory::class, $categories);
        foreach ($items as $item) {
            $filename = $item['file'].'.pdf';
            $path = self::DIRECTORY.'/documents/'.$filename;
            $contents = $this->read(database_path('demo/files/'.$filename));
            Storage::disk('local')->put($path, $contents);
            $this->create(Document::class, [
                'document_category_id' => $categoryIds[$item['category']],
                'title' => $item['title'],
                'description' => $item['description'],
                'file_path' => $path,
                'original_filename' => $filename,
                'mime_type' => 'application/pdf',
                'file_size' => strlen($contents),
                'status' => Document::STATUS_PUBLISHED,
                'published_at' => $this->publishedAt($item['days']),
                'download_count' => $item['downloads'],
            ]);
        }
    }

    private function createAlbums(array $albums): void
    {
        foreach ($albums as $index => $item) {
            $album = $this->create(GalleryAlbum::class, [
                'title' => $item['title'],
                'slug' => UniqueSlug::generate($this->query(GalleryAlbum::class), $item['title']),
                'description' => $item['description'],
                'event_date' => now()->subDays($item['days'])->toDateString(),
                'status' => GalleryAlbum::STATUS_PUBLISHED,
                'sort_order' => $index,
            ]);
            foreach (array_keys($item['photos']) as $order => $name) {
                $album->photos()->create([
                    'image_path' => $this->image($name, 'gallery/'.($index + 1).'-'.($order + 1), 'Galeri: '.$item['title']),
                    'caption' => $item['photos'][$name],
                    'alt_text' => $item['photos'][$name],
                    'sort_order' => $order,
                ]);
            }
        }
    }

    /**
     * @param  class-string<NewsCategory|DocumentCategory>  $class
     * @return array<string, int>
     */
    private function categories(string $class, array $names): array
    {
        $ids = [];
        foreach ($names as $order => $name) {
            $category = $class::where('slug', Str::slug($name))->first()
                ?? $this->create($class, ['name' => $name, 'slug' => Str::slug($name), 'is_active' => true, 'sort_order' => $order]);
            $ids[$name] = $category->id;
        }

        return $ids;
    }

    /**
     * @param  class-string<Model>  $class
     */
    private function create(string $class, array $attributes): Model
    {
        $record = $class::create($attributes);
        $this->manifest['records'][$class][] = $record->id;

        return $record;
    }

    /**
     * Copies one sample image. Each record gets its own copy because replacing a photo deletes the old file.
     */
    private function image(string $source, string $target, ?string $creditedUse = null): string
    {
        $isAsset = str_contains($source, '/');
        $path = self::DIRECTORY.'/'.$target.'.jpg';
        Storage::disk('public')->put($path, $this->read($isAsset ? base_path($source) : database_path('demo/images/'.$source.'.jpg')));
        if ($creditedUse && ! $isAsset) {
            $this->credits[$source] ??= $creditedUse;
        }

        return $path;
    }

    private function read(string $path): string
    {
        $contents = @file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('Berkas contoh tidak ditemukan: '.$path);
        }

        return $contents;
    }

    /**
     * @return list<array{use: string, title: string, author: string, url: string}>
     */
    private function creditList(): array
    {
        $sources = json_decode($this->read(database_path('demo/credits.json')), true, flags: JSON_THROW_ON_ERROR);

        return array_values(array_map(fn (string $name, string $use): array => ['use' => $use, ...$sources[$name]], array_keys($this->credits), $this->credits));
    }

    private function publishedAt(int $daysAgo): CarbonInterface
    {
        return $daysAgo === 0 ? now()->subMinutes(10) : now()->subDays($daysAgo)->setTime(8 + $daysAgo % 6, 15);
    }

    private function storeJson(string $key, array $value): void
    {
        Setting::updateOrCreate(['key' => $key], ['value' => json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'type' => Setting::TYPE_JSON, 'group' => 'demo']);
    }

    private function deleteDirectories(): void
    {
        Storage::disk('public')->deleteDirectory(self::DIRECTORY);
        Storage::disk('local')->deleteDirectory(self::DIRECTORY);
    }

    /**
     * @param  class-string<Model>  $class
     */
    private function query(string $class): Builder
    {
        return in_array(SoftDeletes::class, class_uses_recursive($class), true) ? $class::withTrashed() : $class::query();
    }
}
