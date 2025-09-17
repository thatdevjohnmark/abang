@props([
    'title' => null,
    'subtitle' => null,
    'header' => null,
    'body' => null,
    'footer' => null,
    'hover' => false,
    'elevated' => false,
    'class' => ''
])

@php
    $classes = 'card';
    if ($hover) $classes .= ' card-hover';
    if ($elevated) $classes .= ' shadow-lg';
    if ($class) $classes .= ' ' . $class;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if($header || $title)
        <div class="card-header">
            {{ $header }}
            @if($title)
                <h5 class="card-title mb-0">{{ $title }}</h5>
                @if($subtitle)
                    <p class="card-subtitle text-muted mb-0">{{ $subtitle }}</p>
                @endif
            @endif
        </div>
    @endif
    
    <div class="card-body">
        @if(isset($slot))
            {{ $slot }}
        @elseif(isset($body))
            {!! $body !!}
        @endif
    </div>
    
    @if($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>