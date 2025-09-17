@extends('shared.layouts.sidebar')

@section('title', 'Create New Driver')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Create New Driver',
        'subtitle' => 'Add a new driver to the system',
        'actions' => [
            [
                'text' => 'Back to Drivers',
                'icon' => 'fa-arrow-left',
                'href' => route('management.users.drivers.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Driver Creation Form -->
    <div class="row">
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-plus text-primary me-2"></i>
                        <h5 class="mb-0">Driver Information</h5>
                    </div>
                </x-slot>
                
                <form method="POST" action="{{ route('management.users.drivers.store') }}" enctype="multipart/form-data" id="createDriverForm" data-confirm-label="Create Driver">
                    @csrf
                    
                    <!-- Personal Information -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-user me-2"></i>Personal Information
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Driver's full name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="driver@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" 
                                       placeholder="+63 912 345 6789" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">Select status</option>
                                    <option value="active" {{ (old('status') == 'active' ? 'selected' : '') }}>Active</option>
                                    <option value="inactive" {{ (old('status') == 'inactive' ? 'selected' : '') }}>Inactive</option>
                                    <option value="banned" {{ (old('status') == 'banned' ? 'selected' : '') }}>Banned</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Driver Profile -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-id-card me-2"></i>Driver Profile
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="license_number" class="form-label">License Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('license_number') is-invalid @enderror" 
                                       id="license_number" name="license_number" value="{{ old('license_number') }}" 
                                       placeholder="Enter license number" required>
                                @error('license_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="license_expiry" class="form-label">License Expiry <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('license_expiry') is-invalid @enderror" 
                                       id="license_expiry" name="license_expiry" value="{{ old('license_expiry') }}" required>
                                @error('license_expiry')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="operator_id" class="form-label">Assigned Operator <span class="text-danger">*</span></label>
                                @if(auth()->user()->user_type === 'operator')
                                    <input type="hidden" name="operator_id" value="{{ auth()->id() }}">
                                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                                    <small class="text-muted">Drivers will be assigned to you automatically</small>
                                @else
                                    <select class="form-select @error('operator_id') is-invalid @enderror" 
                                            id="operator_id" name="operator_id" required>
                                        <option value="">Select operator</option>
                                        @foreach($operators as $operator)
                                            <option value="{{ $operator->id }}" {{ (old('operator_id') == $operator->id ? 'selected' : '') }}>
                                                {{ $operator->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('operator_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            
                            <div class="col-md-6">
                                <label for="profile_image" class="form-label">Profile Image</label>
                                <input type="file" class="form-control @error('profile_image') is-invalid @enderror" 
                                       id="profile_image" name="profile_image" accept="image/*">
                                @error('profile_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Emergency Contact -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-phone me-2"></i>Emergency Contact
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="emergency_contact_name" class="form-label">Emergency Contact Name</label>
                                <input type="text" class="form-control @error('emergency_contact_name') is-invalid @enderror" 
                                       id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" 
                                       placeholder="Emergency contact name">
                                @error('emergency_contact_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="emergency_contact_phone" class="form-label">Emergency Contact Phone</label>
                                <input type="tel" class="form-control @error('emergency_contact_phone') is-invalid @enderror" 
                                       id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" 
                                       placeholder="+63 912 345 6789">
                                @error('emergency_contact_phone')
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
                        <h5 class="mb-0">Driver Guidelines</h5>
                    </div>
                </x-slot>
                
                <div class="alert alert-info">
                    <h6 class="alert-heading">Driver Creation Tips</h6>
                    <ul class="mb-0">
                        <li>Ensure all required fields are filled</li>
                        <li>License number must be unique</li>
                        <li>License expiry date must be in the future</li>
                        <li>Assign driver to an operator</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <h6 class="alert-heading">Important Notes</h6>
                    <ul class="mb-0">
                        <li>Email must be unique across the system</li>
                        <li>Phone number should include country code</li>
                        <li>Profile image is optional but recommended</li>
                        <li>Emergency contact information is optional</li>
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
    console.log('🚀 Create Driver with reusable components loaded!');
    
    // Form validation
    const form = document.getElementById('createDriverForm');
    const licenseExpiryInput = document.getElementById('license_expiry');
    
    if (form && licenseExpiryInput) {
        // Validate license expiry date
        licenseExpiryInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            
            if (selectedDate <= today) {
                alert('License expiry date must be in the future.');
                this.value = '';
                this.focus();
            }
        });
        
        // Form submission validation
        form.addEventListener('submit', function(e) {
            const licenseExpiry = new Date(licenseExpiryInput.value);
            const today = new Date();
            
            if (licenseExpiry <= today) {
                e.preventDefault();
                alert('License expiry date must be in the future.');
                licenseExpiryInput.focus();
                return false;
            }
        });
    }
    
    // Image preview
    const profileImageInput = document.getElementById('profile_image');
    if (profileImageInput) {
        profileImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add image preview functionality here
                    console.log('Image selected:', file.name);
                };
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endpush