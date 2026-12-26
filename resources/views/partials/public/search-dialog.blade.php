<dialog class="public-search-dialog" id="site-search" aria-labelledby="site-search-title">
    <form action="{{ route('search') }}" method="GET" role="search" data-suggest-url="{{ route('search.suggest') }}">
        <div class="public-search-dialog__head">
            <h2 id="site-search-title">Cari di website desa</h2>
            <button class="public-motion-toggle" type="button" data-search-close aria-label="Tutup pencarian"><x-admin.icon name="close" /></button>
        </div>
        <label class="form-label" for="site-search-input">Kata pencarian</label>
        <div class="public-search-field">
            <x-admin.icon name="search" />
            <input class="form-control" id="site-search-input" name="q" type="search" maxlength="100" autocomplete="off" placeholder="Misalnya: surat domisili" required>
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>
    <div class="public-search-results" aria-live="polite" data-search-results></div>
    <p class="public-search-hint" data-search-hint>Mencari di berita, pengumuman, agenda, berkas, galeri, dan perangkat desa.</p>
</dialog>
