@if ($visitorStats)
<details class="public-visitors" data-visitor-widget>
    <summary aria-label="Statistik pengunjung, {{ $visitorStats['today'] }} pengunjung hari ini"><x-admin.icon name="eye" /><strong>{{ number_format($visitorStats['today'], 0, ',', '.') }}</strong><span class="public-visitors__unit">hari ini</span></summary>
    <div class="public-visitors__panel">
        <h2>Statistik pengunjung</h2>
        <dl>
            @foreach (['Hari ini' => 'today', 'Kemarin' => 'yesterday', 'Bulan ini' => 'month', 'Tahun ini' => 'year', 'Halaman dibuka' => 'views', 'Sedang online' => 'online'] as $label => $key)
            <div @class(['public-visitors__online' => $key === 'online'])><dt>{{ $label }}</dt><dd>{{ number_format($visitorStats[$key], 0, ',', '.') }}</dd></div>
            @endforeach
        </dl>
    </div>
</details>
@endif
