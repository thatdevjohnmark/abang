@extends('shared.layouts.sidebar')

@section('title', 'Route Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Route Details',
        'subtitle' => 'View and manage route information',
        'actions' => [
            [
                'text' => 'Edit Route',
                'icon' => 'fa-edit',
                'href' => '#',
                'class' => 'btn-outline-warning',
                'onclick' => 'editRoute({{ $route->id }})'
            ],
            [
                'text' => 'Back to Routes',
                'icon' => 'fa-arrow-left',
                'href' => route('dispatch.routes.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Route Information -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-route text-primary me-2"></i>
                        <h5 class="mb-0">Route Information</h5>
                    </div>
                
    </x-slot>
    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Route Name</label>
                            <div class="p-2 bg-light rounded">{{ $route->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Route ID</label>
                            <div class="p-2 bg-light rounded">#{{ $route->id }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Origin Location</label>
                            <div class="p-2 bg-light rounded">
                                <span class="badge bg-primary">{{ $route->originLocation->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Destination Location</label>
                            <div class="p-2 bg-light rounded">
                                <span class="badge bg-success">{{ $route->destinationLocation->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Distance</label>
                            <div class="p-2 bg-light rounded">
                                <span class="badge bg-info">{{ number_format($route->distance_km, 2) }} km</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Estimated Time</label>
                            <div class="p-2 bg-light rounded">
                                <span class="badge bg-warning">{{ ($route->estimated_time_min ?? 
</x-ui.card>
        </div>
        
        <div class="col-lg-4">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        <h5 class="mb-0">Route Statistics</h5>
                    </div>
                
    </x-slot>
    
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                    <i class="fas fa-list"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ ($stats[
</x-ui.card>
        </div>
    </div>

    <!-- Route Map -->
    <div class="row mb-4">
        <div class="col-12">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map text-primary me-2"></i>
                        <h5 class="mb-0">Route Map</h5>
                    </div>
                
    </x-slot>
    
                    <div class="map-container" style="min-height: 400px;">
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">Route map visualization will be displayed here</p>
                                <div class="d-flex align-items-center justify-content-center">
                                    <span class="badge bg-primary me-2">{{ $route->originLocation->name }}</span>
                                    <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                    <span class="badge bg-success">{{ $route->destinationLocation->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                
</x-ui.card>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <h5 class="mb-0">Recent Reservations</h5>
                        </div>
                        <span class="badge bg-primary">{{ ($route->reservations->count() ?? 0) }} Total</span>
                    </div>
                
    </x-slot>
    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Passenger</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($route->reservations->take(10) as $reservation)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="user-avatar me-2">
                                                    @if($reservation->passenger && $reservation->passenger->profile_image)
                                                        <img src="{{ asset(
</x-ui.card>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                '
            ])
        </div>
    </div>
</div>

<!-- Edit Route Modal -->
@include('shared.components.ui.modal', [
    'id' => 'editRouteModal',
    'title' => 'Edit Route',
    'icon' => 'fa-route',
    'size' => 'lg',
    'body' => '
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Loading route details...</p>
        </div>
    '
])
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Route Details with reusable components loaded!');
    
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
});

function editRoute(routeId) {
    console.log('Edit route clicked for ID:', routeId);
    
    const modal = document.getElementById('editRouteModal');
    const content = modal.querySelector('.modal-body');
    
    if (!modal || !content) {
        console.error('Modal elements not found');
        alert('Error: Modal not found');
        return;
    }
    
    // Show loading state
    content.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Loading route details...</p>
        </div>
    `;
    
    // Show modal
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    console.log('Fetching route edit form from:', `/routes/${routeId}/edit`);
    
    // Fetch route edit form
    fetch(`/routes/${routeId}/edit`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            console.log('Edit form HTML loaded successfully');
            content.innerHTML = html;
            
            // Re-initialize form validation
            initializeEditFormValidation();
        })
        .catch(error => {
            console.error('Error loading edit form:', error);
            content.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5 class="text-muted">Error Loading Route</h5>
                    <p class="text-muted">Unable to load route details. Please try again.</p>
                </div>
            `;
        });
}

function initializeEditFormValidation() {
    const originSelect = document.getElementById('origin_location_id');
    const destinationSelect = document.getElementById('destination_location_id');
    
    if (originSelect && destinationSelect) {
        function validateLocations() {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                alert('Origin and destination cannot be the same location.');
                destinationSelect.value = '';
            }
        }
        
        originSelect.addEventListener('change', validateLocations);
        destinationSelect.addEventListener('change', validateLocations);
    }
}
</script>
@endpush
