@props([
    'variant' => 'primary',
    'size' => 'md',
    'pill' => false,
    'icon' => null
])

@php
    $classes = 'badge';
    $classes .= " bg-{$variant}";
    if ($size === 'sm') $classes .= ' badge-sm';
    if ($size === 'lg') $classes .= ' badge-lg';
    if ($pill) $classes .= ' rounded-pill';
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="fas {{ $icon }} me-1"></i>
    @endif
    {{ $slot }}
</span>