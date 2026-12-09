@props([
    'title',
    'eyebrow' => null,
    'subtitle' => null,
])

<header class="archive-heading">
    <div>
        @if($eyebrow)
            <span class="pill">{{ $eyebrow }}</span>
        @endif
        <h1>{{ $title }}</h1>
        @if($subtitle)
            <p class="section-sub">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</header>
