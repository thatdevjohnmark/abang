



<!-- Driver Creation Modal -->
<div id="createDriverModal" class="modal fade" tabindex="-1" aria-labelledby="createDriverModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createDriverModalLabel">
                    <i class="fas fa-user-plus me-2"></i>
                    Create New Driver
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body">
                <form id="createDriverForm" action="{{ route('drivers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Personal Information Section -->
                    <div>
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user me-2"></i>
                            Personal Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Full Name *</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       required 
                                       value="{{ old('name') }}" 
                                       placeholder="Enter driver's full name"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="name-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       required 
                                       value="{{ old('email') }}" 
                                       placeholder="driver@example.com"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="email-error"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password *</label>
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       required 
                                       placeholder="Minimum 6 characters"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="password-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                                <input type="password" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required 
                                       placeholder="Re-enter password"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="password_confirmation-error"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="text" 
                                       id="phone" 
                                       name="phone" 
                                       required 
                                       value="{{ old('phone') }}" 
                                       placeholder="09XX-XXX-XXXX"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="phone-error"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select id="status" 
                                        name="status" 
                                        required
                                        class="form-select">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <div class="text-danger small mt-1 d-none" id="status-error"></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="profile_image" class="form-label">Profile Picture</label>
                                <input type="file" 
                                       id="profile_image" 
                                       name="profile_image" 
                                       accept="image/*"
                                       class="form-control">
                                <p class="text-muted small mt-1">Optional - JPG, PNG, GIF (max 2MB)</p>
                                <div class="text-danger small mt-1 d-none" id="profile_image-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Vehicle Information Section -->
                    <div class="mt-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-car me-2"></i>
                            Vehicle Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_type" class="form-label">Vehicle Type *</label>
                                <select id="vehicle_type" 
                                        name="vehicle_type" 
                                        required
                                        class="form-select">
                                    <option value="">Select vehicle type</option>
                                    <option value="motorcycle" {{ old('vehicle_type') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                    <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                    <option value="van" {{ old('vehicle_type') == 'van' ? 'selected' : '' }}>Van</option>
                                    <option value="truck" {{ old('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                </select>
                                <div class="text-danger small mt-1 d-none" id="vehicle_type-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="license_plate" class="form-label">License Plate *</label>
                                <input type="text" 
                                       id="license_plate" 
                                       name="license_plate" 
                                       required 
                                       value="{{ old('license_plate') }}" 
                                       placeholder="ABC-123"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="license_plate-error"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_model" class="form-label">Vehicle Model</label>
                                <input type="text" 
                                       id="vehicle_model" 
                                       name="vehicle_model" 
                                       value="{{ old('vehicle_model') }}" 
                                       placeholder="e.g., Honda Civic, Toyota Vios"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="vehicle_model-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_color" class="form-label">Vehicle Color</label>
                                <input type="text" 
                                       id="vehicle_color" 
                                       name="vehicle_color" 
                                       value="{{ old('vehicle_color') }}" 
                                       placeholder="e.g., White, Black, Red"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="vehicle_color-error"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information Section -->
                    <div class="mt-4">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Additional Information
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="operator_id" class="form-label">Assign to Operator</label>
                                <select id="operator_id" 
                                        name="operator_id" 
                                        class="form-select">
                                    <option value="">Select operator (optional)</option>
                                    @foreach($operators ?? [] as $operator)
                                        <option value="{{ $operator->id }}" {{ old('operator_id') == $operator->id ? 'selected' : '' }}>
                                            {{ $operator->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="text-danger small mt-1 d-none" id="operator_id-error"></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="emergency_contact" class="form-label">Emergency Contact</label>
                                <input type="text" 
                                       id="emergency_contact" 
                                       name="emergency_contact" 
                                       value="{{ old('emergency_contact') }}" 
                                       placeholder="Emergency contact number"
                                       class="form-control">
                                <div class="text-danger small mt-1 d-none" id="emergency_contact-error"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" 
                                      name="address" 
                                      rows="3"
                                      placeholder="Enter driver's address"
                                      class="form-control">{{ old('address') }}</textarea>
                            <div class="text-danger small mt-1 d-none" id="address-error"></div>
                        </div>
                    </div>

                    <!-- Information Alert -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> This driver will be able to access the mobile app and receive ride requests.
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" 
                        class="btn btn-secondary" 
                        data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Cancel
                </button>
                <button type="submit" 
                        form="createDriverForm" 
                        class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>
                    Create Driver
                </button>
            </div>
        </div>
    </div>
</div>