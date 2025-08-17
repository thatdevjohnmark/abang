{{-- Page Header Component --}}
@props([
    'title' => 'Page Title',
    'subtitle' => null,
    'icon' => 'fas fa-file',
    'buttonText' => null,
    'buttonAction' => null,
    'buttonClass' => 'btn-primary',
    'totalCount' => null
])

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
            <i class="{{ $icon }} text-primary"></i>
        </div>
        <div>
            <h1 class="h4 fw-semibold text-dark mb-0">{{ $title }}</h1>
            <p class="text-muted small mb-0">
                @if($totalCount)
                    {{ $totalCount }} {{ strtolower($title) }} total
                @else
                    {{ $subtitle ?? 'Manage and monitor ' . strtolower($title) }}
                @endif
            </p>
        </div>
    </div>
    @if($buttonText && $buttonAction)
        <button type="button" class="btn {{ $buttonClass }} btn-sm px-3" {{ $buttonAction }}>
            <i class="fas fa-plus me-1"></i>{{ $buttonText }}
        </button>
    @endif
</div>
