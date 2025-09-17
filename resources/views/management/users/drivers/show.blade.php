@extends('shared.layouts.sidebar')

@section('title', 'Driver Details')

@section('content')
<div class="container-fluid">

    <!-- Compact Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">{{ $driver->name }}</h4>
            <small class="text-muted">Driver ID: #{{ $driver->id }}</small>
        </div>
        <div>
            <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="showDriverIdCard()">
                <i class="fas fa-id-card"></i> ID Card
            </button>
            <a href="{{ route('management.users.drivers.edit', $driver->id) }}" class="btn btn-sm btn-outline-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('management.users.drivers.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <!-- Driver Info & Profile -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <small class="text-muted">Email</small>
                            <div class="fw-medium">{{ $driver->email }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Phone</small>
                            <div class="fw-medium">{{ $driver->phone ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Status</small>
                            <div>
                                @if($driver->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($driver->status === 'inactive')
                                    <span class="badge bg-warning">Inactive</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($driver->status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Operator</small>
                            <div>
                                @if($driver->driverProfile && $driver->driverProfile->operator)
                                    <span class="badge bg-info">{{ $driver->driverProfile->operator->name }}</span>
                                @else
                                    <span class="badge bg-secondary">Unassigned</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Rating</small>
                            <div>
                                @if($driver->driverProfile && $driver->driverProfile->rating)
                                    <span class="me-1">{{ number_format($driver->driverProfile->rating, 1) }}</span>
                                    <div class="text-warning d-inline">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $driver->driverProfile->rating ? '' : '-o' }}" style="font-size: 0.8em;"></i>
                                        @endfor
                                    </div>
                                @else
                                    <span class="text-muted">No rating</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Image -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-3 text-center">
                    @if($driver->profile_image)
                        <img src="{{ asset('storage/' . $driver->profile_image) }}" 
                             alt="Driver Profile" class="rounded-circle mb-2" 
                             style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <x-ui.avatar size="80" icon="fa-user" color="primary"/>
                    @endif
                    <div class="small text-muted">Profile Image</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicles & Reservations in one row -->
    <div class="row g-3">
        <!-- Assigned Vehicles -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-car text-primary me-2"></i>
                            <h6 class="mb-0">Vehicles</h6>
                        </div>
                        <span class="badge bg-primary">{{ $driver->vehicles->count() }}</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    @include('shared.components.tables.vehicles', ['vehicles' => $driver->vehicles])
                </div>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <h6 class="mb-0">Reservations</h6>
                        </div>
                        <span class="badge bg-primary">{{ $driver->driverReservations ? $driver->driverReservations->count() : 0 }}</span>
                    </div>
                </div>
                <div class="card-body p-2">
                    @include('shared.components.tables.reservations', ['reservations' => $driver->driverReservations])
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Driver ID Card Modal -->
<div class="modal fade" id="driverIdCardModal" tabindex="-1" aria-labelledby="driverIdCardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-2xl id-card-container">
            
            <!-- Close Button -->
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3 bg-white rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.8;"></button>
            
            <!-- ID Card -->
            <div class="id-card">
                <!-- Card Header -->
                <div class="id-card-header">
                    <div class="header-pattern"></div>
                    <div class="header-content">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="company-info">
                                <div class="company-logo">
                                    <i class="fas fa-bus-alt"></i>
                                </div>
                                <div class="company-details">
                                    <h6 class="company-name mb-0">ABANG TRANSPORT</h6>
                                    <p class="company-subtitle mb-0">Driver Identification Card</p>
                                </div>
                            </div>
                            <div class="card-id">
                                <div class="id-number">ID: #{{ $driver->id }}</div>
                                <div class="issue-date">Issued: {{ $driver->created_at ? $driver->created_at->format('M d, Y') : 'Unknown' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="id-card-body">
                    <div class="row g-0">
                        <!-- Photo Section -->
                        <div class="col-md-4 photo-section">
                            <div class="photo-container">
                                <div class="driver-photo">
                                    @if($driver->profile_image)
                                        <img src="{{ asset('storage/' . $driver->profile_image) }}" alt="Driver Photo">
                                    @else
                                        <div class="photo-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="status-badge">
                                    @if($driver->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($driver->status === 'inactive')
                                        <span class="badge bg-warning">Inactive</span>
                                    @else
                                        <span class="badge bg-danger">{{ ucfirst($driver->status) }}</span>
                                    @endif
                                </div>
                                <div class="driver-name-main">{{ $driver->name }}</div>
                            </div>
                        </div>

                        <!-- Information Section -->
                        <div class="col-md-8 info-section">
                            <div class="info-content">
                                <!-- Personal Information -->
                                <div class="info-group">
                                    <h6 class="group-title">PERSONAL INFORMATION</h6>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <label>Email Address</label>
                                            <span>{{ $driver->email }}</span>
                                        </div>
                                        <div class="info-item">
                                            <label>Phone Number</label>
                                            <span>{{ $driver->phone ?? 'N/A' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <label>Emergency Contact</label>
                                            <span>{{ $driver->driverProfile->emergency_contact_name ?? 'N/A' }}</span>
                                        </div>
                                        <div class="info-item">
                                            <label>Emergency Phone</label>
                                            <span>{{ $driver->driverProfile->emergency_contact_phone ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vehicle Information -->
                                <div class="info-group">
                                    <h6 class="group-title">ASSIGNED VEHICLE</h6>
                                    <div class="vehicles-container">
                                        @forelse($driver->vehicles as $vehicle)
                                            <div class="vehicle-item">
                                                <div class="vehicle-grid">
                                                    <div class="vehicle-detail">
                                                        <label>Type</label>
                                                        <span>{{ ucfirst($vehicle->vehicle_type ?? 'N/A') }}</span>
                                                    </div>
                                                    <div class="vehicle-detail">
                                                        <label>Plate Number</label>
                                                        <span>{{ $vehicle->plate_number }}</span>
                                                    </div>
                                                    @if($vehicle->model)
                                                        <div class="vehicle-detail">
                                                            <label>Model</label>
                                                            <span>{{ $vehicle->model }}</span>
                                                        </div>
                                                    @endif
                                                    @if($vehicle->color)
                                                        <div class="vehicle-detail">
                                                            <label>Color</label>
                                                            <span>{{ $vehicle->color }}</span>
                                                        </div>
                                                    @endif
                                                    @if($vehicle->capacity)
                                                        <div class="vehicle-detail">
                                                            <label>Capacity</label>
                                                            <span>{{ $vehicle->capacity }} seats</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                            <div class="loading-vehicle">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                No vehicle assigned to this driver.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="id-card-footer">
                    <div class="footer-info">
                        <div class="validity">
                            <small>Last Updated: {{ $driver->updated_at ? $driver->updated_at->format('M d, Y H:i') : 'Never updated' }}</small>
                        </div>
                        <div class="actions">
                            <a href="{{ route('management.users.drivers.edit', $driver->id) }}" class="btn btn-edit">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <button type="button" class="btn btn-delete" onclick="deleteDriver({{ $driver->id }})">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ID Card Container */
.id-card-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px !important;
    padding: 20px;
    max-width: 900px;
    margin: 0 auto;
}

.id-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
}

/* Header Styles */
.id-card-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%);
    color: white;
    padding: 20px 30px;
    position: relative;
    overflow: hidden;
}

.header-pattern {
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: float 8s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: rotate(0deg) translateX(0px); }
    50% { transform: rotate(180deg) translateX(10px); }
}

.header-content {
    position: relative;
    z-index: 2;
}

.company-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.company-logo {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 12px;
    font-size: 1.8rem;
}

.company-name {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: 1px;
}

.company-subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
    font-weight: 300;
}

.card-id {
    text-align: right;
}

.id-number {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.issue-date {
    font-size: 0.85rem;
    opacity: 0.8;
}

/* Body Styles */
.id-card-body {
    padding: 0;
}

.photo-section {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    padding: 30px 20px;
    text-align: center;
    border-right: 2px solid #e2e8f0;
}

.photo-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.driver-photo {
    width: 160px;
    height: 200px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    border: 3px solid white;
    position: relative;
}

.photo-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #3b82f6;
}

.driver-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.status-badge .badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.driver-name-main {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    text-align: center;
    margin-top: 10px;
}

/* Information Section */
.info-section {
    padding: 30px;
}

.info-content {
    height: 100%;
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.info-group {
    flex: 1;
}

.group-title {
    font-size: 0.85rem;
    font-weight: 700;
    color: #1e40af;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e2e8f0;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.info-item label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
}

.info-item span {
    font-size: 0.95rem;
    color: #1e293b;
    font-weight: 500;
    word-break: break-word;
}

/* Vehicles Container */
.vehicles-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.vehicle-item {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    border-left: 4px solid #3b82f6;
    border-radius: 8px;
    padding: 15px;
}

.vehicle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 12px;
}

.vehicle-detail {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.vehicle-detail label {
    font-size: 0.7rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.vehicle-detail span {
    font-size: 0.85rem;
    color: #1e293b;
    font-weight: 500;
}

.loading-vehicle {
    text-align: center;
    color: #64748b;
    font-style: italic;
    padding: 20px;
}

/* Footer */
.id-card-footer {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-top: 1px solid #e2e8f0;
    padding: 20px 30px;
}

.footer-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.validity {
    color: #64748b;
    font-size: 0.8rem;
}

.actions {
    display: flex;
    gap: 10px;
}

.btn-edit, .btn-delete {
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-edit {
    background: #3b82f6;
    color: white;
}

.btn-edit:hover {
    background: #2563eb;
    transform: translateY(-1px);
    color: white;
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-delete:hover {
    background: #dc2626;
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 768px) {
    .id-card-container {
        margin: 10px;
        padding: 15px;
    }
    
    .photo-section {
        border-right: none;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .vehicle-grid {
        grid-template-columns: 1fr 1fr;
    }
    
    .footer-info {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Driver Details redesigned with reusable components!');
});

// Function to show driver ID card modal
function showDriverIdCard(driverId = null) {
    console.log('ID Card button clicked!', driverId);
    const modalElement = document.getElementById('driverIdCardModal');
    console.log('Modal element:', modalElement);
    
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        console.log('Bootstrap modal created:', modal);
        modal.show();
    } else {
        console.error('Modal element not found!');
        alert('Modal element not found. Please check the console for errors.');
    }
}

// Function to delete driver
function deleteDriver(driverId) {
    if (confirm('Are you sure you want to delete this driver? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/operator/drivers/${driverId}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
