@props(['id', 'title', 'icon' => null, 'description' => null])
<div class="public-section-heading">
    <h2 id="{{ $id }}">@if ($icon)<x-admin.icon :name="$icon" />@endif{{ $title }}</h2>
    @if ($description)<p>{{ $description }}</p>@endif
</div>
