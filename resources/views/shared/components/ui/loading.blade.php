@props([
    'size' => 'md',
    'text' => 'Loading...',
    'spinner' => true,
    'overlay' => false
])

@php
    $sizeClasses = match($size) {
        'sm' => 'spinner-border-sm',
        'lg' => 'spinner-border-lg',
        default => ''
    };
@endphp

<div class="d-flex align-items-center justify-content-center {{ $overlay ? 'position-absolute w-100 h-100 bg-white bg-opacity-75' : 'py-5' }}">
    @if($spinner)
        <div class="spinner-border text-primary me-3 {{ $sizeClasses }}" role="status"></div>
    @endif
    <span class="text-muted">{{ $text }}</span>
</div>