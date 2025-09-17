<!-- Loading Modal Demo Component -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-spinner me-2"></i>Loading Modal Demo
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-4">Click any of these buttons to see the loading modal in action:</p>
        
        <div class="row g-3">
            <div class="col-md-6">
                <h6>Button Loading States</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-primary" onclick="simulateAction('Create', 2000)">
                        <i class="fas fa-plus me-1"></i>Create New Item
                    </button>
                    <button type="button" class="btn btn-success" onclick="simulateAction('Save', 1500)">
                        <i class="fas fa-save me-1"></i>Save Changes
                    </button>
                    <button type="button" class="btn btn-warning" onclick="simulateAction('Update', 1800)">
                        <i class="fas fa-edit me-1"></i>Update Record
                    </button>
                    <button type="button" class="btn btn-danger" onclick="simulateAction('Delete', 1200)">
                        <i class="fas fa-trash me-1"></i>Delete Item
                    </button>
                </div>
            </div>
            
            <div class="col-md-6">
                <h6>Manual Loading Control</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-info" onclick="showCustomLoading()">
                        <i class="fas fa-cog me-1"></i>Show Custom Loading
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="hideLoading()">
                        <i class="fas fa-times me-1"></i>Hide Loading
                    </button>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <h6>Form with Loading</h6>
                <form id="demoForm" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label for="demoName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="demoName" name="name" placeholder="Enter name">
                    </div>
                    <div class="col-md-6">
                        <label for="demoEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="demoEmail" name="email" placeholder="Enter email">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Submit Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="mt-4">
            <h6>Features</h6>
            <ul class="list-unstyled">
                <li><i class="fas fa-check text-success me-2"></i>Automatic loading detection for action buttons</li>
                <li><i class="fas fa-check text-success me-2"></i>Form submission loading overlay</li>
                <li><i class="fas fa-check text-success me-2"></i>AJAX request loading modal</li>
                <li><i class="fas fa-check text-success me-2"></i>Manual loading control functions</li>
                <li><i class="fas fa-check text-success me-2"></i>Customizable loading messages</li>
                <li><i class="fas fa-check text-success me-2"></i>Automatic timeout protection</li>
            </ul>
        </div>
    </div>
</div>

<script>
// Demo functions for testing loading modal
function simulateAction(action, duration) {
    showLoading('Processing...', `${action} in progress...`);
    
    setTimeout(() => {
        hideLoading();
        // Show success message
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Success',
                message: `${action} completed successfully!`,
                type: 'success',
                icon: 'fas fa-check-circle'
            });
        } else {
            alert(`${action} completed successfully!`);
        }
    }, duration);
}

function showCustomLoading() {
    showLoading('Custom Operation', 'Performing a custom operation...');
    
    setTimeout(() => {
        hideLoading();
    }, 3000);
}

// Demo form handler
document.getElementById('demoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    showLoading('Submitting Form', 'Please wait while we process your form...');
    
    setTimeout(() => {
        hideLoading();
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Form Submitted',
                message: 'Your form has been submitted successfully!',
                type: 'success',
                icon: 'fas fa-check-circle'
            });
        } else {
            alert('Form submitted successfully!');
        }
        this.reset();
    }, 2000);
});
</script>
