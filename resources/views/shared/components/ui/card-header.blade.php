@props([
    'icon' => null,
    'title' => null,
    'color' => 'primary',
    'badge' => null
])

<div class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        @if($icon)
            <i class="fas {{ $icon }} text-{{ $color }} me-2"></i>
        @endif
        @if($title)
            <h5 class="mb-0">{{ $title }}</h5>
        @endif
    </div>
    @if($badge)
        <span class="badge bg-{{ $color }}">{{ $badge }}</span>
    @endif
</div>
