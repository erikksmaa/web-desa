{{-- Tombol jeda untuk konten yang bergerak sendiri; app.js memperbarui label dan ikonnya. --}}
@props(['target', 'subject'])
<button {{ $attributes->class(['public-motion-toggle']) }} type="button" data-motion-toggle="{{ $target }}" data-subject="{{ $subject }}" aria-label="Jeda {{ $subject }}" hidden>
    <svg class="admin-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path data-icon="pause" d="M7 5h3.500v14H7zM13.500 5H17v14h-3.500z"/><path data-icon="play" d="M8 5v14l11-7z"/></svg>
</button>
