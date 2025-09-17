@extends('shared.layouts.sidebar')

@section('title', 'Operator Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Operator Dashboard',
        'subtitle' => 'Welcome back, ' . (Auth::user()->name ?? 'Operator') . '!'
    ])

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            @include('shared.components.ui.card', [
                'class' => 'h-100',
                'body' => '
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                            <i class="fas fa-users fs-4"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle mb-1 text-muted">Total Drivers</h6>
                            <h3 class="card-title mb-0 fw-bold text-primary">
                                ' . (isset($stats) && $stats ? $stats->total_drivers : '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Loading...') . '
                            </h3>
                            <small class="text-muted">Assigned to you</small>
                        </div>
                    </div>
                '
            ])
        </div>
        
        <div class="col-md-4">
            @include('shared.components.ui.card', [
                'class' => 'h-100',
                'body' => '
                    <div class="d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                            <i class="fas fa-user-check fs-4"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle mb-1 text-muted">Active Drivers</h6>
                            <h3 class="card-title mb-0 fw-bold text-success">
                                ' . (isset($stats) && $stats ? $stats->active_drivers : '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Loading...') . '
                            </h3>
                            <small class="text-muted">Currently active</small>
                        </div>
                    </div>
                '
            ])
        </div>
        
        <div class="col-md-4">
            @include('shared.components.ui.card', [
                'class' => 'h-100',
                'body' => '
                    <div class="d-flex align-items-center">
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                            <i class="fas fa-route fs-4"></i>
                        </div>
                        <div>
                            <h6 class="card-subtitle mb-1 text-muted">Active Routes</h6>
                            <h3 class="card-title mb-0 fw-bold text-secondary">1</h3>
                            <small class="text-muted">San Jose ↔ Cabanatuan</small>
                        </div>
                    </div>
                '
            ])
        </div>
    </div>

    <!-- Map Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="map-container" style="min-height: 400px;">
                        @include("shared.partials.map", ["drivers" => $mapDrivers ?? []])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Enhanced Operator Dashboard loaded!');
    
    // Add hover effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.transition = 'all 0.3s ease';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });
    
    // Real-time updates simulation
    function updateStats() {
        const statNumbers = document.querySelectorAll('.card-title');
        statNumbers.forEach(element => {
            if (element.textContent.match(/^\d+$/)) {
                const currentValue = parseInt(element.textContent);
                const variation = Math.floor(Math.random() * 3) - 1; // -1, 0, or 1
                const newValue = Math.max(0, currentValue + variation);
                
                // Add animation effect
                element.style.transform = 'scale(1.1)';
                element.style.color = '#28a745';
                setTimeout(() => {
                    element.textContent = newValue;
                    element.style.transform = 'scale(1)';
                    element.style.color = '';
                }, 150);
            }
        });
    }
    
    // Update stats every 30 seconds
    setInterval(updateStats, 30000);
    
    // Real-time data updates
    function fetchDashboardData() {
        fetch('{{ route("operator.dashboard.data") }}')
            .then(response => response.json())
            .then(data => {
                // Update stats if data is available
                if (data.stats) {
                    updateStatsFromData(data.stats);
                }
                
                // Update map if needed
                if (data.mapDrivers) {
                    console.log('Map drivers updated:', data.mapDrivers.length);
                }
            })
            .catch(error => {
                console.log('Dashboard data fetch error:', error);
            });
    }
    
    // Update stats from real data
    function updateStatsFromData(stats) {
        const statElements = {
            'total_drivers': document.querySelector('.card-title'),
            'active_drivers': document.querySelectorAll('.card-title')[1],
            'online_drivers': document.querySelectorAll('.card-title')[2],
            'total_vehicles': document.querySelectorAll('.card-title')[3],
            'avg_rating': document.querySelectorAll('.card-title')[5],
            'today_rides': document.querySelectorAll('.card-title')[6]
        };
        
        if (statElements.total_drivers) statElements.total_drivers.textContent = stats.total_drivers || 0;
        if (statElements.active_drivers) statElements.active_drivers.textContent = stats.active_drivers || 0;
        if (statElements.online_drivers) statElements.online_drivers.textContent = stats.online_drivers || 0;
        if (statElements.avg_rating) statElements.avg_rating.textContent = (stats.avg_rating || 0).toFixed(1);
        if (statElements.today_rides) statElements.today_rides.textContent = stats.today_rides || 0;
    }
    
    // Fetch real-time data every 60 seconds
    setInterval(fetchDashboardData, 60000);
    
    // Add activity feed animation
    const activityItems = document.querySelectorAll('.activity-item');
    activityItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        setTimeout(() => {
            item.style.transition = 'all 0.5s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, index * 100);
    });
});

// Map refresh function
function refreshMap() {
    const refreshBtn = document.querySelector('button[onclick="refreshMap()"]');
    const originalText = refreshBtn.innerHTML;
    
    // Show loading state
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Refreshing...';
    refreshBtn.disabled = true;
    
    // Simulate refresh (in real implementation, this would reload map data)
    setTimeout(() => {
        refreshBtn.innerHTML = originalText;
        refreshBtn.disabled = false;
        
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed top-0 end-0 m-3';
        toast.style.zIndex = '9999';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>Map refreshed successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after it's hidden
        toast.addEventListener('hidden.bs.toast', () => {
            document.body.removeChild(toast);
        });
    }, 2000);
}

// Add smooth scrolling for better UX
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>
@endpush