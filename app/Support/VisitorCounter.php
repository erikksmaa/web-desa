<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Counts public visitors once per day. Only a keyed daily hash is stored, never the IP address.
 */
final class VisitorCounter
{
    public const ONLINE_MINUTES = 5;

    private const CACHE_SECONDS = 15;

    private const BOTS = '/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|headless/i';

    public static function record(Request $request): void
    {
        if (preg_match(self::BOTS, $request->userAgent() ?? 'bot')) {
            return;
        }

        try {
            $today = now()->toDateString();
            DB::table('visitor_logs')->upsert([
                'visit_date' => $today,
                'visitor_hash' => hash_hmac('sha256', $today.'|'.$request->ip().'|'.$request->userAgent(), (string) config('app.key')),
                'hits' => 1,
                'last_seen_at' => now(),
            ], ['visit_date', 'visitor_hash'], ['hits' => DB::raw('hits + 1'), 'last_seen_at']);
        } catch (Throwable $exception) {
            // A counter failure must never take a public page down.
            report($exception);
        }
    }

    /**
     * @return array{online: int, today: int, yesterday: int, month: int, year: int, total: int, views: int}|null
     */
    public static function stats(): ?array
    {
        try {
            return Cache::remember('visitor-counter.'.now()->toDateString(), self::CACHE_SECONDS, self::query(...));
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    private static function query(): array
    {
        $now = now();
        $row = DB::table('visitor_logs')->selectRaw(
            'COALESCE(SUM(CASE WHEN last_seen_at >= ? THEN 1 ELSE 0 END), 0) AS online,
             COALESCE(SUM(CASE WHEN visit_date = ? THEN 1 ELSE 0 END), 0) AS today,
             COALESCE(SUM(CASE WHEN visit_date = ? THEN 1 ELSE 0 END), 0) AS yesterday,
             COALESCE(SUM(CASE WHEN visit_date >= ? THEN 1 ELSE 0 END), 0) AS month,
             COALESCE(SUM(CASE WHEN visit_date >= ? THEN 1 ELSE 0 END), 0) AS year,
             COUNT(*) AS total,
             COALESCE(SUM(hits), 0) AS views',
            [
                $now->copy()->subMinutes(self::ONLINE_MINUTES)->toDateTimeString(),
                $now->toDateString(),
                $now->copy()->subDay()->toDateString(),
                $now->copy()->startOfMonth()->toDateString(),
                $now->copy()->startOfYear()->toDateString(),
            ],
        )->first();

        return array_map(intval(...), (array) $row);
    }
}
