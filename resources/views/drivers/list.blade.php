@extends('layouts.sidebar')

@section('title', 'Driver Management')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                <i class="fas fa-users text-primary fs-5"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold text-dark mb-1">Driver Management</h1>
                <p class="text-muted mb-0">{{ $drivers->total() }} drivers total</p>
            </div>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDriverModal">
            <i class="fas fa-plus me-2"></i>Add Driver
        </button>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('drivers.list') }}" class="row g-3">
                <!-- Search -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control border-start-0" 
                               placeholder="Search drivers..." 
                               value="{{ request('search') }}"
                               aria-label="Search drivers">
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-3">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Filter Button -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i> Filter
                    </button>
                </div>

                <!-- Clear Button -->
                <div class="col-md-2">
                    <a href="{{ route('drivers.list') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times me-2"></i> Clear
                    </a>
                </div>
            </form>

            <!-- Quick Filter Pills -->
            <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('drivers.list', array_merge(request()->except('page'), ['status' => ''])) }}" 
                       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                        All
                    </a>
                    <a href="{{ route('drivers.list', array_merge(request()->except('page'), ['status' => 'active'])) }}" 
                       class="btn btn-sm {{ request('status') == 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Active
                    </a>
                    <a href="{{ route('drivers.list', array_merge(request()->except('page'), ['status' => 'inactive'])) }}" 
                       class="btn btn-sm {{ request('status') == 'inactive' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Inactive
                    </a>
                </div>
                <span class="text-muted small">
                    {{ $drivers->firstItem() ?? 0 }}–{{ $drivers->lastItem() ?? 0 }} of {{ $drivers->total() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Drivers Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-primary fw-semibold">DRIVER</th>
                        <th class="text-primary fw-semibold">CONTACT</th>
                        <th class="text-primary fw-semibold">OPERATOR</th>
                        <th class="text-primary fw-semibold">STATUS</th>
                        <th class="text-primary fw-semibold">JOINED</th>
                        <th class="text-primary fw-semibold">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($driver->profile_image)
                                            <img src="{{ asset('storage/' . $driver->profile_image) }}"
                                                 class="rounded-circle"
                                                 width="40"
                                                 height="40"
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $driver->name }}</div>
                                        <div class="text-muted small">ID: #{{ $driver->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div class="text-dark mb-1">
                                        <i class="fas fa-envelope text-muted me-2"></i>{{ $driver->email }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="fas fa-phone text-muted me-2"></i>{{ $driver->phone ?? 'N/A' }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($driver->operator)
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-1 me-2">
                                            <i class="fas fa-user-cog text-primary"></i>
                                        </div>
                                        <span class="small text-dark">{{ $driver->operator->name }}</span>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                @if($driver->status === 'active')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        <i class="fas fa-circle me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                        <i class="fas fa-circle me-1"></i>Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="text-muted small">
                                    {{ $driver->created_at ? $driver->created_at->format('M j, Y') : 'Unknown' }}
                                </div>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('drivers.show', $driver->id) }}">
                                                <i class="fas fa-eye me-2 text-primary"></i>View Details
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('drivers.edit', $driver->id) }}">
                                                <i class="fas fa-edit me-2 text-primary"></i>Edit Driver
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this driver?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width: 64px; height: 64px;">
                                        <i class="fas fa-users text-primary fs-4"></i>
                                    </div>
                                    <h5 class="text-muted mb-2">No drivers found</h5>
                                    <p class="text-muted mb-3">Get started by adding your first driver.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDriverModal">
                                        <i class="fas fa-plus me-2"></i>Add Driver
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($drivers->hasPages())
            <div class="card-footer bg-white border-0 d-flex justify-content-center py-2">
                {{ $drivers->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

@include('drivers.create')
@endsection

@push('scripts')
<script>
function resetFormErrors() {
    const errorInputs = document.querySelectorAll('.is-invalid');
    errorInputs.forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    const errorDivs = document.querySelectorAll('.text-danger');
    errorDivs.forEach(div => {
        div.textContent = '';
        div.classList.add('d-none');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const driverForm = document.getElementById('createDriverForm');
    if (driverForm) {
        driverForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Reset previous errors
            resetFormErrors();
            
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
                    // Close Bootstrap modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createDriverModal'));
                    if (modal) {
                        modal.hide();
                    }
                    
                    // Show success toast instead of alert
                    const toast = document.createElement('div');
                    toast.className = 'position-fixed top-0 end-0 m-3 alert alert-success alert-dismissible fade show';
                    toast.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>Driver created successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(toast);
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    response.json().then(data => {
                        if (data.errors) {
                            Object.keys(data.errors).forEach(field => {
                                const input = document.querySelector(`[name="${field}"]`);
                                const errorDiv = document.querySelector(`#${field}-error`);
                                
                                if (input) {
                                    input.classList.add('is-invalid');
                                }
                                
                                if (errorDiv) {
                                    errorDiv.textContent = data.errors[field][0];
                                    errorDiv.classList.remove('d-none');
                                }
                            });
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const toast = document.createElement('div');
                toast.className = 'position-fixed top-0 end-0 m-3 alert alert-danger alert-dismissible fade show';
                toast.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>An error occurred. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(toast);
            });
        });
    }
    
    // Reset form when modal is hidden
    const createModal = document.getElementById('createDriverModal');
    if (createModal) {
        createModal.addEventListener('hidden.bs.modal', function() {
            const form = this.querySelector('form');
            if (form) {
                form.reset();
                resetFormErrors();
            }
        });
    }
});
</script>

<style>
.badge {
    font-weight: 500;
    letter-spacing: 0.025em;
}

.table > :not(caption) > * > * {
    border-bottom: 1px solid #f8f9fa;
}

.table tbody tr:hover {
    background-color: #fafbfc;
}

.btn-outline-light:hover {
    background-color: #f8f9fa;
    border-color: #f8f9fa;
}

.dropdown-menu {
    border: 1px solid #e9ecef;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.075);
}

.card {
    transition: all 0.2s ease-in-out;
}

.form-control:focus, .form-select:focus {
    border-color: #495057;
    box-shadow: 0 0 0 0.2rem rgba(73, 80, 87, 0.1);
}
</style>
@endpush