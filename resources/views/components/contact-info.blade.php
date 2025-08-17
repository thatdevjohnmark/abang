{{-- Contact Info Component --}}
@props([
    'email' => null,
    'phone' => null,
    'size' => '12px'
])

<div style="font-size: {{ $size }};">
    @if($email)
        <div class="text-dark mb-1">
            <i class="fas fa-envelope text-muted me-1"></i>{{ $email }}
        </div>
    @endif
    @if($phone)
        <div class="text-muted">
            <i class="fas fa-phone text-muted me-1"></i>{{ $phone }}
        </div>
    @endif
</div>
