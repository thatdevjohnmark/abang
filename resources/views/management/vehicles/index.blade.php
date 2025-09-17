@extends('shared.layouts.sidebar')

@section('title', 'Vehicle Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Vehicle Management',
        'subtitle' => 'Manage all vehicles in the transport system',
        'actions' => [
            [
                'text' => 'Add New Vehicle',
                'icon' => 'fa-plus',
                'href' => route('management.vehicles.create'),
                'class' => 'btn-primary'
            ]
        ]
    ])

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-car fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Vehicles</h6>
                        <h3 class="card-title mb-0 fw-bold text-primary">{{ $stats['total_vehicles'] ?? 0 }}</h3>
                        <small class="text-muted">All registered</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-check-circle fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Active Vehicles</h6>
                        <h3 class="card-title mb-0 fw-bold text-success">{{ $stats['active_vehicles'] ?? 0 }}</h3>
                        <small class="text-muted">Currently active</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-user-tie fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Assigned Vehicles</h6>
                        <h3 class="card-title mb-0 fw-bold text-warning">{{ $stats['assigned_vehicles'] ?? 0 }}</h3>
                        <small class="text-muted">With drivers</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-building fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Operators</h6>
                        <h3 class="card-title mb-0 fw-bold text-info">{{ $stats['operators_count'] ?? 0 }}</h3>
                        <small class="text-muted">Total operators</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Vehicles Table -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Vehicles</h5>
                        <span class="badge bg-primary">{{ $vehicles->total() }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Vehicle</th>
                                <th>Type</th>
                                <th>Body Number</th>
                                <th>Capacity</th>
                                <th>Driver</th>
                                <th>Operator</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicles as $vehicle)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-car text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $vehicle->plate_number }}</div>
                                                <small class="text-muted">{{ $vehicle->model ?? 'N/A' }} - {{ $vehicle->year ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($vehicle->vehicle_type ?? 'N/A') }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $vehicle->body_number ?? 'N/A' }}</span>
                                    </td>
                                    <td>{{ $vehicle->capacity ?? 'N/A' }}</td>
                                    <td>
                                        @if($vehicle->driver)
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <i class="fas fa-user-circle text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $vehicle->driver->name }}</div>
                                                    <small class="text-muted">{{ $vehicle->driver->phone ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">Unassigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($vehicle->operator)
                                            <div class="d-flex align-items-center">
                                                <div class="me-2">
                                                    <i class="fas fa-building text-info"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $vehicle->operator->name }}</div>
                                                    <small class="text-muted">{{ $vehicle->operator->phone ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">No operator</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = match($vehicle->status) {
                                                'active' => 'bg-success',
                                                'maintenance' => 'bg-warning',
                                                'inactive' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ ucfirst($vehicle->status ?? 'Unknown') }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('management.vehicles.show', $vehicle->id) }}" 
                                               class="btn btn-outline-primary btn-sm" 
                                               data-bs-toggle="tooltip" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('management.vehicles.edit', $vehicle->id) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               data-bs-toggle="tooltip" 
                                               title="Edit Vehicle">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-car fa-3x mb-3"></i>
                                            <h5>No Vehicles Found</h5>
                                            <p>No vehicles are registered in the system yet.</p>
                                            <a href="{{ route('management.vehicles.create') }}" class="btn btn-primary">
                                                Add First Vehicle
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Pagination -->
    @if($vehicles->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                @include('shared.components.data.pagination', ['paginator' => $vehicles])
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Vehicle Management with reusable components loaded!');
    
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
    
    // Add statistics card animations
    const statCards = document.querySelectorAll('.card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
        card.style.animation = 'slideInUp 0.6s ease-out forwards';
    });
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush