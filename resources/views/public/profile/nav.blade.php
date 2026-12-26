<nav class="public-profile-nav" aria-label="Bagian profil desa">
    <div class="container">
        @foreach (['index' => 'Visi, misi, dan sejarah', 'organization' => 'Struktur organisasi', 'officials' => 'Perangkat desa'] as $action => $label)
            <a href="{{ route('profile.'.$action) }}" @if (request()->routeIs('profile.'.$action)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </div>
</nav>
