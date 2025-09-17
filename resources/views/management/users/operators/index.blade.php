@extends('shared.layouts.sidebar')

@section('title', 'Operator Management')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Operator Management',
        'subtitle' => 'Manage all transport operators in the system',
        'actions' => [
            [
                'text' => 'Add New Operator',
                'icon' => 'fa-plus',
                'href' => route('management.users.operators.create'),
                'class' => 'btn-primary'
            ]
        ]
    ])

    <!-- Debug Information (remove in production) -->


    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <x-ui.card>
                <form method="GET" action="{{ route('management.users.operators.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Operators</label>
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
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('management.users.operators.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-1"></i>Reset Filters
                        </a>
                    </div>
                </form>
            </x-ui.card>
        </div>
    </div>

    <!-- Operators Table -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Operators</h5>
                        <span class="badge bg-primary">{{ $operators->total() }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover" id="operatorsTable">
                        <thead>
                            <tr>
                                <th>Operator</th>
                                <th>Contact</th>

                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($operators as $operator)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                @if($operator->profile_image)
                                                    <img src="{{ asset('storage/' . $operator->profile_image) }}" 
                                                         alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">
                                                @else
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-building"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $operator->name }}</div>
                                                <small class="text-muted">ID: {{ $operator->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="text-muted small">{{ $operator->email }}</div>
                                            @if($operator->phone)
                                                <div class="text-muted small">{{ $operator->phone }}</div>
                                            @endif
                                        </div>
                                    </td>
                                   
                                    <td>
                                        @if($operator->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            {{ $operator->created_at->format('M d, Y') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('management.users.operators.show', $operator->id) }}" 
                                               class="btn btn-outline-primary btn-sm" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('management.users.operators.edit', $operator->id) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               title="Edit Operator">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm" 
                                                    title="Delete Operator"
                                                    onclick="confirmDelete({{ $operator->id }}, '{{ addslashes($operator->name) }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="mb-4">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                 style="width: 80px; height: 80px;">
                                                <i class="fas fa-building fa-2x text-muted"></i>
                                            </div>
                                        </div>
                                        <h5 class="text-muted mb-2">No Operators Found</h5>
                                        <p class="text-muted mb-4">No transport operators are registered in the system yet.</p>
                                        <a href="{{ route('superadmin.operators.create') }}" class="btn btn-primary">
                                            Add First Operator
                                        </a>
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
    @if($operators->hasPages())
        <div class="row mt-4">
            <div class="col-12 pagination-container">
                <x-data.pagination :paginator="$operators" />
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Operator Management with table layout loaded!');
    
    // Add AJAX search functionality
    const searchInput = document.getElementById('search');
    const statusSelect = document.getElementById('status');
    const searchForm = document.getElementById('searchForm');
    const operatorsTable = document.getElementById('operatorsTable');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                performSearch();
            }, 500);
        });
    }
    
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            performSearch();
        });
    }
    
    function performSearch() {
        const searchValue = searchInput ? searchInput.value : '';
        const statusValue = statusSelect ? statusSelect.value : '';
        
        // Show loading state
        showLoadingState();
        
        // Build query parameters
        const params = new URLSearchParams();
        if (searchValue) params.append('search', searchValue);
        if (statusValue) params.append('status', statusValue);
        
        // Perform AJAX search
        fetch(`{{ route('management.users.operators.index') }}?${params.toString()}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Operators AJAX response received:', data);
            
            if (data.success && data.data) {
                const { operators, pagination } = data.data;
                
                // Update table content
                if (operatorsTable) {
                    const tbody = operatorsTable.querySelector('tbody');
                    if (tbody) {
                        tbody.innerHTML = generateOperatorRows(operators);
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
            }
            
            hideLoadingState();
        })
        .catch(error => {
            console.error('Search error:', error);
            hideLoadingState();
            showNotification('error', 'Search failed. Please try again.');
        });
    }
    
    function showLoadingState() {
        const tbody = operatorsTable ? operatorsTable.querySelector('tbody') : null;
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="d-flex align-items-center justify-content-center">
                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                            <span>Searching...</span>
                        </div>
                    </td>
                </tr>
            `;
        }
    }
    
    function hideLoadingState() {
        // Loading state will be replaced by search results
    }
    
    function generateOperatorRows(operators) {
        if (!operators || operators.length === 0) {
            return `
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-building text-muted mb-2" style="font-size: 2rem;"></i>
                            <h6 class="text-muted mb-1">No Operators Found</h6>
                            <small class="text-muted">No operators match your search criteria.</small>
                        </div>
                    </td>
                </tr>
            `;
        }
        
        return operators.map(operator => {
            const avatarHtml = operator.profile_image 
                ? `<img src="/storage/${operator.profile_image}" alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px;">`
                : `<div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fas fa-building"></i></div>`;
            
            const statusBadge = operator.status === 'active'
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
                                <div class="fw-semibold">${operator.name}</div>
                                <small class="text-muted">ID: ${operator.id}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>
                            <div class="text-muted small">${operator.email}</div>
                            <div class="text-muted small">${operator.phone || 'N/A'}</div>
                        </div>
                    </td>
                    <td>
                        ${statusBadge}
                    </td>
                    <td>
                        <div class="text-muted small">
                            ${new Date(operator.created_at).toLocaleDateString()}
                        </div>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="/management/users/operators/${operator.id}" 
                               class="btn btn-outline-primary btn-sm" 
                               title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="/management/users/operators/${operator.id}/edit" 
                               class="btn btn-outline-warning btn-sm" 
                               title="Edit Operator">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" 
                                    class="btn btn-outline-danger btn-sm" 
                                    title="Delete Operator"
                                    onclick="confirmDelete(${operator.id}, '${operator.name}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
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

// Function to confirm operator deletion
function confirmDelete(operatorId, operatorName) {
    console.log('Delete function called:', { operatorId, operatorName });
    
    if (confirm(`Are you sure you want to delete "${operatorName}"? This action cannot be undone.`)) {
        console.log('User confirmed deletion');
        
        // Show loading state
        const deleteBtn = event.target.closest('button');
        const originalHTML = deleteBtn.innerHTML;
        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        deleteBtn.disabled = true;
        
        // Use AJAX to delete without page refresh
        fetch(`/management/users/operators/${operatorId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            console.log('Delete response:', response);
            return response.json();
        })
        .then(data => {
            console.log('Delete response data:', data);
            if (data.success) {
                // Remove the row from the table
                const row = deleteBtn.closest('tr');
                row.style.transition = 'opacity 0.3s ease';
                row.style.opacity = '0';
                
                setTimeout(() => {
                    row.remove();
                    
                    // Update the total count if it exists
                    const totalCountElement = document.querySelector('.badge.bg-primary');
                    if (totalCountElement) {
                        const currentCount = parseInt(totalCountElement.textContent);
                        totalCountElement.textContent = `${currentCount - 1} Total`;
                    }
                    
                    // Show success message
                    showNotification('success', 'Operator deleted successfully!');
                }, 300);
            } else {
                throw new Error(data.message || 'Delete failed');
            }
        })
        .catch(error => {
            console.error('Delete failed:', error);
            alert('Error: ' + error.message);
            deleteBtn.innerHTML = originalHTML;
            deleteBtn.disabled = false;
        });
    } else {
        console.log('User cancelled deletion');
    }
}

// Notification function
function showNotification(type, message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}
</script>
@endpush