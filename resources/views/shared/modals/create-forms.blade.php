<!-- Enhanced Modal Styling -->
<style>
/* Bootstrap Modal Enhancements */
.modal-backdrop {
    background-color: rgba(26, 26, 26, 0.7);
    backdrop-filter: blur(5px);
}

.modal.fade .modal-dialog {
    transition: transform 0.4s ease-out;
    transform: translate(0, -50px) scale(0.95);
}

.modal.show .modal-dialog {
    transform: translate(0, 0) scale(1);
}

.modal-content {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
}

.form-control:focus, .form-select:focus {
    border-color: #0072AE;
    box-shadow: 0 0 0 0.2rem rgba(0, 114, 174, 0.15);
}

.form-control.is-invalid, .form-select.is-invalid {
    border-color: #E51B1F;
    box-shadow: 0 0 0 0.2rem rgba(229, 27, 31, 0.15);
}

.invalid-feedback {
    color: #E51B1F;
    font-size: 0.875rem;
}

.btn:hover {
    transform: translateY(-1px);
    transition: all 0.2s ease;
}
</style>

<!-- Include both modal forms -->
@include('superadmin.drivers.create')
@include('superadmin.operators.create')

<!-- Modal Form JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Driver Form Submission
    const driverForm = document.getElementById('createDriverForm');
    if (driverForm) {
        driverForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            clearFormErrors('createDriverForm');
            
            // Submit form via AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal and show success message
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createDriverModal'));
                    modal.hide();
                    
                    // Reset form
                    driverForm.reset();
                    
                    // Show success message (you can customize this)
                    showSuccessMessage('Driver created successfully!');
                    
                    // Refresh the drivers list if on the drivers page
                    if (typeof refreshDriversList === 'function') {
                        refreshDriversList();
                    }
                } else {
                    // Show validation errors
                    showFormErrors(data.errors, 'createDriverForm');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('An error occurred while creating the driver.');
            });
        });
    }
    
    // Handle Operator Form Submission
    const operatorForm = document.getElementById('createOperatorForm');
    if (operatorForm) {
        operatorForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            clearFormErrors('createOperatorForm');
            
            // Submit form via AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal and show success message
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createOperatorModal'));
                    modal.hide();
                    
                    // Reset form
                    operatorForm.reset();
                    
                    // Show success message
                    showSuccessMessage('Operator created successfully!');
                    
                    // Refresh the operators list if on the operators page
                    if (typeof refreshOperatorsList === 'function') {
                        refreshOperatorsList();
                    }
                } else {
                    // Show validation errors
                    showFormErrors(data.errors, 'createOperatorForm');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorMessage('An error occurred while creating the operator.');
            });
        });
    }
    
    // Clear form errors
    function clearFormErrors(formId) {
        const form = document.getElementById(formId);
        const errorElements = form.querySelectorAll('.invalid-feedback');
        const inputElements = form.querySelectorAll('.form-control, .form-select');
        
        errorElements.forEach(element => {
            element.textContent = '';
        });
        
        inputElements.forEach(element => {
            element.classList.remove('is-invalid');
        });
    }
    
    // Show form validation errors
    function showFormErrors(errors, formId) {
        const form = document.getElementById(formId);
        
        Object.keys(errors).forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            const errorElement = form.querySelector(`#${field.replace('_', '_')}-error`) || 
                               form.querySelector(`#${formId === 'createOperatorForm' ? 'op_' : ''}${field}-error`);
            
            if (input) {
                input.classList.add('is-invalid');
            }
            
            if (errorElement) {
                errorElement.textContent = errors[field][0];
            }
        });
    }
    
    // Show success message
    function showSuccessMessage(message) {
        // You can customize this to use your preferred notification system
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                timer: 3000,
                showConfirmButton: false
            });
        } else {
            alert(message);
        }
    }
    
    // Show error message
    function showErrorMessage(message) {
        // You can customize this to use your preferred notification system
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: message
            });
        } else {
            alert(message);
        }
    }
    
    // Reset forms when modals are closed
    document.getElementById('createDriverModal').addEventListener('hidden.bs.modal', function () {
        clearFormErrors('createDriverForm');
        document.getElementById('createDriverForm').reset();
    });
    
    document.getElementById('createOperatorModal').addEventListener('hidden.bs.modal', function () {
        clearFormErrors('createOperatorForm');
        document.getElementById('createOperatorForm').reset();
    });
});
</script>

<!-- Example buttons to trigger modals (you can place these anywhere) -->
<!-- 
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDriverModal">
    Create New Driver
</button>

<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
    Create New Operator
</button>
-->
