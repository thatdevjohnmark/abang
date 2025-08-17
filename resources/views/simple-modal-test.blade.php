@extends('layouts.sidebar')

@section('title', 'Simple Modal Test')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="text-center mt-5">
                <h2 class="mb-4">Simple Modal Test</h2>
                <p class="text-muted mb-4">Testing basic Bootstrap modal functionality</p>
                
                <!-- Test Button -->
                <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#testModal">
                    <i class="fas fa-rocket me-2"></i>
                    Open Test Modal
                </button>
                
                <!-- Direct Driver Modal Button -->
                <button type="button" class="btn btn-success btn-lg ms-3" data-bs-toggle="modal" data-bs-target="#createDriverModal">
                    <i class="fas fa-user-plus me-2"></i>
                    Open Driver Modal
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Simple Test Modal -->
<div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="testModalLabel">Test Modal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>This is a simple test modal to verify Bootstrap is working correctly.</p>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    If you can see this modal, Bootstrap JS is working!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Simplified Driver Modal (without complex JS) -->
<div class="modal fade" id="createDriverModal" tabindex="-1" aria-labelledby="createDriverModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border-radius: 15px; border: none;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0072AE 0%, #4CC4E3 100%); border-radius: 15px 15px 0 0; border: none;">
                <h5 class="modal-title fw-bold" id="createDriverModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Create New Driver
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <form action="{{ route('drivers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Personal Information Section -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter driver's full name">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required placeholder="driver@example.com">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" required placeholder="Minimum 6 characters">
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm Password *</label>
                            <input type="password" class="form-control" name="password_confirmation" required placeholder="Re-enter password">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="text" class="form-control" name="phone" required placeholder="09XX-XXX-XXXX">
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status *</label>
                            <select class="form-select" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="profile_image" class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" name="profile_image" accept="image/*">
                        </div>
                    </div>

                    <!-- Vehicle Information Section -->
                    <hr class="my-3">
                    <h6 class="mb-3 text-muted">Vehicle Information</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="vehicle_type" class="form-label">Vehicle Type</label>
                            <input type="text" class="form-control" name="vehicle_type" value="Modern Jeep" readonly style="background-color: #f8f9fa;">
                            <div class="form-text">Fixed vehicle type</div>
                        </div>
                        <div class="col-md-4">
                            <label for="plate_number" class="form-label">Plate Number *</label>
                            <input type="text" class="form-control" name="plate_number" required placeholder="ABC-123" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label for="capacity" class="form-label">Capacity *</label>
                            <input type="number" class="form-control" name="capacity" required min="1" max="50" placeholder="14">
                            <div class="form-text">Max passengers</div>
                        </div>
                    </div>
                    
                    <div class="modal-footer bg-light border-top mt-4" style="border-radius: 0 0 15px 15px; margin: 0 -1rem -1rem -1rem; padding: 1rem;">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #0072AE 0%, #4CC4E3 100%); border: none;">
                            <i class="fas fa-save me-1"></i>Create Driver
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Simple modal test page loaded');
    
    // Test if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        console.log('Bootstrap is loaded and available');
    } else {
        console.error('Bootstrap is NOT loaded!');
        alert('Bootstrap JS is not loaded! Please check the layout file.');
    }
    
    // Test modal events
    const testModal = document.getElementById('testModal');
    if (testModal) {
        testModal.addEventListener('show.bs.modal', function () {
            console.log('Test modal is opening');
        });
        
        testModal.addEventListener('shown.bs.modal', function () {
            console.log('Test modal is now visible');
        });
    }
    
    const driverModal = document.getElementById('createDriverModal');
    if (driverModal) {
        driverModal.addEventListener('show.bs.modal', function () {
            console.log('Driver modal is opening');
        });
        
        driverModal.addEventListener('shown.bs.modal', function () {
            console.log('Driver modal is now visible');
        });
    }
});
</script>
@endsection
