{{-- Logo bawaan (rancangan awal desa), dipakai selama logo belum diunggah di panel admin. --}}
@props(['alt' => ''])
<img {{ $attributes }} src="{{ Vite::asset('resources/images/logo-kaliprau.png') }}" alt="{{ $alt }}" width="640" height="208">
