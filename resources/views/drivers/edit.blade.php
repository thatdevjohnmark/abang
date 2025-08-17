@extends('layouts.sidebar')

@section('title', 'Edit Driver')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-primary">Edit Driver</h1>
            <p class="text-muted mb-0">{{ $driver->name }}</p>
        </div>
        <a href="{{ route('drivers.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Driver Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('drivers.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" id="name" name="name" required 
                               value="{{ old('name', $driver->name) }}" 
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" id="email" name="email" required 
                               value="{{ old('email', $driver->email) }}" 
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="text" id="phone" name="phone" required 
                               value="{{ old('phone', $driver->phone) }}" 
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select id="status" name="status" required class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $driver->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $driver->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="banned" {{ old('status', $driver->status) == 'banned' ? 'selected' : '' }}>Banned</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="operator_id" class="form-label">Assign to Operator</label>
                        <select id="operator_id" name="operator_id" class="form-select">
                            <option value="">Select operator (optional)</option>
                            @foreach($operators as $operator)
                                <option value="{{ $operator->id }}" {{ old('operator_id', $driver->operator_id) == $operator->id ? 'selected' : '' }}>
                                    {{ $operator->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="profile_image" class="form-label">Profile Picture</label>
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" class="form-control">
                    </div>
                </div>

                @if($driver->vehicles->count() > 0)
                @foreach($driver->vehicles as $vehicle)
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="vehicle_type" class="form-label">Vehicle Type *</label>
                        <select id="vehicle_type" name="vehicle_type" required class="form-select">
                            <option value="motorcycle" {{ old('vehicle_type', $vehicle->vehicle_type) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                            <option value="car" {{ old('vehicle_type', $vehicle->vehicle_type) == 'car' ? 'selected' : '' }}>Car</option>
                            <option value="van" {{ old('vehicle_type', $vehicle->vehicle_type) == 'van' ? 'selected' : '' }}>Van</option>
                            <option value="truck" {{ old('vehicle_type', $vehicle->vehicle_type) == 'truck' ? 'selected' : '' }}>Truck</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="license_plate" class="form-label">License Plate *</label>
                        <input type="text" id="license_plate" name="license_plate" required 
                               value="{{ old('license_plate', $vehicle->plate_number) }}" 
                               class="form-control">
                    </div>
                </div>
                @endforeach
                @endif

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('drivers.show', $driver->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
