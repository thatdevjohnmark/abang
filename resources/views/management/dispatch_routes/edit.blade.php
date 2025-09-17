@extends('shared.layouts.sidebar')

@section('title', 'Edit Route')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Edit Route',
        'subtitle' => 'Update route information and settings',
        'actions' => [
            [
                'text' => 'View Route',
                'icon' => 'fa-eye',
                'href' => route('dispatch.routes.show', $route->id),
                'class' => 'btn-outline-primary'
            ],
            [
                'text' => 'Back to Routes',
                'icon' => 'fa-arrow-left',
                'href' => route('dispatch.routes.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Route Edit Form -->
    <div class="row">
        <div class="col-lg-8">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit text-primary me-2"></i>
                        <h5 class="mb-0">Edit Route: {{ $route->name }}</h5>
                    </div>
                
    </x-slot>
    
                    <form method="POST" action="{{ route(
</x-ui.card>
        </div>
        
        <div class="col-lg-4">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <h5 class="mb-0">Route Information</h5>
                    </div>
                
    </x-slot>
    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Route ID</label>
                            <div class="p-2 bg-light rounded">#{{ $route->id }}</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Created</label>
                            <div class="p-2 bg-light rounded">{{ $route->created_at->format(
</x-ui.card>
            
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        <h5 class="mb-0">Important Notes</h5>
                    </div>
                
    </x-slot>
    
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">Editing Guidelines</h6>
                        <ul class="mb-0">
                            <li>Route names must be unique</li>
                            <li>Origin and destination must be different</li>
                            <li>Distance must be between 0.1 and 999.99 km</li>
                            <li>Changes will affect existing reservations</li>
                        </ul>
                    </div>
                
</x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Edit Route with reusable components loaded!');
    
    // Form validation
    const form = document.getElementById('editRouteForm');
    const originSelect = document.getElementById('origin_location_id');
    const destinationSelect = document.getElementById('destination_location_id');
    
    if (form && originSelect && destinationSelect) {
        // Validate that origin and destination are different
        function validateLocations() {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                alert('Origin and destination cannot be the same location.');
                destinationSelect.value = '';
                destinationSelect.focus();
            }
        }
        
        originSelect.addEventListener('change', validateLocations);
        destinationSelect.addEventListener('change', validateLocations);
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                e.preventDefault();
                alert('Origin and destination cannot be the same location.');
                destinationSelect.focus();
                return false;
            }
        });
    }
    
    // Auto-calculate estimated time based on distance
    const distanceInput = document.getElementById('distance_km');
    const timeInput = document.getElementById('estimated_time_min');
    
    if (distanceInput && timeInput) {
        distanceInput.addEventListener('input', function() {
            const distance = parseFloat(this.value);
            if (distance > 0) {
                // Rough estimate: 1 km = 2 minutes (30 km/h average)
                const estimatedTime = Math.round(distance * 2);
                if (!timeInput.value) {
                    timeInput.value = estimatedTime;
                }
            }
        });
    }
});
</script>
@endpush
