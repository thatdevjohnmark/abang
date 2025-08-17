{{-- User Avatar Component --}}
@props([
    'user' => null,
    'size' => '32',
    'showName' => false,
    'showId' => false,
    'name' => null,
    'email' => null,
    'profileImage' => null
])

<div class="d-flex align-items-center">
    <div class="flex-shrink-0 me-2">
        @if($user && $user->profile_image)
            <img src="{{ asset('storage/' . $user->profile_image) }}"
                 class="rounded-circle"
                 width="{{ $size }}"
                 height="{{ $size }}"
                 style="object-fit: cover;">
        @elseif($profileImage)
            <img src="{{ asset('storage/' . $profileImage) }}"
                 class="rounded-circle"
                 width="{{ $size }}"
                 height="{{ $size }}"
                 style="object-fit: cover;">
        @else
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                 style="width: {{ $size }}px; height: {{ $size }}px;">
                <i class="fas fa-user text-primary" style="font-size: {{ $size * 0.4 }}px;"></i>
            </div>
        @endif
    </div>
    @if($showName || $showId)
        <div>
            @if($showName)
                <div class="fw-semibold text-dark small">
                    {{ $user ? $user->name : ($name ?? 'Unknown') }}
                </div>
            @endif
            @if($showId)
                <div class="text-muted" style="font-size: 11px;">
                    ID: #{{ $user ? $user->id : 'N/A' }}
                </div>
            @endif
        </div>
    @endif
</div>
