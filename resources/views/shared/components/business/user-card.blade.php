@props([
    'user' => null,
    'showActions' => true,
    'actions' => null
])

@if($user)
    <div class="card user-card">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="user-avatar me-3">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/' . $user->profile_image) }}" 
                             alt="{{ $user->name }}" 
                             class="rounded-circle" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>
                
                <div class="flex-grow-1">
                    <h6 class="mb-1">{{ $user->name }}</h6>
                    <p class="text-muted mb-1">{{ $user->email }}</p>
                    <small class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($user->status) }}
                    </small>
                </div>
                
                @if($showActions && $actions)
                    <div class="user-actions">
                        {{ $actions($user) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif