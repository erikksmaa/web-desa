@if ($officials->isEmpty())
<p class="public-empty-state">Struktur organisasi belum tersedia.</p>
@else
<div class="public-chart">
    @foreach ([['head'], ['secretary'], ['affairs', 'sections'], ['hamlets'], ['others']] as $row)
    @if (collect($row)->contains(fn ($key) => $chart[$key]->isNotEmpty()))
    <div class="public-chart__row">
        @foreach ($row as $key)
        @if ($chart[$key]->isNotEmpty())
        <section class="public-chart__group public-chart__group--{{ $key }}">
            @if ($label = ['affairs' => 'Urusan', 'sections' => 'Seksi', 'hamlets' => 'Kewilayahan', 'others' => 'Perangkat lainnya'][$key] ?? null)<h2>{{ $label }}</h2>@endif
            <ul>@foreach ($chart[$key] as $official)<li><strong>{{ $official->name }}</strong><span>{{ $official->position }}</span></li>@endforeach</ul>
        </section>
        @endif
        @endforeach
    </div>
    @endif
    @endforeach
</div>
@endif
