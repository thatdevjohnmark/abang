@extends('shared.layouts.sidebar')

@section('title', 'Dispatch Routes Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Dispatch Routes Management',
        'subtitle' => 'Manage transportation routes and dispatch operations',
        'actions' => [
            [
                'text' => 'Add New Route',
                'icon' => 'fa-plus',
                'href' => route('dispatch.routes.create'),
                'class' => 'btn-primary',
                'data' => [
                    'no-modal' => 'true'
                ]
            ]
        ]
    ])


    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-3 col-md-6">
            <x-ui.card>
    
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-route"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ ($routes->total() ?? 0) }}</div>
                            <div class="stats-label">Total Routes</div>
                            <div class="stats-description">All registered routes</div>
                        </div>
                    </div>
                
</x-ui.card>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <x-ui.card>
    
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ ($routes->count() ?? 0) }}</div>
                            <div class="stats-label">Active Routes</div>
                            <div class="stats-description">Currently in service</div>
                        </div>
                    </div>
                
</x-ui.card>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <x-ui.card>
    
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-road"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ ($routes->count() > 0 ? number_format($routes->avg('distance_km'), 2) : '0.00') }}</div>
                            <div class="stats-label">Avg Distance</div>
                            <div class="stats-description">Average route length</div>
                        </div>
                    </div>
                
</x-ui.card>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <x-ui.card>
    
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <div class="stats-number">{{ ($routes->count() > 0 ? number_format($routes->avg('estimated_duration_minutes'), 0) : '0') }}</div>
                            <div class="stats-label">Avg Duration</div>
                            <div class="stats-description">Average travel time (min)</div>
                        </div>
                    </div>
                
</x-ui.card>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex align-items-center">
                        <i class="fas fa-filter text-primary me-2"></i>
                        <h6 class="mb-0">Search & Filters</h6>
                    </div>
                
    </x-slot>
    
                    <form method="GET" action="{{ route('routes.index') }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Search Routes</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ request('search') }}" placeholder="Search by name, origin, or destination">
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="sort" class="form-label">Sort By</label>
                                <select class="form-select" id="sort" name="sort">
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                                    <option value="distance" {{ request('sort') == 'distance' ? 'selected' : '' }}>Distance</option>
                                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ route('routes.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                
</x-ui.card>
        </div>
    </div>

    <!-- Routes Table -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
    <x-slot name="header">
        
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-list text-primary me-2"></i>
                            <h5 class="card-title mb-0">Routes List</h5>
                        </div>
                        <span class="badge bg-primary">{{ $routes->total() }} Total</span>
                    </div>
                
    </x-slot>
    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Route Details</th>
                                    <th>Origin → Destination</th>
                                    <th>Distance</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($routes as $route)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <i class="fas fa-route text-primary fs-4"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $route->name }}</div>
                                                    <small class="text-muted">ID: {{ $route->id }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-primary me-2">{{ $route->originLocation->name }}</span>
                                                <i class="fas fa-arrow-right mx-2 text-muted"></i>
                                                <span class="badge bg-success">{{ $route->destinationLocation->name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ number_format($route->distance_km, 2) }} km</span>
                                        </td>
                                        <td>
                                            <div class="text-muted small">
                                                {{ $route->created_at->format('M d, Y') }}
                                                <br>
                                                <small class="text-muted">{{ $route->created_at->format('h:i A') }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-primary" 
                                                        onclick="editRoute({{ $route->id }})" title="Edit Route">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-info" 
                                                        onclick="viewRouteDetails({{ $route->id }})" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="confirmDelete({{ $route->id }}, '{{ $route->name }}')" title="Delete Route">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-route fs-1 mb-3 d-block"></i>
                                                <h5>No Routes Found</h5>
                                                <p>There are no routes available at the moment.</p>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                                                    <i class="fas fa-plus me-2"></i>Create First Route
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                
</x-ui.card>
        </div>
    </div>

    <!-- Pagination -->
    @if($routes->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                @include('shared.components.data.pagination', ['paginator' => $routes])
            </div>
        </div>
    @endif
</div>


<!-- Edit Route Modal -->
<x-ui.modal id="editRouteModal" title="Edit Route" icon="fa-route" size="lg">
    <div class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 text-muted">Loading route details...</p>
    </div>
</x-ui.modal>

<!-- Delete Confirmation Modal -->
<x-ui.modal id="deleteModal" title="Confirm Deletion" icon="fa-exclamation-triangle">
    <p>Are you sure you want to delete the route "<strong id="deleteRouteName"></strong>"?</p>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Warning:</strong> This action cannot be undone. All associated data will be permanently deleted.
    </div>
    
    <x-slot name="footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form id="deleteForm" method="POST" style="display: inline;">
            @csrf
            @method("DELETE")
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-1"></i>Delete Route
            </button>
        </form>
    </x-slot>
</x-ui.modal>
@endsection

@push('styles')
<style>
/* Advanced Animation System */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Compact Stats Cards */
.stats-card {
    background: var(--card-bg);
    border: 1px solid var(--border-light);
    border-radius: 8px;
    padding: 0.75rem;
    box-shadow: 0 1px 5px var(--shadow-subtle);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.6s ease-out forwards;
    opacity: 0;
    height: 100px;
}

.stats-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px var(--shadow-card);
    border-color: var(--primary-color);
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
}

/* Card Variants */
.stats-card.routes {
    --card-accent: var(--primary-color);
}

.stats-card.active {
    --card-accent: var(--success-color);
}

.stats-card.distance {
    --card-accent: var(--info-color);
}

.stats-card.time {
    --card-accent: var(--warning-color);
}

.stats-card::before {
    background: linear-gradient(90deg, var(--card-accent), var(--card-accent));
}

/* Icon Containers */
.icon-container {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
    position: relative;
    transition: all 0.3s ease;
}

.stats-card.routes .icon-container {
    background: linear-gradient(135deg, rgba(30, 144, 255, 0.1), rgba(30, 144, 255, 0.2));
    color: var(--primary-color);
}

.stats-card.active .icon-container {
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(76, 175, 80, 0.2));
    color: var(--success-color);
}

.stats-card.distance .icon-container {
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.1), rgba(33, 150, 243, 0.2));
    color: var(--info-color);
}

.stats-card.time .icon-container {
    background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.2));
    color: var(--warning-color);
}

.stats-card:hover .icon-container {
    transform: scale(1.1);
    animation: pulse 2s infinite;
}

/* Typography */
.stats-number {
    font-size: var(--font-size-lg);
    font-weight: var(--font-weight-bold);
    color: var(--text-primary);
    line-height: var(--line-height-tight);
    margin-bottom: 0.125rem;
}

.stats-label {
    font-size: var(--font-size-xs);
    font-weight: var(--font-weight-medium);
    color: var(--text-secondary);
    letter-spacing: var(--letter-spacing-wide);
    text-transform: uppercase;
    margin-bottom: 0.125rem;
}

.stats-description {
    font-size: 0.65rem;
    color: var(--text-muted);
    line-height: var(--line-height-tight);
}

/* Animation Delays */
.row.g-4 > div:nth-child(1) .stats-card { animation-delay: 0.1s; }
.row.g-4 > div:nth-child(2) .stats-card { animation-delay: 0.2s; }
.row.g-4 > div:nth-child(3) .stats-card { animation-delay: 0.3s; }
.row.g-4 > div:nth-child(4) .stats-card { animation-delay: 0.4s; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Dispatch Routes Management with reusable components loaded!');
    
    // Add search functionality with debounce
    const searchInput = document.getElementById('search');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    }
    
    // Add table row hover effects
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--section-bg)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // Add statistics card animations
    const statCards = document.querySelectorAll('.stats-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
        card.style.animation = 'slideInUp 0.6s ease-out forwards';
    });
});

// Route management functions
function confirmDelete(routeId, routeName) {
    document.getElementById('deleteRouteName').textContent = routeName;
    document.getElementById('deleteForm').action = '/routes/' + routeId;
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

function editRoute(routeId) {
    console.log('Edit route clicked for ID:', routeId);
    
    const modal = document.getElementById('editRouteModal');
    const content = modal.querySelector('.modal-body');
    
    if (!modal || !content) {
        console.error('Modal elements not found');
        alert('Error: Modal not found');
        return;
    }
    
    // Show loading state
    content.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Loading route details...</p>
        </div>
    `;
    
    // Show modal
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    console.log('Fetching route edit form from:', `/routes/${routeId}/edit`);
    
    // Fetch route edit form
    fetch(`/routes/${routeId}/edit`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            console.log('Edit form HTML loaded successfully');
            content.innerHTML = html;
            
            // Re-initialize form validation
            initializeEditFormValidation();
        })
        .catch(error => {
            console.error('Error loading edit form:', error);
            content.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5 class="text-muted">Error Loading Route</h5>
                    <p class="text-muted">Unable to load route details. Please try again.</p>
                </div>
            `;
        });
}

function initializeEditFormValidation() {
    const originSelect = document.getElementById('origin_location_id');
    const destinationSelect = document.getElementById('destination_location_id');
    
    if (originSelect && destinationSelect) {
        function validateLocations() {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                alert('Origin and destination cannot be the same location.');
                destinationSelect.value = '';
            }
        }
        
        originSelect.addEventListener('change', validateLocations);
        destinationSelect.addEventListener('change', validateLocations);
    }
}

function viewRouteDetails(routeId) {
    // Create a simple modal to show route details
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'viewRouteModal';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-route text-primary me-2"></i>
                        Route Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading route details...</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Fetch route details
    fetch(`/routes/${routeId}`)
        .then(response => response.json())
        .then(data => {
            modal.querySelector('.modal-body').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Route Information</h6>
                        <p><strong>Name:</strong> ${data.name || 'N/A'}</p>
                        <p><strong>Distance:</strong> ${data.distance_km ? data.distance_km + ' km' : 'N/A'}</p>
                        <p><strong>Duration:</strong> ${data.estimated_duration_minutes ? data.estimated_duration_minutes + ' minutes' : 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Locations</h6>
                        <p><strong>Origin:</strong> ${data.origin_location ? data.origin_location.name : 'N/A'}</p>
                        <p><strong>Destination:</strong> ${data.destination_location ? data.destination_location.name : 'N/A'}</p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary">Additional Information</h6>
                        <p><strong>Created:</strong> ${data.created_at ? new Date(data.created_at).toLocaleDateString() : 'N/A'}</p>
                        <p><strong>Updated:</strong> ${data.updated_at ? new Date(data.updated_at).toLocaleDateString() : 'N/A'}</p>
                    </div>
                </div>
            `;
        })
        .catch(error => {
            console.error('Error loading route details:', error);
            modal.querySelector('.modal-body').innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5 class="text-muted">Error Loading Route</h5>
                    <p class="text-muted">Unable to load route details. Please try again.</p>
                </div>
            `;
        });
    
    // Clean up modal when hidden
    modal.addEventListener('hidden.bs.modal', () => {
        document.body.removeChild(modal);
    });
}

// Load locations when create modal opens
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Dispatch Routes Management with reusable components loaded!');
    
    // Add global error handler for third-party library errors
    window.addEventListener('error', function(e) {
        if (e.message && e.message.includes('MutationObserver')) {
            console.warn('MutationObserver error from third-party library:', e.message);
            e.preventDefault(); // Prevent the error from showing in console
        }
    });
    
});

</script>
@endpush
