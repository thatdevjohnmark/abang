@extends('layouts.sidebar')

@section('title', 'Driver Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-primary">Driver Details</h1>
            <p class="text-muted mb-0">{{ $driver->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('drivers.edit', $driver->id) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Driver
            </a>
            <a href="{{ route('drivers.list') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>Personal Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Full Name</label>
                            <p class="mb-0">{{ $driver->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Email Address</label>
                            <p class="mb-0">{{ $driver->email }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Phone Number</label>
                            <p class="mb-0">{{ $driver->phone ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Status</label>
                            <p class="mb-0">
                                @if($driver->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($driver->status === 'inactive')
                                    <span class="badge bg-warning">Inactive</span>
                                @else
                                    <span class="badge bg-danger">Banned</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Assigned Operator</label>
                            <p class="mb-0">
                                @if($driver->operator)
                                    {{ $driver->operator->name }}
                                @else
                                    <span class="text-muted">Unassigned</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Joined Date</label>
                            <p class="mb-0">{{ $driver->created_at ? $driver->created_at->format('M j, Y') : 'Unknown' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($driver->vehicles->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-car me-2"></i>Vehicle Information
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($driver->vehicles as $vehicle)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">Vehicle Type</label>
                            <p class="mb-0">{{ ucfirst($vehicle->vehicle_type) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-muted">License Plate</label>
                            <p class="mb-0">{{ $vehicle->plate_number }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('drivers.edit', $driver->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Driver
                        </a>
                        <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this driver?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Delete Driver
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
