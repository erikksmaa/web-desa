<div class="public-official-grid">
    @forelse ($officials as $official)
    <article class="public-official">
        <x-public.portrait :official="$official" />
        <div class="public-official__body">
            <h3>{{ $official->name }}</h3>
            <p class="public-official__position">{{ $official->position }}</p>
            @if ($official->is_village_head && strcasecmp($official->position, 'Kepala Desa') !== 0)<p class="public-official__position">Kepala Desa</p>@endif
            @if ($withBiography && $official->biography)<p class="public-plain-text public-card-text">{{ Str::limit($official->biography, 320) }}</p>@endif
        </div>
    </article>
    @empty
    <p class="public-empty-state">Informasi perangkat desa belum tersedia.</p>
    @endforelse
</div>
