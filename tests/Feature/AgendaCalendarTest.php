<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Support\AgendaCalendar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaCalendarTest extends TestCase
{
    use RefreshDatabase;

    private function agendasOn(AgendaCalendar $calendar, string $date): array
    {
        $day = collect($calendar->weeks())->flatten(1)->first(fn ($day) => $day['date']->toDateString() === $date);

        return $day['agendas']->pluck('title')->all();
    }

    public function test_agendas_fill_every_day_they_span(): void
    {
        Agenda::factory()->create(['title' => 'Lintas bulan', 'status' => 'published', 'start_at' => '2027-01-30 08:00', 'end_at' => '2027-02-02 15:00']);
        Agenda::factory()->create(['title' => 'Tanpa selesai', 'status' => 'published', 'start_at' => '2027-02-02 00:00', 'end_at' => null]);
        Agenda::factory()->create(['title' => 'Draf', 'status' => 'draft', 'start_at' => '2027-02-02 09:00', 'end_at' => null]);

        $february = new AgendaCalendar('2027-02');
        $this->assertSame(['Lintas bulan'], $this->agendasOn($february, '2027-02-01'));
        $this->assertSame(['Lintas bulan', 'Tanpa selesai'], $this->agendasOn($february, '2027-02-02'));
        $this->assertSame([], $this->agendasOn($february, '2027-02-03'));
        $this->assertSame(['Lintas bulan'], $this->agendasOn(new AgendaCalendar('2027-01'), '2027-01-31'));
    }

    public function test_weeks_start_on_monday_and_navigation_skips_no_month(): void
    {
        $this->travelTo('2027-01-31 12:00');
        $calendar = new AgendaCalendar;

        $this->assertSame('Januari 2027', $calendar->label());
        $this->assertSame(['2026-12', '2027-02'], [$calendar->previous(), $calendar->next()]);
        foreach ($calendar->weeks() as $week) {
            $this->assertCount(7, $week);
            $this->assertTrue($week[0]['date']->isMonday());
        }
    }

    public function test_calendar_page_opens_a_requested_month_and_rejects_invalid_ones(): void
    {
        $agenda = Agenda::factory()->create(['title' => 'Musyawarah Maret', 'status' => 'published', 'start_at' => '2030-03-05 09:00', 'end_at' => null]);

        $this->get(route('agendas.index', ['bulan' => '2030-03']))->assertOk()->assertSee('Maret 2030')->assertSee(route('agendas.show', $agenda->slug));
        $this->get(route('agendas.index', ['bulan' => '2030-13']))->assertSessionHasErrors('bulan');
    }
}
