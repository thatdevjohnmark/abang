<!-- Page Header Component -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
            <i class="{{ $icon ?? 'fas fa-users' }} text-primary fs-5"></i>
        </div>
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $title ?? 'Page Title' }}</h1>
            <p class="text-muted mb-0">{{ $subtitle ?? 'Page description' }}</p>
        </div>
    </div>
    @if(isset($actionButton))
        <div class="d-flex gap-2">
            @if(isset($secondaryButton))
                {!! $secondaryButton !!}
            @endif
            {!! $actionButton !!}
        </div>
    @endif
</div>
