@props([
    'type' => 'info',
    'dismissible' => false,
    'icon' => null
])

@php
    $classes = 'alert alert-'.$type;
    if ($dismissible) $classes .= ' alert-dismissible fade show';
    
    $defaultIcons = [
        'success' => 'fa-check-circle',
        'danger' => 'fa-exclamation-triangle',
        'warning' => 'fa-exclamation-circle',
        'info' => 'fa-info-circle'
    ];
    $icon = $icon ?? $defaultIcons[$type] ?? 'fa-info-circle';
@endphp

<div {{ $attributes->merge(['class' => $classes, 'role' => 'alert']) }}>
    @if($icon)
        <i class="fas {{ $icon }} me-2"></i>
    @endif
    
    {{ $slot }}
    
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>