<!-- User Avatar Component -->
<div class="d-flex align-items-center">
    <div class="flex-shrink-0 me-3">
        @if($user->profile_image)
            <img src="{{ asset('storage/' . $user->profile_image) }}"
                 class="rounded-circle"
                 width="{{ $size ?? 40 }}"
                 height="{{ $size ?? 40 }}"
                 style="object-fit: cover;"
                 alt="{{ $user->name }}">
        @else
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                 style="width: {{ $size ?? 40 }}px; height: {{ $size ?? 40 }}px;">
                <i class="fas fa-user text-primary"></i>
            </div>
        @endif
    </div>
    <div>
        <div class="fw-semibold text-dark">{{ $user->name }}</div>
        @if(isset($showId) && $showId)
            <div class="text-muted small">ID: #{{ $user->id }}</div>
        @endif
        @if(isset($subtitle))
            <div class="text-muted small">{{ $subtitle }}</div>
        @endif
    </div>
</div>
