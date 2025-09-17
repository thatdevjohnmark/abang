@props([
    'operator' => null,
    'actions' => []
])

@if($operator)
<div class="card operator-card h-100 shadow-sm border-0">
    <div class="card-body p-4">
        <!-- Operator Header -->
        <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="d-flex align-items-center">
                <div class="operator-avatar me-3">
                    @if($operator->profile_image)
                        <img src="{{ Storage::url($operator->profile_image) }}" 
                             alt="{{ $operator->name }}" 
                             class="rounded-circle" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-building"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <h6 class="mb-1 fw-bold text-dark">{{ $operator->name }}</h6>
                    <small class="text-muted">{{ $operator->email }}</small>
                </div>
            </div>
            <div class="operator-status">
                @if($operator->status === 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </div>
        </div>

        <!-- Operator Details -->
        <div class="operator-details mb-3">
            @if($operator->phone)
                <div class="detail-item d-flex align-items-center mb-2">
                    <i class="fas fa-phone text-muted me-2" style="width: 16px;"></i>
                    <small class="text-muted">{{ $operator->phone }}</small>
                </div>
            @endif
            
            <div class="detail-item d-flex align-items-center mb-2">
                <i class="fas fa-calendar text-muted me-2" style="width: 16px;"></i>
                <small class="text-muted">Joined {{ $operator->created_at->format('M d, Y') }}</small>
            </div>
        </div>

        <!-- Statistics -->
        <div class="operator-stats mb-3">
            <div class="row g-2">
                <div class="col-4">
                    <div class="stat-item text-center p-2 bg-light rounded">
                        <div class="stat-number fw-bold text-primary">{{ $operator->driver_count ?? 0 }}</div>
                        <small class="stat-label text-muted">Drivers</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-item text-center p-2 bg-light rounded">
                        <div class="stat-number fw-bold text-success">{{ $operator->vehicle_count ?? 0 }}</div>
                        <small class="stat-label text-muted">Vehicles</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-item text-center p-2 bg-light rounded">
                        <div class="stat-number fw-bold text-warning">{{ $operator->active_vehicles ?? 0 }}</div>
                        <small class="stat-label text-muted">Active</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        @if(!empty($actions))
            <div class="operator-actions d-flex gap-2">
                @foreach($actions as $action)
                    <a href="{{ $action['href'] }}" 
                       class="btn {{ $action['class'] ?? 'btn-outline-primary' }} btn-sm flex-fill">
                        @if(isset($action['icon']))
                            <i class="fas {{ $action['icon'] }} me-1"></i>
                        @endif
                        {{ $action['text'] }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@else
<div class="card h-100">
    <div class="card-body d-flex align-items-center justify-content-center">
        <div class="text-center text-muted">
            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
            <p class="mb-0">No operator data available</p>
        </div>
    </div>
</div>
@endif
