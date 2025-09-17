@extends('shared.layouts.sidebar')

@section('title', 'Driver Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Driver Management',
        'subtitle' => 'Manage all registered drivers in the system',
        'actions' => [
            [
                'text' => 'Add New Driver',
                'icon' => 'fa-plus',
                'href' => route('management.users.drivers.create'),
                'class' => 'btn-primary'
            ]
        ]
    ])

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <x-ui.card>
                <form method="GET" action="{{ route('management.users.drivers.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Drivers</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ (request('search') ?? '') }}" 
                                   placeholder="Search by name or email...">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="active" {{ (request('status') === 'active' ? 'selected' : '') }}>Active</option>
                            <option value="inactive" {{ (request('status') === 'inactive' ? 'selected' : '') }}>Inactive</option>
                        </select>
                    </div>
                    @if(auth()->user()->user_type !== 'operator')
                    <div class="col-md-3">
                        <label for="operator" class="form-label">Operator</label>
                        <select class="form-select" id="operator" name="operator">
                            <option value="">All Operators</option>
                            @foreach($operators as $operator)
                                <option value="{{ $operator->id }}" {{ (request('operator') == $operator->id ? 'selected' : '') }}>{{ $operator->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('management.users.drivers.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-1"></i>Reset Filters
                        </a>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>

    <!-- Drivers Table -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Drivers</h5>
                        <span class="badge bg-primary">{{ $drivers->total() }} Total</span>
                    </div>
                    @if(request('operator'))
                        <div class="mt-2">
                            <small class="text-muted">Filtered by operator: {{ $operators->where('id', request('operator'))->first()->name ?? 'Unknown' }}</small>
                        </div>
                    @endif
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover" id="driversTable">
                        <thead>
                            <tr>
                                <th>Driver</th>
                                <th>Contact</th>
                                @if(auth()->user()->user_type !== 'operator')
                                <th>Operator</th>
                                @endif
                                <th>Status</th>
                                <th>Last Active</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($drivers as $driver)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                @if($driver->profile_image)
                                                    <img src="{{ asset('storage/' . $driver->profile_image) }}" 
                                                         alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">
                                                @else
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $driver->name }}</div>
                                                <small class="text-muted">ID: {{ $driver->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="text-muted small">{{ $driver->email }}</div>
                                            <div class="text-muted small">{{ ($driver->phone ?? 'N/A') }}</div>
                                        </div>
                                    </td>
                                    @if(auth()->user()->user_type !== 'operator')
                                    <td>
                                        @if($driver->driverProfile && $driver->driverProfile->operator)
                                            <span class="badge bg-info">{{ $driver->driverProfile->operator->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">Unassigned</span>
                                        @endif
                                    </td>
                                    @endif
                                    <td>
                                        @if($driver->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            {{ $driver->updated_at ? $driver->updated_at->diffForHumans() : 'Never updated' }}
                                        </div>
                                    </td>
                                    <td>
                                            <div class="d-flex gap-2">
                                                <button type="button"
                                                   class="btn btn-sm btn-outline-primary"
                                                   onclick="showDriverIdCard({{ $driver->id }})"
                                                   title="View Driver ID Card">
                                                    <i class="fas fa-id-card"></i>
                                                </button>
                                                <a href="{{ route('management.users.drivers.edit', $driver->id) }}" 
                                                   class="btn btn-sm btn-outline-warning"
                                                   data-title="Edit Driver" 
                                                   data-icon="fa-edit" 
                                                   data-size="lg"
                                                   data-modal="true">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <form action="{{ route('management.users.drivers.destroy', $driver->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->user_type === 'operator' ? '5' : '6' }}" class="text-center py-4">
                                        <x-data.empty-state 
                                            icon="fa-users"
                                            title="No Drivers Found"
                                            message="No drivers match your search criteria."
                                            :action="[
                                                'text' => 'Add First Driver',
                                                'href' => route('management.users.drivers.create'),
                                                'class' => 'btn-primary'
                                            ]"
                                        />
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
    @if($drivers->hasPages())
        <div class="row mt-4">
            <div class="col-12 pagination-container">
                <x-data.pagination :paginator="$drivers" />
            </div>
        </div>
    @endif
</div>


@endsection


@push('scripts')
<!-- DataTables CSS and JS - Load first to ensure jQuery is available -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Driver Management with reusable components loaded!');
    
    // Add global error handler for third-party library errors
    window.addEventListener('error', function(e) {
        if (e.message && e.message.includes('MutationObserver')) {
            console.warn('MutationObserver error from third-party library:', e.message);
            e.preventDefault(); // Prevent the error from showing in console
        }
    });
    
    // Add AJAX search functionality
    const searchInput = document.getElementById('search');
    const statusSelect = document.getElementById('status');
    const operatorSelect = document.getElementById('operator');
    const driversTable = document.getElementById('driversTable');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                performDriverSearch();
            }, 500);
        });
    }
    
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            performDriverSearch();
        });
    }
    
    if (operatorSelect) {
        operatorSelect.addEventListener('change', function() {
            performDriverSearch();
        });
    }
    
    function performDriverSearch() {
        const searchValue = searchInput ? searchInput.value : '';
        const statusValue = statusSelect ? statusSelect.value : '';
        const operatorValue = operatorSelect ? operatorSelect.value : '';
        
        // Debug logging
        console.log('Driver search parameters:', {
            search: searchValue,
            status: statusValue,
            operator: operatorValue
        });
        
        // Show loading state
        showDriverLoadingState();
        
        // Build query parameters
        const params = new URLSearchParams();
        if (searchValue) params.append('search', searchValue);
        if (statusValue) params.append('status', statusValue);
        if (operatorValue) params.append('operator', operatorValue);
        
        console.log('Final search URL:', `{{ route('management.users.drivers.index') }}?${params.toString()}`);
        
        // Perform AJAX search
        fetch(`{{ route('management.users.drivers.index') }}?${params.toString()}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('AJAX response received:', data);
            
            if (data.success && data.data) {
                const { drivers, pagination } = data.data;
                
                // Update table content
                if (driversTable) {
                    const tbody = driversTable.querySelector('tbody');
                    if (tbody) {
                        tbody.innerHTML = generateDriverRows(drivers);
                    }
                }
                
                // Update pagination
                const paginationContainer = document.querySelector('.pagination-container');
                if (paginationContainer && pagination.links) {
                    paginationContainer.innerHTML = pagination.links;
                }
                
                // Update total count
                const totalBadge = document.querySelector('.badge.bg-primary');
                if (totalBadge) {
                    totalBadge.textContent = `${pagination.total} Total`;
                }
                
                // Update filter indicator
                updateFilterIndicator(data.data.filters);
            }
            
            hideDriverLoadingState();
        })
        .catch(error => {
            console.error('Driver search error:', error);
            hideDriverLoadingState();
            alert('Search failed. Please try again.');
        });
    }
    
    function showDriverLoadingState() {
        const tbody = driversTable ? driversTable.querySelector('tbody') : null;
        if (tbody) {
            const colspan = {{ auth()->user()->user_type === 'operator' ? '5' : '6' }};
            tbody.innerHTML = `
                <tr>
                    <td colspan="${colspan}" class="text-center py-4">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            <span>Searching drivers...</span>
                        </div>
                    </td>
                </tr>
            `;
        }
    }
    
    function hideDriverLoadingState() {
        // Loading state will be replaced by search results
    }
    
    function generateDriverRows(drivers) {
        if (!drivers || drivers.length === 0) {
            const colspan = {{ auth()->user()->user_type === 'operator' ? '5' : '6' }};
            return `
                <tr>
                    <td colspan="${colspan}" class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-users text-muted mb-2" style="font-size: 2rem;"></i>
                            <h6 class="text-muted mb-1">No Drivers Found</h6>
                            <small class="text-muted">No drivers match your search criteria.</small>
                        </div>
                    </td>
                </tr>
            `;
        }
        
        return drivers.map(driver => {
            const avatarHtml = driver.profile_image 
                ? `<img src="/storage/${driver.profile_image}" alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">`
                : `<div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fas fa-user"></i></div>`;
            
            const operatorBadge = driver.driver_profile && driver.driver_profile.operator
                ? `<span class="badge bg-info">${driver.driver_profile.operator.name}</span>`
                : `<span class="badge bg-secondary">Unassigned</span>`;
            
            const isOperator = {{ auth()->user()->user_type === 'operator' ? 'true' : 'false' }};
            
            const statusBadge = driver.status === 'active'
                ? `<span class="badge bg-success">Active</span>`
                : `<span class="badge bg-danger">Inactive</span>`;
            
            return `
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-3">
                                ${avatarHtml}
                            </div>
                            <div>
                                <div class="fw-semibold">${driver.name}</div>
                                <small class="text-muted">ID: ${driver.id}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            <div class="text-muted small">${driver.email}</div>
                            <div class="text-muted small">${driver.phone || 'N/A'}</div>
                        </div>
                    </td>
                    ${!isOperator ? `<td>${operatorBadge}</td>` : ''}
                    <td>
                        ${statusBadge}
                    </td>
                    <td>
                        <div class="text-muted small">
                            ${new Date(driver.updated_at).toLocaleDateString()}
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button type="button"
                               class="btn btn-sm btn-outline-primary"
                               onclick="showDriverIdCard(${driver.id})"
                               title="View Driver ID Card">
                                <i class="fas fa-id-card"></i>
                            </button>
                            <a href="/management/users/drivers/${driver.id}/edit" 
                               class="btn btn-sm btn-outline-warning"
                               data-title="Edit Driver" 
                               data-icon="fa-edit" 
                               data-size="lg"
                               data-modal="true">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="/management/users/drivers/${driver.id}" method="POST" style="display: inline;">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }
    
    function updateFilterIndicator(filters) {
        const header = document.querySelector('.card-header');
        if (!header) return;
        
        // Remove existing filter indicator
        const existingIndicator = header.querySelector('.filter-indicator');
        if (existingIndicator) {
            existingIndicator.remove();
        }
        
        // Add new filter indicator if any filters are active
        const activeFilters = [];
        if (filters.search) activeFilters.push(`Search: "${filters.search}"`);
        if (filters.status) activeFilters.push(`Status: ${filters.status}`);
        if (filters.operator) {
            const operatorSelect = document.getElementById('operator');
            if (operatorSelect) {
                const selectedOption = operatorSelect.querySelector(`option[value="${filters.operator}"]`);
                const operatorName = selectedOption ? selectedOption.textContent : 'Unknown';
                activeFilters.push(`Operator: ${operatorName}`);
            }
        }
        
        if (activeFilters.length > 0) {
            const indicator = document.createElement('div');
            indicator.className = 'filter-indicator mt-2';
            indicator.innerHTML = `
                <small class="text-muted">
                    <i class="fas fa-filter me-1"></i>
                    Active filters: ${activeFilters.join(', ')}
                </small>
            `;
            header.appendChild(indicator);
        }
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
});


// Initialize DataTables for performance (only if jQuery is available)
document.addEventListener('DOMContentLoaded', function() {
    // Wait for jQuery to be available
    function initDataTables() {
        if (typeof $ !== 'undefined' && document.getElementById('driversTable')) {
            try {
                $('#driversTable').DataTable({
                    "pageLength": 25,
                    "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
                    "order": [[5, "desc"]], // Sort by "Last Active" column
                    "language": {
                        "search": "Search drivers:",
                        "lengthMenu": "Show _MENU_ drivers per page",
                        "info": "Showing _START_ to _END_ of _TOTAL_ drivers",
                        "infoEmpty": "No drivers found",
                        "infoFiltered": "(filtered from _MAX_ total drivers)"
                    },
                    "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                           '<"row"<"col-sm-12"tr>>' +
                           '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    "responsive": true,
                    "processing": true,
                    "deferRender": true,
                    "searching": false, // Disable DataTables search since we have custom AJAX search
                    "paging": false, // Disable DataTables pagination since we have custom pagination
                    "info": false // Disable DataTables info since we have custom info
                });
            } catch (error) {
                console.warn('DataTables initialization failed:', error);
            }
        } else {
            // Retry after a short delay if jQuery is not yet available
            setTimeout(initDataTables, 100);
        }
    }
    
    initDataTables();
});

// Function to show driver ID card modal
function showDriverIdCard(driverId) {
    console.log('ID Card button clicked for driver:', driverId);
    
    // Create modal dynamically since it's not in this page
    createAndShowModal(driverId);
}

// Function to create and show modal with driver data
function createAndShowModal(driverId) {
    // First, fetch driver data
    fetch(`/management/users/drivers/${driverId}/details`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            const driver = data.driver;
            console.log('Driver data received:', driver);
            console.log('Vehicles data:', driver.vehicles);
            console.log('Vehicles count:', driver.vehicles ? driver.vehicles.length : 'undefined');
            
            // Create modal HTML
            const modalHtml = `
                <div class="modal fade" id="driverIdCardModal" tabindex="-1" aria-labelledby="driverIdCardModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered">
                        <div class="modal-content border-0 shadow-2xl" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 20px; padding: 20px; max-width: 900px; margin: 0 auto;">
                            
                            <!-- Close Button -->
                            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3 bg-white rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.8;"></button>
                            
                            <!-- ID Card -->
                            <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12); border: 1px solid rgba(255, 255, 255, 0.2); position: relative;">
                                
                                <!-- Card Header -->
                                <div style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%); color: white; padding: 20px 30px; position: relative; overflow: hidden;">
                                    <div style="position: absolute; top: -50%; right: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); animation: float 8s ease-in-out infinite;"></div>
                                    <div style="position: relative; z-index: 2;">
                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                            <div style="display: flex; align-items: center; gap: 15px;">
                                                <div style="background: #FFFFFF; border-radius: 8px; padding: 8px; font-size: 1.8rem; width: 46px; height: 46px; display: flex; align-items: center; justify-content: center;">
                                                    <img src="{{ asset('assets/sjjdo-logo.png') }}" alt="SJJDO Logo" style="width: 30px; height: 30px;">
                                                </div>
                                                <div>
                                                    <h6 style="font-size: 1.4rem; font-weight: 800; letter-spacing: 1px; margin: 0; color: white;">ABANG TRANSPORT</h6>
                                                    <p style="font-size: 0.9rem; opacity: 0.9; font-weight: 300; margin: 0; color: white;">Driver Identification Card</p>
                                                </div>
                                            </div>
                                            <div style="text-align: right;">
                                                <div style="font-size: 1.1rem; font-weight: 700; margin-bottom: 5px;">ID: #${driver.id}</div>
                                                <div style="font-size: 0.85rem; opacity: 0.8;">Issued: ${new Date(driver.created_at).toLocaleDateString()}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div style="padding: 0;">
                                    <div style="display: flex;">
                                        <!-- Photo Section -->
                                        <div style="background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%); padding: 30px 20px; text-align: center; border-right: 2px solid #e2e8f0; flex: 0 0 33.333333%;">
                                            <div style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
                                                <div style="width: 160px; height: 200px; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); border: 3px solid white; position: relative;">
                                                    ${driver.profile_image 
                                                        ? `<img src="/storage/${driver.profile_image}" style="width: 100%; height: 100%; object-fit: cover;">`
                                                        : `<div style="width: 100%; height: 100%; background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #3b82f6;"><i class="fas fa-user"></i></div>`
                                                    }
                                                </div>
                                                <div>
                                                    <span class="badge ${driver.status === 'active' ? 'bg-success' : 'bg-danger'}" style="padding: 8px 16px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        ${driver.status === 'active' ? 'Active' : 'Inactive'}
                                                    </span>
                                                </div>
                                                <div style="font-size: 1.1rem; font-weight: 700; color: #1e293b; text-align: center; margin-top: 10px;">${driver.name}</div>
                                            </div>
                                        </div>

                                        <!-- Information Section -->
                                        <div style="padding: 30px; flex: 1;">
                                            <div style="height: 100%; display: flex; flex-direction: column; gap: 25px;">
                                                <!-- Personal Information -->
                                                <div>
                                                    <h6 style="font-size: 0.85rem; font-weight: 700; color: #1e40af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">PERSONAL INFORMATION</h6>
                                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                                            <label style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Email Address</label>
                                                            <span style="font-size: 0.95rem; color: #1e293b; font-weight: 500; word-break: break-word;">${driver.email}</span>
                                                        </div>
                                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                                            <label style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Phone Number</label>
                                                            <span style="font-size: 0.95rem; color: #1e293b; font-weight: 500; word-break: break-word;">${driver.phone || 'N/A'}</span>
                                                        </div>
                                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                                            <label style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Emergency Contact</label>
                                                            <span style="font-size: 0.95rem; color: #1e293b; font-weight: 500; word-break: break-word;">${driver.emergency_contact || 'N/A'}</span>
                                                        </div>
                                                        <div style="display: flex; flex-direction: column; gap: 4px;">
                                                            <label style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin: 0;">Address</label>
                                                            <span style="font-size: 0.95rem; color: #1e293b; font-weight: 500; word-break: break-word;">${driver.address || 'N/A'}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Vehicle Information -->
                                                <div>
                                                    <h6 style="font-size: 0.85rem; font-weight: 700; color: #1e40af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; padding-bottom: 8px; border-bottom: 2px solid #e2e8f0;">ASSIGNED VEHICLE</h6>
                                                    <div style="display: flex; flex-direction: column; gap: 12px;">
                                                        ${driver.vehicles && driver.vehicles.length > 0 
                                                            ? driver.vehicles.map(vehicle => `
                                                                <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #e2e8f0; border-left: 4px solid #3b82f6; border-radius: 8px; padding: 15px;">
                                                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px;">
                                                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                                                            <label style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px;">Type</label>
                                                                            <span style="font-size: 0.85rem; color: #1e293b; font-weight: 500;">${vehicle.vehicle_type || 'N/A'}</span>
                                                                        </div>
                                                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                                                            <label style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px;">Plate Number</label>
                                                                            <span style="font-size: 0.85rem; color: #1e293b; font-weight: 500;">${vehicle.plate_number}</span>
                                                                        </div>
                                                                        ${vehicle.model ? `<div style="display: flex; flex-direction: column; gap: 2px;"><label style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px;">Model</label><span style="font-size: 0.85rem; color: #1e293b; font-weight: 500;">${vehicle.model}</span></div>` : ''}
                                                                        ${vehicle.color ? `<div style="display: flex; flex-direction: column; gap: 2px;"><label style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px;">Color</label><span style="font-size: 0.85rem; color: #1e293b; font-weight: 500;">${vehicle.color}</span></div>` : ''}
                                                                        ${vehicle.capacity ? `<div style="display: flex; flex-direction: column; gap: 2px;"><label style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px;">Capacity</label><span style="font-size: 0.85rem; color: #1e293b; font-weight: 500;">${vehicle.capacity} seats</span></div>` : ''}
                                                                    </div>
                                                                </div>
                                                            `).join('')
                                                            : `<div style="text-align: center; color: #64748b; font-style: italic; padding: 20px;"><i class="fas fa-exclamation-triangle me-2"></i>No vehicle assigned to this driver.</div>`
                                                        }
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-top: 1px solid #e2e8f0; padding: 20px 30px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div style="color: #64748b; font-size: 0.8rem;">
                                            <small>Last Updated: ${new Date(driver.updated_at).toLocaleDateString()}</small>
                                        </div>
                                        <div style="display: flex; gap: 10px;">
                                            <a href="/management/users/drivers/${driver.id}/edit" 
                                               data-title="Edit Driver" 
                                               data-icon="fa-edit" 
                                               data-size="lg"
                                               data-modal="true"
                                               style="padding: 8px 16px; border-radius: 8px; border: none; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; background: #3b82f6; color: white;">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>
                                            <button type="button" onclick="deleteDriver(${driver.id})" style="padding: 8px 16px; border-radius: 8px; border: none; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; text-decoration: none; display: inline-flex; align-items: center; background: #ef4444; color: white;">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('driverIdCardModal'));
            modal.show();
            
            // Remove modal from DOM when hidden
            document.getElementById('driverIdCardModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
            
        } else {
            console.error('Server returned error:', data);
            alert('Error loading driver details: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('AJAX Error:', error);
        alert('Error loading driver details: ' + error.message);
    });
}

// Function to delete driver
function deleteDriver(driverId) {
    if (confirm('Are you sure you want to delete this driver? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/management/users/drivers/${driverId}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush