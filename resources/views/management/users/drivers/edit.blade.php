@if(!request()->ajax() && !request()->has('modal'))
@extends('shared.layouts.sidebar')

@section('title', 'Edit Driver')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
@endif
            <form method="POST" action="{{ route('management.users.drivers.update', $driver->id) }}" 
                  enctype="multipart/form-data" id="editDriverForm" data-confirm-label="Update Driver">
                @csrf
                @method('PUT')

                <!-- Personal Information -->
                <x-ui.card>
                    <x-slot name="header">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user text-primary me-2"></i>
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                    </x-slot>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $driver->name) }}" 
                                   placeholder="Driver's full name" required>
                            @error('name')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $driver->email) }}" 
                                   placeholder="driver@example.com" required>
                            @error('email')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control form-control-sm @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $driver->phone) }}" 
                                   placeholder="+63 912 345 6789" required>
                            @error('phone')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm @error('status') is-invalid @enderror" name="status" id="status" required>
                                <option value="">Select status</option>
                                @foreach(['active', 'inactive', 'banned'] as $status)
                                    <option value="{{ $status }}" 
                                        {{ old('status', $driver->status) === $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </x-ui.card>

                <!-- Driver Profile -->
                <x-ui.card>
                    <x-slot name="header">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-id-card text-primary me-2"></i>
                            <h5 class="mb-0">Driver Profile</h5>
                        </div>
                    </x-slot>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="operator_id" class="form-label fw-semibold">Assigned Operator <span class="text-danger">*</span></label>
                            @if(auth()->user()->user_type === 'operator')
                                <input type="hidden" name="operator_id" value="{{ auth()->id() }}">
                                <input type="text" class="form-control form-control-sm" value="{{ auth()->user()->name }}" readonly>
                                <small class="text-muted">Driver is assigned to you</small>
                            @else
                                <select class="form-select form-select-sm @error('operator_id') is-invalid @enderror" id="operator_id" name="operator_id" required>
                                    <option value="">Select operator</option>
                                    @foreach($operators as $operator)
                                        <option value="{{ $operator->id }}" 
                                            {{ old('operator_id', $driver->driverProfile->operator_id ?? '') == $operator->id ? 'selected' : '' }}>
                                            {{ $operator->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('operator_id') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="profile_image" class="form-label fw-semibold">Profile Image</label>
                            <input type="file" class="form-control form-control-sm @error('profile_image') is-invalid @enderror" 
                                   id="profile_image" name="profile_image" accept="image/*">
                            @error('profile_image') <div class="invalid-feedback small">{{ $message }}</div> @enderror

                            @if($driver->profile_image_url)
                                <div class="mt-2 d-flex align-items-center">
                                    <small class="text-muted me-2">Current:</small>
                                    <img src="{{ $driver->profile_image_url }}" 
                                         alt="Current profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                </div>
                            @elseif($driver->profile_image)
                                <div class="mt-2 d-flex align-items-center">
                                    <small class="text-muted me-2">Current:</small>
                                    <img src="{{ asset('storage/' . $driver->profile_image) }}" 
                                         alt="Current profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                    <div style="display: none; color: #dc3545; font-size: 0.8rem;">Image not found</div>
                                </div>
                            @else
                                <div class="mt-2 d-flex align-items-center">
                                    <small class="text-muted me-2">Current:</small>
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <small class="text-muted ms-2">No profile image set</small>
                                </div>
                            @endif
                            
                            <!-- Debug info (remove in production) -->
                            @if(config('app.debug'))
                                <div class="mt-1 small text-muted">
                                    <strong>Debug:</strong><br>
                                    profile_image: {{ $driver->profile_image ?? 'null' }}<br>
                                    profile_image_url: {{ $driver->profile_image_url ?? 'null' }}
                                </div>
                            @endif
                        </div>
                    </div>
                </x-ui.card>

                <!-- Emergency Contact -->
                <x-ui.card>
                    <x-slot name="header">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone text-primary me-2"></i>
                            <h5 class="mb-0">Emergency Contact</h5>
                        </div>
                    </x-slot>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="emergency_contact_name" class="form-label fw-semibold">Contact Name</label>
                            <input type="text" class="form-control form-control-sm @error('emergency_contact_name') is-invalid @enderror" 
                                   id="emergency_contact_name" name="emergency_contact_name" 
                                   value="{{ old('emergency_contact_name', $driver->driverProfile->emergency_contact_name ?? '') }}" 
                                   placeholder="Contact person">
                            @error('emergency_contact_name')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="emergency_contact_phone" class="form-label fw-semibold">Contact Phone</label>
                            <input type="tel" class="form-control form-control-sm @error('emergency_contact_phone') is-invalid @enderror" 
                                   id="emergency_contact_phone" name="emergency_contact_phone" 
                                   value="{{ old('emergency_contact_phone', $driver->driverProfile->emergency_contact_phone ?? '') }}" 
                                   placeholder="+63 912 345 6789">
                            @error('emergency_contact_phone')
                                <div class="invalid-feedback small">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </x-ui.card>

                <!-- Actions -->
                <div class="mt-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                    @if(!request()->ajax() && !request()->has('modal'))
                    <a href="{{ route('management.users.drivers.show', $driver->id) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    @endif
                </div>
            </form>
@if(!request()->ajax() && !request()->has('modal'))
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <h5 class="mb-0">Driver Information</h5>
                    </div>
                </x-slot>
                
                <div class="small">
                    <p class="mb-2"><strong>ID:</strong> #{{ $driver->id }}</p>
                    <p class="mb-2"><strong>Created:</strong> {{ $driver->created_at ? $driver->created_at->format('M d, Y H:i') : 'Unknown' }}</p>
                    <p class="mb-0"><strong>Last Updated:</strong> {{ $driver->updated_at ? $driver->updated_at->format('M d, Y H:i') : 'Never updated' }}</p>
                </div>
            </x-ui.card>

            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        <h5 class="mb-0">Important Notes</h5>
                    </div>
                </x-slot>
                
                <ul class="small mb-0 ps-3">
                    <li>Email and license number must be unique</li>
                    <li>License expiry must be in the future</li>
                    <li>Updating may affect active reservations</li>
                </ul>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const licenseExpiryInput = document.getElementById('license_expiry');

    // Validate expiry
    licenseExpiryInput?.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        if (selectedDate <= today) {
            alert('License expiry date must be in the future.');
            this.value = '';
            this.focus();
        }
    });

    // Live image preview
    const profileImageInput = document.getElementById('profile_image');
    profileImageInput?.addEventListener('change', e => {
        const file = e.target.files[0];
        if (file) console.log('New image selected:', file.name);
    });
});
</script>
@endpush
