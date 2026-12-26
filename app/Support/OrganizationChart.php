<?php

namespace App\Support;

use App\Models\VillageOfficial;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Arranges officials by position so the chart can be shown before an image is uploaded.
 */
final class OrganizationChart
{
    private const PREFIXES = [
        'secretary' => ['sekretaris', 'sekdes'],
        'affairs' => ['kaur', 'kepala urusan'],
        'sections' => ['kasi', 'kepala seksi'],
        'hamlets' => ['kadus', 'kepala dusun', 'bekel'],
    ];

    /**
     * @param  Collection<int, VillageOfficial>  $officials
     * @return array{head: Collection, secretary: Collection, affairs: Collection, sections: Collection, hamlets: Collection, others: Collection}
     */
    public static function group(Collection $officials): array
    {
        $groups = $officials->groupBy(function (VillageOfficial $official): string {
            if ($official->is_village_head) {
                return 'head';
            }
            foreach (self::PREFIXES as $group => $prefixes) {
                if (Str::startsWith(Str::lower($official->position), $prefixes)) {
                    return $group;
                }
            }

            return 'others';
        });

        return collect(['head', 'secretary', 'affairs', 'sections', 'hamlets', 'others'])
            ->mapWithKeys(fn (string $key): array => [$key => $groups->get($key, collect())])->all();
    }
}
