@extends('shared.layouts.sidebar')

@section('title', 'Operator Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Operator Details',
        'subtitle' => 'View and manage operator information',
        'actions' => [
            [
                'text' => 'Edit Operator',
                'icon' => 'fa-edit',
                'href' => route('management.users.operators.edit', $operator->id),
                'class' => 'btn-outline-warning'
            ],
            [
                'text' => 'Back to Operators',
                'icon' => 'fa-arrow-left',
                'href' => route('management.users.operators.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Operator Information -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-building text-primary me-2"></i>
                        <h5 class="mb-0">Operator Information</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Operator Name</label>
                        <div class="p-2 bg-light rounded">{{ $operator->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="p-2 bg-light rounded">{{ $operator->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone</label>
                        <div class="p-2 bg-light rounded">{{ $operator->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <div class="p-2 bg-light rounded">
                            @if($operator->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($operator->status === 'inactive')
                                <span class="badge bg-warning">Inactive</span>
                            @else
                                <span class="badge bg-danger">{{ ucfirst($operator->status) }}</span>
                            @endif
                        </div>
                    </div>
                    
                  
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contact Person</label>
                        <div class="p-2 bg-light rounded">{{ $contactName !== '' ? $contactName : 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Contact Phone</label>
                        <div class="p-2 bg-light rounded">{{ $contactPhone !== '' ? $contactPhone : 'N/A' }}</div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Created</label>
                        <div class="p-2 bg-light rounded">{{ $operator->created_at->format('M d, Y H:i') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Last Updated</label>
                        <div class="p-2 bg-light rounded">{{ $operator->updated_at->format('M d, Y H:i') }}</div>
                    </div>
                </div>
            </x-ui.card>
        </div>
            
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        <h5 class="mb-0">Operator Statistics</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ ($operator->drivers->count() ?? 0) }}</div>
                                <div class="text-muted small">Total Drivers</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-bus"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ ($operator->ownedVehicles->count() ?? 0) }}</div>
                                <div class="text-muted small">Total Vehicles</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ ($operator->drivers->where('status', 'active')->count() ?? 0) }}</div>
                                <div class="text-muted small">Active Drivers</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-bus"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ ($operator->ownedVehicles->where('status', 'active')->count() ?? 0) }}</div>
                                <div class="text-muted small">Active Vehicles</div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Assigned Drivers -->
    <div class="row mb-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-users text-primary me-2"></i>
                            <h5 class="mb-0">Assigned Drivers</h5>
                        </div>
                        <span class="badge bg-primary">{{ ($operator->drivers->count() ?? 0) }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Driver</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operator->drivers as $driver)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                @if($driver->profile_image)
                                                    <img src="{{ asset('storage/' . $driver->profile_image) }}" 
                                                         alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">
                                                @else
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $driver->name }}</div>
                                                <small class="text-muted">{{ $driver->email }}</small>
                                            </div>
                                    <td>
                                        @if($driver->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('management.users.drivers.edit', $driver->id) }}" 
                                           class="btn btn-outline-primary btn-sm" 
                                           title="Reassign Driver">
                                            <i class="fas fa-exchange-alt"></i> Reassign
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <x-data.empty-state 
                                            icon="fa-users"
                                            title="No Drivers Assigned"
                                            message="This operator has no drivers assigned yet."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Assigned Vehicles -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-car text-primary me-2"></i>
                            <h5 class="mb-0">Assigned Vehicles</h5>
                        </div>
                        <span class="badge bg-primary">{{ ($operator->ownedVehicles->count() ?? 0) }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Type</th>
                                <th>Assigned Driver</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operator->ownedVehicles as $vehicle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-bus text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $vehicle->plate_number }}</div>
                                                <small class="text-muted">{{ ($vehicle->model ?? 'N/A') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($vehicle->vehicle_type ?? 'N/A') }}</span>
                                    </td>
                                    <td>
                                        @if($vehicle->driver)
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar me-2">
                                                    @if($vehicle->driver->profile_image)
                                                        <img src="{{ asset('storage/' . $vehicle->driver->profile_image) }}" 
                                                             alt="Avatar" class="rounded-circle" style="width: 30px; height: 30px;">
                                                    @else
                                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                             style="width: 30px; height: 30px; font-size: 12px;">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="fw-semibold small">{{ $vehicle->driver->name }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-warning">Unassigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($vehicle->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('management.vehicles.edit', $vehicle->id) }}" 
                                           class="btn btn-outline-primary btn-sm" 
                                           title="Reassign Vehicle">
                                            <i class="fas fa-exchange-alt"></i> Reassign
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <x-data.empty-state 
                                            icon="fa-car"
                                            title="No Vehicles Assigned"
                                            message="This operator has no vehicles assigned yet."
                                        />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Operator Details with optimized animations loaded!');
    
    // Add GPU acceleration to animated elements
    const animatedElements = document.querySelectorAll('.card, .btn, tbody tr');
    animatedElements.forEach(element => {
        element.style.willChange = 'transform';
        element.style.transform = 'translateZ(0)';
    });
    
    // Optimize table row hover effects
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--section-bg)';
            this.style.transform = 'translateZ(0)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // Add performance monitoring
    let frameCount = 0;
    const monitorPerformance = () => {
        frameCount++;
        if (frameCount % 60 === 0) {
            // Clean up will-change properties every 60 frames
            const elements = document.querySelectorAll('[style*="will-change"]');
            elements.forEach(element => {
                if (!element.matches(':hover')) {
                    element.style.willChange = 'auto';
                }
            });
        }
        requestAnimationFrame(monitorPerformance);
    };
    requestAnimationFrame(monitorPerformance);
});
</script>
@endpush