<?php

namespace Tests\Feature;

use App\Support\VisitorCounter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class VisitorCounterTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_counts_once_a_day_while_page_views_add_up(): void
    {
        $this->travelTo('2026-12-31 10:00:00');
        $this->get(route('home'));
        $this->get(route('news.index'));
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.9'])->get(route('home'));
        Cache::flush();
        $stats = VisitorCounter::stats();
        $this->assertSame([2, 2, 3], [$stats['today'], $stats['online'], $stats['views']]);

        $this->travelTo('2027-01-01 09:00:00');
        $this->get(route('home'));
        Cache::flush();
        $this->assertSame(['online' => 1, 'today' => 1, 'yesterday' => 2, 'month' => 1, 'year' => 1, 'total' => 3, 'views' => 4], VisitorCounter::stats());
    }

    public function test_bots_admin_pages_and_background_requests_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Googlebot/2.1')->get(route('home'))->assertOk();
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get(route('admin.login'))->assertOk();
        $this->getJson(route('search.suggest', ['q' => 'desa']))->assertOk();

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_the_ip_address_is_never_stored(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.7'])->get(route('home'));

        $row = (array) DB::table('visitor_logs')->first();
        $this->assertSame(64, strlen($row['visitor_hash']));
        $this->assertStringNotContainsString('203.0.113.7', implode(' ', $row));
    }

    public function test_public_pages_still_open_without_the_counter_table(): void
    {
        Schema::drop('visitor_logs');

        $this->get(route('home'))->assertOk()->assertDontSee('Statistik pengunjung');
    }
}
