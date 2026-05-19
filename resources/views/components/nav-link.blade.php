@props([
    'href',
    'icon',
    'routeName' => null, // Named route for active check (e.g., 'faculty.dashboard')
    'active' => null, // Explicitly override active state if needed
    'iconClass' => 'w-5 h-5',
])

@php
    $isActive = match (true) {
        $active !== null => (bool) $active,
        $routeName !== null => request()->routeIs((array) $routeName),
        default => rtrim(parse_url($href, PHP_URL_PATH), '/') === '/' . ltrim(request()->path(), '/'),
    };
@endphp


<a href="{{ $href }}" @class([
    'flex items-center gap-3 px-3 py-2.5 rounded-lg',
    'bg-primary/10 text-accent' => $isActive,
    'text-primary/70 hover:bg-primary/5 hover:text-primary' => !$isActive,
])>
    <x-icons :name="$icon" :class="$iconClass" />
    <span class="font-medium">{{ $slot }}</span>
</a>
