<?php

namespace App\Support;

use App\Models\Agenda;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * One month of published agendas arranged in Monday-first weeks.
 */
final class AgendaCalendar
{
    public readonly CarbonImmutable $month;

    /** @var Collection<int, Agenda> */
    public readonly Collection $agendas;

    public function __construct(?string $month = null)
    {
        $this->month = ($month ? CarbonImmutable::createFromFormat('!Y-m', $month, config('app.timezone')) : CarbonImmutable::now())->startOfMonth();
        $this->agendas = Agenda::published()
            ->where('start_at', '<=', $this->month->endOfMonth())
            ->whereRaw('COALESCE(end_at, start_at) >= ?', [$this->month->toDateTimeString()])
            ->orderBy('start_at')->orderBy('id')->get();
    }

    public function label(): string
    {
        return $this->month->locale('id')->translatedFormat('F Y');
    }

    public function previous(): string
    {
        return $this->month->subMonth()->format('Y-m');
    }

    public function next(): string
    {
        return $this->month->addMonth()->format('Y-m');
    }

    /**
     * @return list<list<array{date: CarbonImmutable, inMonth: bool, isToday: bool, agendas: Collection<int, Agenda>}>>
     */
    public function weeks(): array
    {
        $day = $this->month->startOfWeek(CarbonImmutable::MONDAY);
        $last = $this->month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $days = [];
        for (; $day <= $last; $day = $day->addDay()) {
            $inMonth = $day->isSameMonth($this->month);
            $days[] = [
                'date' => $day,
                'inMonth' => $inMonth,
                'isToday' => $day->isToday(),
                'agendas' => $inMonth
                    ? $this->agendas->filter(fn (Agenda $item): bool => $item->start_at < $day->addDay() && ($item->end_at ?? $item->start_at) >= $day)->values()
                    : collect(),
            ];
        }

        return array_chunk($days, 7);
    }
}
