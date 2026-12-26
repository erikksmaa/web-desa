@props(['official'])
@if ($official->photo_path && Storage::disk('public')->exists($official->photo_path))
    <img {{ $attributes->class(['public-portrait']) }} src="{{ Storage::disk('public')->url($official->photo_path) }}" alt="{{ $official->name }}" loading="lazy">
@else
    <div {{ $attributes->class(['public-portrait', 'public-portrait--empty']) }}>
        <x-admin.icon name="user" /><small>Foto belum tersedia</small>
    </div>
@endif
