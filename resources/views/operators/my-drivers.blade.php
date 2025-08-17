@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1 fw-bold text-primary">My Drivers</h1>
            <p class="text-muted mb-0">Drivers assigned to {{ $operator->name }}</p>
        </div>
        <button type="button" class="btn btn-success" onclick="openModal('createDriverModal')">
            <i class="fas fa-user-plus me-1"></i> Add Driver
        </button>
    </div>

    <div class="card shadow border-0">
        <div class="card-body">
            <form method="GET" action="{{ route('operator.drivers') }}" class="row g-2 mb-4 align-items-end">
                <div class="col-md-4">
                    <div class="input-group shadow-sm rounded">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, or phone" value="{{ request('search') }}" style="border-radius: 0 0.5rem 0.5rem 0;">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label small text-muted mb-1">Status</label>
                    <select name="status" id="status" class="form-select shadow-sm rounded-pill">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>Banned</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('operator.drivers') }}" class="btn btn-outline-secondary w-100 shadow-sm">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Driver</th>
                            <th>Contact Info</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($driver->profile_image)
                                            <img src="{{ asset('storage/' . $driver->profile_image) }}" class="rounded-circle me-3 border" width="40" height="40" style="object-fit:cover;" alt="Profile">
                                        @else
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3 border" style="width:40px;height:40px;">
                                                <i class="fas fa-user text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $driver->name }}</div>
                                            <div class="text-muted small">ID: {{ $driver->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small text-dark">
                                        <i class="fas fa-envelope text-muted me-2"></i>{{ $driver->email }}
                                    </div>
                                    <div class="small text-muted">
                                        <i class="fas fa-phone text-muted me-2"></i>{{ $driver->phone ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    @if($driver->vehicles->count() > 0)
                                        @foreach($driver->vehicles as $vehicle)
                                            <div class="mb-1">
                                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ $vehicle->vehicle_type }}</span>
                                                <span class="text-muted small ms-1">{{ $vehicle->plate_number }}</span>
                                            </div>
                                            <div class="text-muted small">Capacity: {{ $vehicle->capacity }} seats</div>
                                        @endforeach
                                    @else
                                        <span class="text-muted small">No vehicle assigned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($driver->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($driver->status == 'inactive')
                                        <span class="badge bg-warning text-dark">Inactive</span>
                                    @else
                                        <span class="badge bg-danger">Banned</span>
                                    @endif
                                </td>
                                <td>
                                    @if($driver->location)
                                        <span class="badge bg-success-subtle text-success-emphasis"><i class="fas fa-map-marker-alt me-1"></i> Online</span>
                                        <div class="text-muted small mt-1">{{ $driver->location->latitude }}, {{ $driver->location->longitude }}</div>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis"><i class="fas fa-map-marker-alt me-1"></i> Offline</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="text-warning me-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $driver->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-muted small">({{ $driver->rating }})</span>
                                    </div>
                                </td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye me-1"></i> View
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-history me-1"></i> History
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No drivers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($drivers->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $drivers->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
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


