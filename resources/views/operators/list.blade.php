@extends('layouts.sidebar')

@section('title', 'Operator Management')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                <i class="fas fa-user-cog text-primary fs-5"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold text-dark mb-1">Operator Management</h1>
                <p class="text-muted mb-0">{{ $operators->total() }} operators total</p>
            </div>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
            <i class="fas fa-plus me-2"></i>Add Operator
        </button>
    </div>

    <!-- Filters and Search -->
    <div class="card mb-4">
        <div class="card-body">
            <!-- Filter Form -->
            <form method="GET" action="{{ route('operators.list') }}" class="row g-3">
                <!-- Search -->
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               class="form-control border-start-0" 
                               placeholder="Search operators..." 
                               value="{{ request('search') }}"
                               aria-label="Search operators">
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
                    <a href="{{ route('operators.list') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times me-2"></i> Clear
                    </a>
                </div>
            </form>

            <!-- Quick Filter Pills -->
            <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('operators.list', array_merge(request()->except('page'), ['status' => ''])) }}" 
                       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                        All
                    </a>
                    <a href="{{ route('operators.list', array_merge(request()->except('page'), ['status' => 'active'])) }}" 
                       class="btn btn-sm {{ request('status') == 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Active
                    </a>
                    <a href="{{ route('operators.list', array_merge(request()->except('page'), ['status' => 'inactive'])) }}" 
                       class="btn btn-sm {{ request('status') == 'inactive' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Inactive
                    </a>
                </div>
                <span class="text-muted small">
                    {{ $operators->firstItem() ?? 0 }}–{{ $operators->lastItem() ?? 0 }} of {{ $operators->total() }}
                </span>
            </div>
        </div>
    </div>

    <!-- Operators Table -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-primary fw-semibold">OPERATOR</th>
                        <th class="text-primary fw-semibold">CONTACT</th>
                        <th class="text-primary fw-semibold">ROLE</th>
                        <th class="text-primary fw-semibold">STATUS</th>
                        <th class="text-primary fw-semibold">LAST UPDATED</th>
                        <th class="text-primary fw-semibold">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operators as $operator)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        @if($operator->profile_picture)
                                            <img src="{{ asset('storage/' . $operator->profile_picture) }}"
                                                 class="rounded-circle"
                                                 width="40"
                                                 height="40"
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-cog text-primary"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $operator->name }}</div>
                                        <div class="text-muted small">ID: #{{ $operator->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div class="text-dark mb-1">
                                        <i class="fas fa-envelope text-muted me-2"></i>{{ $operator->email }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="fas fa-phone text-muted me-2"></i>{{ $operator->phone ?? 'N/A' }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($operator->role === 'superadmin')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                                        <i class="fas fa-crown me-1"></i>Superadmin
                                    </span>
                                @else
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                        <i class="fas fa-user-cog me-1"></i>Operator
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($operator->status === 'active')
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
                                    {{ $operator->updated_at ? $operator->updated_at->format('M j, Y') : 'Unknown' }}
                                </div>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editOperatorModal-{{ $operator->id }}">
                                                <i class="fas fa-edit me-2 text-primary"></i>Edit Operator
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('operators.destroy', $operator->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this operator?');">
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
                                        <i class="fas fa-user-cog text-primary fs-4"></i>
                                    </div>
                                    <h5 class="text-muted mb-2">No operators found</h5>
                                    <p class="text-muted mb-3">Get started by adding your first operator.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
                                        <i class="fas fa-plus me-2"></i>Add Operator
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($operators->hasPages())
            <div class="card-footer bg-white border-0 d-flex justify-content-center py-3">
                {{ $operators->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Include the Operator Creation Modal -->
@include('operators.create')

<!-- Include Edit Modals -->
@foreach($operators as $operator)
    @include('operators.edit', ['operator' => $operator])
@endforeach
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
    const operatorForm = document.getElementById('createOperatorForm');
    if (operatorForm) {
        operatorForm.addEventListener('submit', function(e) {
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
                    const modal = bootstrap.Modal.getInstance(document.getElementById('createOperatorModal'));
                    if (modal) {
                        modal.hide();
                    }
                    
                    // Show success toast
                    const toast = document.createElement('div');
                    toast.className = 'position-fixed top-0 end-0 m-3 alert alert-success alert-dismissible fade show';
                    toast.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>Operator created successfully!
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
                                const errorDiv = document.querySelector(`#op_${field}-error`);
                                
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
    const createModal = document.getElementById('createOperatorModal');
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
@endpush