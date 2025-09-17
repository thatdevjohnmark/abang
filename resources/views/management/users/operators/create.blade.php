@extends('shared.layouts.sidebar')

@section('title', 'Create New Operator')

@section('content')
<div class="container-fluid">
    <!-- Operator Creation Form -->
    <div class="row">
        <!-- Left Section: Form -->
        <div class="col-lg-8">
            <form method="POST" action="{{ route('management.users.operators.store') }}" id="createOperatorForm" data-confirm-label="Create Operator" data-loading-text="Creating...">
                @csrf
                
                <x-ui.card>
                    <x-slot name="header">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-building text-primary me-2"></i>
                            <h5 class="mb-0">Operator Information</h5>
                        </div>
                    </x-slot>   
                       
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Operator Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="Enter company name" required>
                            @error('name')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   placeholder="company@example.com" required>
                            @error('email')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control form-control-sm @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" 
                                   placeholder="+63 912 345 6789" required>
                            @error('phone')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Select status</option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Profile -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-id-badge me-2"></i>Profile
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="address" class="form-label fw-semibold">Profile Description <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control-sm @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="2" placeholder="Brief description about the operator" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Person -->
                    <div class="mb-4">
                        <h6 class="text-primary mb-3 border-bottom pb-2">
                            <i class="fas fa-user-tie me-2"></i>Contact Person
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contact_person_name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm @error('contact_person_name') is-invalid @enderror" 
                                       id="contact_person_name" name="contact_person_name" value="{{ old('contact_person_name') }}" 
                                       placeholder="Contact person name" required>
                                @error('contact_person_name')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="contact_person_phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control-sm @error('contact_person_phone') is-invalid @enderror" 
                                       id="contact_person_phone" name="contact_person_phone" value="{{ old('contact_person_phone') }}" 
                                       placeholder="+63 912 345 6789" required>
                                @error('contact_person_phone')
                                    <div class="invalid-feedback small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit -->

                </x-ui.card>
            </form>
        </div>
        
        <!-- Right Section: Guidelines -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <h5 class="mb-0">Guidelines</h5>
                    </div>
                </x-slot>
                
                <div class="alert alert-info py-2 px-3 small">
                    <h6 class="alert-heading">Quick Tips</h6>
                    <ul class="mb-0 ps-3">
                        <li>Fill all required fields</li>
                        <li>Email & phone must be unique</li>
                        <li>Keep descriptions concise</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning py-2 px-3 small">
                    <h6 class="alert-heading">Important</h6>
                    <ul class="mb-0 ps-3">
                        <li>Email requires verification</li>
                        <li>Phone should include country code</li>
                        <li>Status defines operator's access</li>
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
    console.log('🚀 Operator Creation Form loaded!');
    
    const form = document.getElementById('createOperatorForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating...';
            
            // Add a small delay to show the loading state
            setTimeout(() => {
                // The form will submit normally after this
            }, 100);
        });
        
        // Add form validation feedback
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.checkValidity()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                }
            });
        });
    }
});
</script>
@endpush
