<?php

namespace App\Support;

use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

/**
 * Background photos for inner page headers: page content first, then active banners, then built-in photos.
 */
final class HeaderPhotos
{
    private const LIMIT = 4;

    private const BUILT_IN = ['header-desa.jpg', 'sawah-desa.jpg', 'hero-desa.jpg'];

    /**
     * @param  iterable<string|null>  $paths  Image paths on the public disk
     * @return list<string>
     */
    public static function urls(iterable $paths = []): array
    {
        $urls = self::existing($paths);
        if (count($urls) < 2) {
            $urls = [...$urls, ...self::existing(Banner::currentlyVisible()->orderBy('sort_order')->orderBy('id')->limit(self::LIMIT)->pluck('image_path'))];
        }
        if (count($urls) < 2) {
            $urls = [...$urls, ...array_map(fn (string $name): string => Vite::asset('resources/images/'.$name), self::BUILT_IN)];
        }

        return array_slice(array_values(array_unique($urls)), 0, self::LIMIT);
    }

    private static function existing(iterable $paths): array
    {
        $disk = Storage::disk('public');

        return collect($paths)->filter(fn (?string $path): bool => $path && $disk->exists($path))
            ->map(fn (string $path): string => $disk->url($path))->values()->all();
    }
}
