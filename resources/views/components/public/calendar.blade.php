@props(['calendar', 'compact' => false])
<div @class(['public-calendar', 'public-calendar--compact' => $compact])>
    <div class="public-calendar__bar">
        <a class="public-calendar__move" href="{{ route('agendas.index', ['bulan' => $calendar->previous()]) }}#kalender" aria-label="Bulan sebelumnya"><x-admin.icon name="chevron-left" /></a>
        <h3>{{ $calendar->label() }}</h3>
        <a class="public-calendar__move" href="{{ route('agendas.index', ['bulan' => $calendar->next()]) }}#kalender" aria-label="Bulan berikutnya"><x-admin.icon name="chevron-right" /></a>
    </div>
    <table>
        <caption class="visually-hidden">Kalender agenda {{ $calendar->label() }}</caption>
        <thead><tr>@foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $name)<th scope="col"><abbr title="{{ $name }}">{{ mb_substr($name, 0, 3) }}</abbr></th>@endforeach</tr></thead>
        <tbody>
        @foreach ($calendar->weeks() as $week)
            <tr>
            @foreach ($week as $day)
                @php($items = $day['agendas'])
                <td @class(['is-outside' => ! $day['inMonth'], 'is-today' => $day['isToday'] && $day['inMonth'], 'has-agenda' => $items->isNotEmpty()]) @if ($day['isToday'] && $day['inMonth']) aria-current="date" @endif>
                    @if ($items->isNotEmpty())
                        <a class="public-calendar__day" href="{{ $items->count() === 1 ? route('agendas.show', $items->first()->slug) : route('agendas.index', ['bulan' => $calendar->month->format('Y-m')]).'#agenda-bulan-ini' }}" title="{{ $items->pluck('title')->join(', ') }}" aria-label="{{ $day['date']->day }}: {{ $items->pluck('title')->join(', ') }}">{{ $day['date']->day }}</a>
                        @unless ($compact)
                        <ul class="public-calendar__events">
                            @foreach ($items->take(2) as $item)<li><a href="{{ route('agendas.show', $item->slug) }}" title="{{ $item->title }}">{{ $item->title }}</a></li>@endforeach
                            @if ($items->count() > 2)<li>{{ $items->count() - 2 }} kegiatan lain</li>@endif
                        </ul>
                        @endunless
                    @else
                        <span class="public-calendar__day">{{ $day['date']->day }}</span>
                    @endif
                </td>
            @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
