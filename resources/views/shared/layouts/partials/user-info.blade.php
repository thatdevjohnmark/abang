<!-- User Info Section -->
@if(auth('web')->check())
    @php
        $user = auth('web')->user();
        $userInfo = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => match($user->user_type) {
                'superadmin' => 'Super Administrator',
                'operator' => 'Transport Operator',
                'admin' => 'System Administrator',
                default => 'User'
            },
            'avatar' => $user->profile_image ? asset('storage/' . $user->profile_image) : null
        ];
    @endphp
    
    <div class="user-info-section">
        <div class="d-flex align-items-center text-white">
            @if($userInfo['avatar'])
                <img src="{{ $userInfo['avatar'] }}" alt="Avatar" class="user-avatar me-3">
            @else
                <div class="user-avatar bg-white d-flex align-items-center justify-content-center me-3">
                    <i class="fas fa-user text-primary" style="font-size: 16px;"></i>
                </div>
            @endif
            <div class="flex-grow-1">
                <div class="fw-semibold" style="font-family: var(--font-family-primary); font-size: var(--font-size-sm); font-weight: var(--font-weight-semibold); letter-spacing: var(--letter-spacing-wide);">{{ $userInfo['name'] }}</div>
                <small class="text-white-50" style="font-family: var(--font-family-primary); font-size: var(--font-size-xs); font-weight: var(--font-weight-normal); letter-spacing: var(--letter-spacing-wide);">{{ $userInfo['role'] }}</small>
            </div>
        </div>
    </div>
@endif
