@props([
    'variant' => 'primary',
    'size' => 'md',
    'outline' => false,
    'loading' => false,
    'disabled' => false,
    'icon' => null,
    'iconPosition' => 'left'
])

@php
    $baseClasses = 'btn';
    $variantClasses = $outline ? "btn-outline-{$variant}" : "btn-{$variant}";
    $sizeClasses = match($size) {
        'sm' => 'btn-sm',
        'lg' => 'btn-lg',
        default => ''
    };
    $classes = "{$baseClasses} {$variantClasses} {$sizeClasses}";
@endphp

<button {{ $attributes->merge(['class' => $classes, 'disabled' => $disabled || $loading]) }}>
    @if($loading)
        <i class="fas fa-spinner fa-spin me-2"></i>
    @elseif($icon && $iconPosition === 'left')
        <i class="fas {{ $icon }} me-2"></i>
    @endif
    
    {{ $slot }}
    
    @if($icon && $iconPosition === 'right')
        <i class="fas {{ $icon }} ms-2"></i>
    @endif
</button>