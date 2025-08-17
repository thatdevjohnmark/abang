@extends('layouts.sidebar')

@section('title', 'Test Modals')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center align-items-center" style="min-height: 60vh;">
                <div class="text-center">
                    <h2 class="mb-4">Test Modal Forms</h2>
                    <p class="text-muted mb-4">Click the buttons below to test the modal forms</p>
                    
                    <div class="d-flex gap-3 justify-content-center">
                        <!-- Driver Modal Trigger -->
                        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createDriverModal">
                            <i class="fas fa-user-plus me-2"></i>
                            Create Driver
                        </button>
                        
                        <!-- Operator Modal Trigger -->
                        <button type="button" class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
                            <i class="fas fa-user-cog me-2"></i>
                            Create Operator
                        </button>
                    </div>
                    
                    <!-- Test Bootstrap Modal Functionality -->
                    <div class="mt-4">
                        <button type="button" class="btn btn-info" onclick="testBootstrap()">
                            Test Bootstrap JS
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include the modals -->
@include('modals.create-forms')

<script>
function testBootstrap() {
    if (typeof bootstrap !== 'undefined') {
        alert('Bootstrap JS is loaded and working!');
    } else {
        alert('Bootstrap JS is not loaded!');
    }
}

// Test modal opening programmatically
function openDriverModal() {
    const modal = new bootstrap.Modal(document.getElementById('createDriverModal'));
    modal.show();
}

function openOperatorModal() {
    const modal = new bootstrap.Modal(document.getElementById('createOperatorModal'));
    modal.show();
}

// Debug modal events
document.addEventListener('DOMContentLoaded', function() {
    const driverModal = document.getElementById('createDriverModal');
    const operatorModal = document.getElementById('createOperatorModal');
    
    if (driverModal) {
        driverModal.addEventListener('show.bs.modal', function () {
            console.log('Driver modal is about to show');
        });
        
        driverModal.addEventListener('shown.bs.modal', function () {
            console.log('Driver modal is now visible');
        });
        
        driverModal.addEventListener('hide.bs.modal', function () {
            console.log('Driver modal is about to hide');
        });
    } else {
        console.error('Driver modal not found!');
    }
    
    if (operatorModal) {
        operatorModal.addEventListener('show.bs.modal', function () {
            console.log('Operator modal is about to show');
        });
        
        operatorModal.addEventListener('shown.bs.modal', function () {
            console.log('Operator modal is now visible');
        });
        
        operatorModal.addEventListener('hide.bs.modal', function () {
            console.log('Operator modal is about to hide');
        });
    } else {
        console.error('Operator modal not found!');
    }
    
    console.log('Modal debug script loaded');
});
</script>
@endsection
