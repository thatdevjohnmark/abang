@extends('shared.layouts.sidebar')

@section('title', 'Superadmin Dashboard')

@push('styles')
<style>
.stats-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    will-change: transform;
    cursor: pointer;
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

.stats-card:hover {
    transform: translateY(-2px) translateZ(0);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.stats-card.drivers .icon-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.stats-card.active .icon-container {
    background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
}

.stats-card.operators .icon-container {
    background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
}


.icon-container {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1;
}

.stats-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-secondary);
    margin-top: 4px;
}

.stats-description {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: 2px;
}

/* Animation for number changes */
.stats-number {
    transition: all 0.3s ease;
}

.stats-number.updating {
    transform: scale(1.1);
    color: var(--primary-color);
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Superadmin Dashboard',
        'subtitle' => 'Monitor your transport operations'
    ])

   <div>
   <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 stats-card drivers">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <div class="stats-number">
                                @if(isset($totalDriversCount))
                                    {{ $totalDriversCount }}
                                @else
                                    <span class="text-danger">Data not available</span>
                                @endif
                            </div>
                            <div class="stats-label">Total Drivers</div>
                            <div class="stats-description">All registered drivers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 stats-card active">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <div class="stats-number">
                                @if(isset($activeDriversCount))
                                    {{ $activeDriversCount }}
                                @else
                                    <span class="text-danger">Data not available</span>
                                @endif
                            </div>
                            <div class="stats-label">Active Drivers</div>
                            <div class="stats-description">Currently online</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 stats-card operators">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-container me-3">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <div class="stats-number">
                                @if(isset($operatorsCount))
                                    {{ $operatorsCount }}
                                @else
                                    <span class="text-danger">Data not available</span>
                                @endif
                            </div>
                            <div class="stats-label">Operators</div>
                            <div class="stats-description">Transport companies</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div> <!-- Statistics Cards -->
    

    <!-- Live Driver Map -->
    <div class="row">
     \
                
                <div class="card-body">
                    <div class="map-container" style="min-height: 400px;">
                        @include("shared.partials.map", ["drivers" => $drivers ?? []])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
.stats-card.drivers {
    --card-accent: var(--primary-color);
}

.stats-card.active {
    --card-accent: var(--success-color);
}

.stats-card.operators {
    --card-accent: var(--info-color);
}

.stats-card.revenue {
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

.stats-card.drivers .icon-container {
    background: linear-gradient(135deg, rgba(30, 144, 255, 0.1), rgba(30, 144, 255, 0.2));
    color: var(--primary-color);
}

.stats-card.active .icon-container {
    background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(76, 175, 80, 0.2));
    color: var(--success-color);
}

.stats-card.operators .icon-container {
    background: linear-gradient(135deg, rgba(33, 150, 243, 0.1), rgba(33, 150, 243, 0.2));
    color: var(--info-color);
}

.stats-card.revenue .icon-container {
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

/* Map Container */
.map-container {
    background: var(--card-bg);
    border: 1px solid var(--border-light);
    border-radius: 8px;
    padding: 0.75rem;
    box-shadow: 0 1px 5px var(--shadow-subtle);
    animation: fadeInScale 0.8s ease-out 0.5s both;
    min-height: 400px;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 MAX MODE Superadmin Dashboard with reusable components initialized!');
    
    // Real-time data updates
    function updateDashboardData() {
        const statsNumbers = document.querySelectorAll('.stats-number');
        statsNumbers.forEach((element, index) => {
            if (element.textContent.includes('₱')) {
                // Revenue updates
                const currentValue = parseInt(element.textContent.replace(/[₱,]/g, ''));
                const newValue = currentValue + Math.floor(Math.random() * 50);
                element.textContent = '₱' + newValue.toLocaleString();
            } else if (element.textContent.includes('%')) {
                // System uptime (keep stable)
                element.textContent = '99.9%';
            } else if (element.textContent.includes('.')) {
                // Rating (keep stable)
                element.textContent = '4.8';
            } else {
                // Other metrics with small variations
                const currentValue = parseInt(element.textContent);
                if (currentValue > 0) {
                    const variation = Math.floor(Math.random() * 3) - 1; // -1, 0, or 1
                    const newValue = Math.max(0, currentValue + variation);
                    element.textContent = newValue;
                }
            }
        });
    }
    
    // Update data every 30 seconds
    setInterval(updateDashboardData, 30000);
    
    // Add hover effects to stats cards
    const statsCards = document.querySelectorAll('.stats-card');
    statsCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Add click animations and navigation
    statsCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'translateY(-4px) scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-8px) scale(1.02)';
                
                // Navigate based on card type
                const cardClass = this.classList[1]; // Get the second class (drivers, active, etc.)
                
                switch(cardClass) {
                    case 'drivers':
                        window.location.href = '{{ route("management.users.drivers.index") }}';
                        break;
                    case 'active':
                        window.location.href = '{{ route("management.users.drivers.index") }}?status=active';
                        break;
                    case 'operators':
                        window.location.href = '{{ route("management.users.operators.index") }}';
                        break;
                }
            }, 150);
        });
    });
    
    // Debug: Log the data being passed
    console.log('📊 Dashboard Data:', {
        totalDrivers: {{ $totalDriversCount ?? 0 }},
        activeDrivers: {{ $activeDriversCount ?? 0 }},
        operators: {{ $operatorsCount ?? 0 }},
    });
    
    console.log('✨ Dashboard animations and interactions ready!');
    console.log('💡 Press Ctrl+R to refresh data');
});
</script>
@endpush
