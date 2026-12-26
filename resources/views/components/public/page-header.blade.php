@props(['title', 'description' => null, 'icon' => null])
<header class="public-page-header">
    <div class="container public-page-header__inner">
        <x-public.breadcrumb :items="[$title => null]" />
        <h1>{{ $title }}</h1>
        @if ($description)<p class="public-page-intro">{{ $description }}</p>@endif
    </div>
</header>
