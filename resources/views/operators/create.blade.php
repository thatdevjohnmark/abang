
<!-- Operator Creation Modal -->
<div id="createOperatorModal" class="modal fade" tabindex="-1" aria-labelledby="createOperatorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="createOperatorModalLabel">
                <i class="fas fa-user-cog me-2"></i>
                Create New Operator
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body">
            <form id="createOperatorForm" action="{{ route('operators.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Personal Information Section -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-user text-primary me-2"></i>
                        Personal Information
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="op_name" class="form-label">Full Name *</label>
                            <input type="text" 
                                   id="op_name" 
                                   name="name" 
                                   required 
                                   value="{{ old('name') }}" 
                                   placeholder="Enter operator's full name"
                                   class="form-control">
                            <div class="text-danger small mt-1 d-none" id="op_name-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="op_email" class="form-label">Email Address *</label>
                            <input type="email" 
                                   id="op_email" 
                                   name="email" 
                                   required 
                                   value="{{ old('email') }}" 
                                   placeholder="operator@example.com"
                                   class="form-control">
                            <div class="text-danger small mt-1 d-none" id="op_email-error"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="op_password" class="form-label">Password *</label>
                            <input type="password" 
                                   id="op_password" 
                                   name="password" 
                                   required 
                                   placeholder="Minimum 6 characters"
                                   class="form-control">
                            <div class="text-danger small mt-1 d-none" id="op_password-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="op_password_confirmation" class="form-label">Confirm Password *</label>
                            <input type="password" 
                                   id="op_password_confirmation" 
                                   name="password_confirmation" 
                                   required 
                                   placeholder="Re-enter password"
                                   class="form-control">
                            <div class="text-danger small mt-1 d-none" id="op_password_confirmation-error"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="op_status" class="form-label">Status *</label>
                            <select id="op_status" 
                                    name="status" 
                                    required
                                    class="form-select">
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <div class="text-danger small mt-1 d-none" id="op_status-error"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="op_profile_picture" class="form-label">Profile Picture</label>
                            <input type="file" 
                                   id="op_profile_picture" 
                                   name="profile_picture" 
                                   accept="image/*"
                                   class="form-control">
                            <p class="text-muted small mt-1">Optional - JPG, PNG, GIF (max 2MB)</p>
                            <div class="text-danger small mt-1 d-none" id="op_profile_picture-error"></div>
                        </div>
                    </div>

                    <!-- Role Information -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> This operator will have access to manage drivers and view system reports.
                    </div>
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
                    form="createOperatorForm" 
                    class="btn btn-primary">
                <i class="fas fa-save me-1"></i>
                Create Operator
            </button>
        </div>
    </div>
</div>
</div>