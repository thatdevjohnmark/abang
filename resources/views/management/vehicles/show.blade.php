@extends('shared.layouts.sidebar')

@section('title', 'Vehicle Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Vehicle Details',
        'subtitle' => 'View and manage vehicle information',
        'actions' => [
            [
                'text' => 'Edit Vehicle',
                'icon' => 'fa-edit',
                'href' => route('management.vehicles.edit', $vehicle->id),
                'class' => 'btn-outline-warning'
            ],
            [
                'text' => 'Back to Vehicles',
                'icon' => 'fa-arrow-left',
                'href' => route('management.vehicles.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Vehicle Information -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-car text-primary me-2"></i>
                        <h5 class="mb-0">Vehicle Information</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Plate Number</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->plate_number }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vehicle Type</label>
                        <div class="p-2 bg-light rounded">
                            <span class="badge bg-info">{{ ucfirst($vehicle->vehicle_type ?? 'N/A') }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Model</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->model ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Color</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->color ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Capacity</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->capacity ?? 'N/A' }} passengers</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <div class="p-2 bg-light rounded">
                            @php
                                $statusClass = match($vehicle->status) {
                                    'active' => 'bg-success',
                                    'maintenance' => 'bg-warning',
                                    'inactive' => 'bg-danger',
                                    'available' => 'bg-info',
                                    'in_use' => 'bg-primary',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ ucfirst($vehicle->status ?? 'Unknown') }}</span>
                        </div>
                    </div>
                    @if($vehicle->body_number)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Body Number</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->body_number }}</div>
                    </div>
                    @endif
                    @if($vehicle->registration_date)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Registration Date</label>
                        <div class="p-2 bg-light rounded">{{ \Carbon\Carbon::parse($vehicle->registration_date)->format('M d, Y') }}</div>
                    </div>
                    @endif
                    @if($vehicle->insurance_expiry)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Insurance Expiry</label>
                        <div class="p-2 bg-light rounded">{{ \Carbon\Carbon::parse($vehicle->insurance_expiry)->format('M d, Y') }}</div>
                    </div>
                    @endif
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        <h5 class="mb-0">Vehicle Statistics</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $vehicle->driver ? $vehicle->driver->name : 'Unassigned' }}</div>
                                <small class="text-muted">Driver</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-building"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $vehicle->operator ? $vehicle->operator->name : 'No Operator' }}</div>
                                <small class="text-muted">Operator</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $vehicle->reservations ? $vehicle->reservations->count() : 0 }}</div>
                                <small class="text-muted">Total Reservations</small>
                            </div>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Assigned Driver -->
    @if($vehicle->driver)
        <div class="row mb-4">
            <div class="col-12">
                <x-ui.card>
                    <x-slot name="header">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user-tie text-primary me-2"></i>
                            <h5 class="mb-0">Assigned Driver</h5>
                        </div>
                    </x-slot>
                    
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            @if($vehicle->driver->profile_image)
                                <img src="{{ asset('storage/' . $vehicle->driver->profile_image) }}" 
                                     alt="Driver Avatar" 
                                     class="rounded-circle" 
                                     style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-user fa-lg"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $vehicle->driver->name }}</h6>
                            <p class="text-muted mb-1">{{ $vehicle->driver->email }}</p>
                            @if($vehicle->driver->phone)
                                <p class="text-muted mb-0">
                                    <i class="fas fa-phone me-1"></i>{{ $vehicle->driver->phone }}
                                </p>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('management.users.drivers.show', $vehicle->driver->id) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View Profile
                            </a>
                        </div>
                    </div>
                </x-ui.card>
            </div>
        </div>
    @endif

    <!-- Recent Reservations -->
    <!-- <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <h5 class="mb-0">Recent Reservations</h5>
                        </div>
                        <span class="badge bg-primary">{{ $vehicle->reservations ? $vehicle->reservations->count() : 0 }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Passenger</th>
                                <th>Route</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(($vehicle->reservations ? $vehicle->reservations->take(10) : collect()) as $reservation)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2">
                                                @if($reservation->passenger && $reservation->passenger->profile_image)
                                                    <img src="{{ asset('storage/' . $reservation->passenger->profile_image) }}" 
                                                         alt="Passenger Avatar" 
                                                         class="rounded-circle" 
                                                         style="width: 32px; height: 32px; object-fit: cover;">
                                                @else
                                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 32px; height: 32px;">
                                                        <i class="fas fa-user fa-sm"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $reservation->passenger->name ?? 'Unknown' }}</div>
                                                <small class="text-muted">{{ $reservation->passenger->email ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $reservation->route->name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $reservation->route->origin ?? 'N/A' }} → {{ $reservation->route->destination ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($reservation->status) {
                                                'confirmed' => 'bg-success',
                                                'pending' => 'bg-warning',
                                                'cancelled' => 'bg-danger',
                                                'completed' => 'bg-info',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ ucfirst($reservation->status ?? 'Unknown') }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ \Carbon\Carbon::parse($reservation->created_at)->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($reservation->created_at)->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('management.reservations.show', $reservation->id) }}" 
                                               class="btn btn-outline-primary btn-sm" 
                                               data-bs-toggle="tooltip" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-calendar fa-3x mb-3"></i>
                                            <h5>No Reservations</h5>
                                            <p>This vehicle has no reservations yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    </div> -->
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Vehicle Details with reusable components loaded!');
    
    // Add table row hover effects
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--section-bg)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush