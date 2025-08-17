@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1 fw-bold text-primary">Operator Dashboard</h1>
            <p class="text-muted mb-0">Manage your assigned drivers</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Drivers</h6>
                        <h3 class="card-title mb-0 fw-bold text-primary">{{ $totalDrivers }}</h3>
                        <small class="text-muted">Assigned to you</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Active Drivers</h6>
                        <h3 class="card-title mb-0 fw-bold text-success">{{ $activeDrivers }}</h3>
                        <small class="text-muted">Currently active</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Online Drivers</h6>
                        <h3 class="card-title mb-0 fw-bold text-warning">{{ $onlineDrivers }}</h3>
                        <small class="text-muted">Reporting location</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Inactive Drivers</h6>
                        <h3 class="card-title mb-0 fw-bold text-danger">{{ $inactiveDrivers }}</h3>
                        <small class="text-muted">Not active</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="my-4">
        @include('partials.map', ['drivers' => $drivers])
    </div>


</div>

@include('drivers.create')
@endsection

@push('scripts')
<script>
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        const form = modal.querySelector('form');
        if (form) {
            form.reset();
            const errorInputs = form.querySelectorAll('.border-red-300');
            errorInputs.forEach(input => {
                input.classList.remove('border-red-300');
                input.classList.add('border-slate-200');
            });
            const errorDivs = form.querySelectorAll('.text-red-600');
            errorDivs.forEach(div => {
                div.textContent = '';
                div.classList.add('hidden');
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const driverForm = document.getElementById('createDriverForm');
    if (driverForm) {
        driverForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (response.ok) {
                    closeModal('createDriverModal');
                    alert('Driver created successfully!');
                    window.location.reload();
                } else {
                    response.json().then(data => {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(field => {
                                const input = document.querySelector(`[name="${field}"]`);
                                const errorDiv = document.querySelector(`#${field}-error`);
                                if (input) {
                                    input.classList.remove('border-slate-200');
                                    input.classList.add('border-red-300');
                                }
                                if (errorDiv) {
                                    errorDiv.textContent = data.errors[field][0];
                                    errorDiv.classList.remove('hidden');
                                }
                            });
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while creating the driver.');
            });
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-backdrop')) {
            const modalId = e.target.getAttribute('id');
            closeModal(modalId);
        }
    });
});
</script>
@endpush
