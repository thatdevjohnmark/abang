@extends('shared.layouts.sidebar')

@section('title', 'Edit Vehicle')

@section('content')
<div class="container-fluid">


    <!-- Vehicle Edit Form -->
    <div class="row">
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit text-primary me-2"></i>
                        <h5 class="mb-0">Edit Vehicle: {{ $vehicle->plate_number }}</h5>
                    </div>
                </x-slot>
                
                <form method="POST" action="{{ route('management.vehicles.update', $vehicle->id) }}" enctype="multipart/form-data" id="editVehicleForm" data-confirm-label="Update Vehicle">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-car me-2"></i>Basic Information
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="operator_id" class="form-label">Operator <span class="text-danger">*</span></label>
                                <select class="form-select @error('operator_id') is-invalid @enderror" 
                                        id="operator_id" name="operator_id" required>
                                    <option value="">Select operator</option>
                                    @foreach($operators as $operator)
                                        <option value="{{ $operator->id }}" {{ old('operator_id', $vehicle->operator_id) == $operator->id ? 'selected' : '' }}>
                                            {{ $operator->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('operator_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="driver_id" class="form-label">Driver</label>
                                <select class="form-select @error('driver_id') is-invalid @enderror" 
                                        id="driver_id" name="driver_id">
                                    <option value="">Select driver (optional)</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}" {{ old('driver_id', $vehicle->driver_id) == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="plate_number" class="form-label">Plate Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('plate_number') is-invalid @enderror" 
                                       id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" 
                                       placeholder="Enter plate number" required>
                                @error('plate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="body_number" class="form-label">Body Number</label>
                                <input type="text" class="form-control @error('body_number') is-invalid @enderror" 
                                       id="body_number" name="body_number" value="{{ old('body_number', $vehicle->body_number) }}" 
                                       placeholder="Enter body number">
                                @error('body_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="vehicle_type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('vehicle_type') is-invalid @enderror" 
                                        id="vehicle_type" name="vehicle_type" required>
                                    <option value="">Select vehicle type</option>
                                    <option value="Modern Jeepney" {{ old('vehicle_type', $vehicle->vehicle_type) == 'Modern Jeepney' ? 'selected' : '' }}>Modern Jeepney</option>
                                </select>
                                @error('vehicle_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="vehicle_model" class="form-label">Vehicle Model</label>
                                <input type="text" class="form-control @error('vehicle_model') is-invalid @enderror" 
                                       id="vehicle_model" name="vehicle_model" value="{{ old('vehicle_model', $vehicle->model) }}" 
                                       placeholder="e.g., Camry, Civic, F-150">
                                @error('vehicle_model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="vehicle_color" class="form-label">Vehicle Color</label>
                                <input type="text" class="form-control @error('vehicle_color') is-invalid @enderror" 
                                       id="vehicle_color" name="vehicle_color" value="{{ old('vehicle_color', $vehicle->color) }}" 
                                       placeholder="e.g., White, Black, Red">
                                @error('vehicle_color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Capacity and Status -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-users me-2"></i>Capacity and Status
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="capacity" class="form-label">Passenger Capacity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                                       id="capacity" name="capacity" value="{{ old('capacity', $vehicle->capacity) }}" 
                                       min="1" max="50" placeholder="Number of passengers" required>
                                @error('capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status">
                                    <option value="">Select status</option>
                                    <option value="active" {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $vehicle->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                    <option value="available" {{ old('status', $vehicle->status) == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="in_use" {{ old('status', $vehicle->status) == 'in_use' ? 'selected' : '' }}>In Use</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Registration and Insurance -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-file-alt me-2"></i>Registration and Insurance
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="registration_date" class="form-label">Registration Date</label>
                                <input type="date" class="form-control @error('registration_date') is-invalid @enderror" 
                                       id="registration_date" name="registration_date" value="{{ old('registration_date', $vehicle->registration_date) }}">
                                @error('registration_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="insurance_expiry" class="form-label">Insurance Expiry Date</label>
                                <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                       id="insurance_expiry" name="insurance_expiry" value="{{ old('insurance_expiry', $vehicle->insurance_expiry) }}">
                                @error('insurance_expiry')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Additional notes about the vehicle">{{ old('notes', $vehicle->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                 
                </form>
            </x-ui.card>
        </div>
        
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <h5 class="mb-0">Vehicle Information</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Vehicle ID</label>
                        <div class="p-2 bg-light rounded">#{{ $vehicle->id }}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Created</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Last Updated</label>
                        <div class="p-2 bg-light rounded">{{ $vehicle->updated_at->format('M d, Y') }}</div>
                    </div>
                </div>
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
                        <li>Plate number must be unique across the system</li>
                        <li>Capacity should reflect actual passenger limit</li>
                        <li>Changes will affect active reservations</li>
                        <li>Body number is optional but recommended</li>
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
    console.log('🚀 Edit Vehicle with reusable components loaded!');
    
    // Form validation
    const form = document.getElementById('editVehicleForm');
    const capacityInput = document.getElementById('capacity');
    const insuranceExpiryInput = document.getElementById('insurance_expiry');
    
    if (form && capacityInput) {
        // Validate capacity
        capacityInput.addEventListener('change', function() {
            const capacity = parseInt(this.value);
            
            if (capacity < 1) {
                alert('Capacity must be at least 1 passenger.');
                this.value = '';
                this.focus();
            }
        });
        
        // Validate insurance expiry date
        if (insuranceExpiryInput) {
            insuranceExpiryInput.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                
                if (selectedDate <= today) {
                    alert('Insurance expiry date must be after today.');
                    this.value = '';
                    this.focus();
                }
            });
        }
        
        // Form submission validation - only for non-AJAX submissions
        form.addEventListener('submit', function(e) {
            // Skip validation if this is an AJAX submission (handled by modal system)
            if (form.dataset.noAjax !== 'true') {
                return; // Let the modal system handle the submission
            }
            
            const capacity = parseInt(capacityInput.value);
            
            if (capacity < 1) {
                e.preventDefault();
                alert('Capacity must be at least 1 passenger.');
                capacityInput.focus();
                return false;
            }
            
            // Validate insurance expiry if provided
            if (insuranceExpiryInput && insuranceExpiryInput.value) {
                const selectedDate = new Date(insuranceExpiryInput.value);
                const today = new Date();
                
                if (selectedDate <= today) {
                    e.preventDefault();
                    alert('Insurance expiry date must be after today.');
                    insuranceExpiryInput.focus();
                    return false;
                }
            }
        });
    }
});
</script>
@endpush