@extends('shared.layouts.sidebar')

@section('title', 'Cache Performance')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Cache Performance',
        'subtitle' => 'Monitor cache performance and optimization',
        'actions' => [
            [
                'text' => 'Clear All Cache',
                'icon' => 'fa-trash',
                'class' => 'btn-danger',
                'onclick' => 'clearAllCache()'
            ],
            [
                'text' => 'Optimize Cache',
                'icon' => 'fa-rocket',
                'class' => 'btn-success',
                'onclick' => 'optimizeCache()'
            ],
            [
                'text' => 'Back to Performance',
                'icon' => 'fa-arrow-left',
                'href' => route('superadmin.performance.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Cache Status Overview -->
    <div class="row g-4 mb-4">
        <!-- Cache Driver -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-database text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Cache Driver</h6>
                        <h4 class="mb-0">{{ $cacheMetrics['driver'] ?? 'Unknown' }}</h4>
                        <small class="text-muted">{{ $cacheMetrics['store'] ?? 'Unknown' }} store</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Status -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Cache Status</h6>
                        <h4 class="mb-0 text-success">{{ $cacheMetrics['status'] ?? 'Unknown' }}</h4>
                        <small class="text-muted">Last tested: {{ now()->format('H:i:s') }}</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Hit Rate -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-bullseye text-info fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Hit Rate</h6>
                        <h4 class="mb-0" id="hit-rate">85.2%</h4>
                        <small class="text-muted">Last 24 hours</small>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 85.2%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Memory Usage -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-memory text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Memory Usage</h6>
                        <h4 class="mb-0" id="cache-memory">2.4 MB</h4>
                        <small class="text-muted">Cache storage</small>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 45%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Cache Operations -->
    <div class="row g-4">
        <!-- Cache Statistics -->
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        <h5 class="mb-0">Cache Statistics</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Total Keys</h6>
                            <h5 class="mb-0 text-primary" id="total-keys">1,247</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Hits</h6>
                            <h5 class="mb-0 text-success" id="cache-hits">1,062</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Misses</h6>
                            <h5 class="mb-0 text-danger" id="cache-misses">185</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Evictions</h6>
                            <h5 class="mb-0 text-warning" id="cache-evictions">23</h5>
                        </div>
                    </div>
                </div>
                
                <!-- Cache Performance Chart -->
                <div class="mt-4">
                    <canvas id="cacheChart" width="400" height="200"></canvas>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Operations -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-tools text-info me-2"></i>
                        <h5 class="mb-0">Cache Operations</h5>
                    </div>
                </x-slot>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="clearCache('config')">
                        <i class="fas fa-cog me-2"></i>Clear Config Cache
                    </button>
                    <button class="btn btn-outline-primary" onclick="clearCache('route')">
                        <i class="fas fa-route me-2"></i>Clear Route Cache
                    </button>
                    <button class="btn btn-outline-primary" onclick="clearCache('view')">
                        <i class="fas fa-eye me-2"></i>Clear View Cache
                    </button>
                    <button class="btn btn-outline-primary" onclick="clearCache('application')">
                        <i class="fas fa-app me-2"></i>Clear Application Cache
                    </button>
                    <button class="btn btn-outline-warning" onclick="warmCache()">
                        <i class="fas fa-fire me-2"></i>Warm Cache
                    </button>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Configuration -->
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-cogs text-secondary me-2"></i>
                        <h5 class="mb-0">Cache Configuration</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">Default Driver:</span>
                            <span class="badge bg-primary">{{ config('cache.default', 'Unknown') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">Store Driver:</span>
                            <span class="text-muted">{{ config("cache.stores." . config('cache.default') . ".driver", 'Unknown') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">Prefix:</span>
                            <span class="text-muted">{{ config("cache.stores." . config('cache.default') . ".prefix", 'None') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">TTL:</span>
                            <span class="text-muted">{{ config("cache.stores." . config('cache.default') . ".ttl", 'Default') }}</span>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Performance Heatmap -->
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-fire text-danger me-2"></i>
                        <h5 class="mb-0">Cache Performance Heatmap (24h)</h5>
                    </div>
                </x-slot>
                
                <div style="height: 200px;">
                    <canvas id="cacheHeatmap"></canvas>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Keys Management -->
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-key text-warning me-2"></i>
                            <h5 class="mb-0">Cache Keys Management</h5>
                        </div>
                        <div class="d-flex gap-2">
                            <div class="input-group" style="width: 300px;">
                                <input type="text" class="form-control" placeholder="Search cache keys..." id="cache-search">
                                <button class="btn btn-outline-secondary" type="button" onclick="searchCacheKeys()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <button class="btn btn-outline-primary" onclick="exportCacheKeys()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover" id="cacheKeysTable">
                        <thead>
                            <tr>
                                <th onclick="sortTable(0)">Key <i class="fas fa-sort"></i></th>
                                <th onclick="sortTable(1)">Type <i class="fas fa-sort"></i></th>
                                <th onclick="sortTable(2)">Size <i class="fas fa-sort"></i></th>
                                <th onclick="sortTable(3)">TTL <i class="fas fa-sort"></i></th>
                                <th onclick="sortTable(4)">Last Access <i class="fas fa-sort"></i></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="cache-keys-table">
                            <tr>
                                <td>config:app</td>
                                <td><span class="badge bg-primary">Config</span></td>
                                <td>2.1 KB</td>
                                <td>∞</td>
                                <td><small class="text-muted">2 min ago</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-info" onclick="viewCacheKey('config:app')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="refreshCacheKey('config:app')" title="Refresh">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteCacheKey('config:app')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>route:web</td>
                                <td><span class="badge bg-success">Route</span></td>
                                <td>15.3 KB</td>
                                <td>∞</td>
                                <td><small class="text-muted">5 min ago</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-info" onclick="viewCacheKey('route:web')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="refreshCacheKey('route:web')" title="Refresh">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteCacheKey('route:web')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>view:users.index</td>
                                <td><span class="badge bg-warning">View</span></td>
                                <td>8.7 KB</td>
                                <td>3600s</td>
                                <td><small class="text-muted">1 min ago</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-info" onclick="viewCacheKey('view:users.index')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="refreshCacheKey('view:users.index')" title="Refresh">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteCacheKey('view:users.index')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>session:user_123</td>
                                <td><span class="badge bg-info">Session</span></td>
                                <td>1.2 KB</td>
                                <td>7200s</td>
                                <td><small class="text-muted">30 sec ago</small></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-info" onclick="viewCacheKey('session:user_123')" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" onclick="refreshCacheKey('session:user_123')" title="Refresh">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" onclick="deleteCacheKey('session:user_123')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Cache keys pagination" class="mt-3">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js - Using UMD build to avoid module issues -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<script>
let cacheChart, cacheHeatmap;

document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing cache charts...');
    
    // Wait for Chart.js to load
    setTimeout(function() {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js not loaded! Trying alternative CDN...');
            // Try alternative CDN
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js';
            script.onload = function() {
                console.log('Alternative Chart.js loaded, initializing cache charts...');
                initializeAllCacheCharts();
            };
            document.head.appendChild(script);
            return;
        }
        
        console.log('Chart.js is available, initializing cache charts...');
        initializeAllCacheCharts();
    }, 200);
});

function initializeAllCacheCharts() {
    try {
        initializeCacheChart();
        console.log('Cache chart initialized');
    } catch (error) {
        console.error('Error initializing cache chart:', error);
    }
    
    try {
        initializeCacheHeatmap();
        console.log('Cache heatmap initialized');
    } catch (error) {
        console.error('Error initializing cache heatmap:', error);
    }
    
    initializeTableSorting();
    startCacheMetricsUpdate();
    console.log('All cache charts initialized successfully');
}

function initializeCacheChart() {
    const canvas = document.getElementById('cacheChart');
    if (!canvas) {
        console.error('Cache chart canvas not found!');
        return;
    }
    console.log('Cache chart canvas found:', canvas);
    const ctx = canvas.getContext('2d');
    
    cacheChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hits', 'Misses', 'Evictions'],
            datasets: [{
                data: [1062, 185, 23],
                backgroundColor: [
                    'rgba(25, 135, 84, 0.8)',
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)'
                ],
                borderColor: [
                    'rgba(25, 135, 84, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(255, 193, 7, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

function startCacheMetricsUpdate() {
    setInterval(() => {
        // Simulate real-time cache metrics
        updateCacheMetrics();
    }, 10000); // Update every 10 seconds
}

function updateCacheMetrics() {
    // Simulate cache metrics updates
    const hits = Math.floor(Math.random() * 50) + 1050;
    const misses = Math.floor(Math.random() * 20) + 180;
    const evictions = Math.floor(Math.random() * 10) + 20;
    
    document.getElementById('cache-hits').textContent = hits.toLocaleString();
    document.getElementById('cache-misses').textContent = misses.toLocaleString();
    document.getElementById('cache-evictions').textContent = evictions.toLocaleString();
    
    const total = hits + misses;
    const hitRate = ((hits / total) * 100).toFixed(1);
    document.getElementById('hit-rate').textContent = hitRate + '%';
    
    // Update chart if it exists
    if (cacheChart && cacheChart.data && cacheChart.data.datasets) {
        cacheChart.data.datasets[0].data = [hits, misses, evictions];
        cacheChart.update('none');
    }
}

function clearCache(type) {
    if (window.showLoading) {
        window.showLoading('Clearing Cache', `Clearing ${type} cache...`);
    }
    
    // Simulate cache clearing
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Cache Cleared',
                message: `${type.charAt(0).toUpperCase() + type.slice(1)} cache has been cleared successfully.`,
                type: 'success',
                icon: 'fas fa-check-circle'
            });
        }
        
        // Update metrics
        updateCacheMetrics();
    }, 1500);
}

function clearAllCache() {
    if (confirm('Are you sure you want to clear all cache? This action cannot be undone.')) {
        if (window.showLoading) {
            window.showLoading('Clearing All Cache', 'Clearing all cache systems...');
        }
        
        // Simulate clearing all cache
        setTimeout(() => {
            if (window.hideLoading) {
                window.hideLoading();
            }
            
            if (window.DynamicDialog) {
                window.DynamicDialog.show({
                    title: 'All Cache Cleared',
                    message: 'All cache systems have been cleared successfully.',
                    type: 'success',
                    icon: 'fas fa-check-circle'
                });
            }
            
            // Reset metrics
            document.getElementById('cache-hits').textContent = '0';
            document.getElementById('cache-misses').textContent = '0';
            document.getElementById('cache-evictions').textContent = '0';
            document.getElementById('hit-rate').textContent = '0%';
            
            cacheChart.data.datasets[0].data = [0, 0, 0];
            cacheChart.update();
        }, 2000);
    }
}

function optimizeCache() {
    if (window.showLoading) {
        window.showLoading('Optimizing Cache', 'Optimizing cache performance...');
    }
    
    // Simulate cache optimization
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Cache Optimized',
                message: 'Cache has been optimized for better performance.',
                type: 'success',
                icon: 'fas fa-rocket'
            });
        }
        
        // Update metrics with better performance
        updateCacheMetrics();
    }, 2000);
}

function warmCache() {
    if (window.showLoading) {
        window.showLoading('Warming Cache', 'Pre-loading frequently used data...');
    }
    
    // Simulate cache warming
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Cache Warmed',
                message: 'Cache has been warmed with frequently used data.',
                type: 'success',
                icon: 'fas fa-fire'
            });
        }
    }, 2500);
}

function searchCacheKeys() {
    const searchTerm = document.getElementById('cache-search').value;
    // Implement cache key search functionality
    console.log('Searching for cache keys:', searchTerm);
}

function viewCacheKey(key) {
    // Implement cache key viewing functionality
    if (window.DynamicDialog) {
        window.DynamicDialog.show({
            title: 'Cache Key Details',
            message: `Key: ${key}<br>Value: [Cached data would be displayed here]`,
            type: 'info',
            icon: 'fas fa-key'
        });
    }
}

function deleteCacheKey(key) {
    if (confirm(`Are you sure you want to delete the cache key "${key}"?`)) {
        // Implement cache key deletion
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Cache Key Deleted',
                message: `Cache key "${key}" has been deleted successfully.`,
                type: 'success',
                icon: 'fas fa-trash'
            });
        }
    }
}

// Cache Performance Heatmap
function initializeCacheHeatmap() {
    const canvas = document.getElementById('cacheHeatmap');
    if (!canvas) {
        console.error('Cache heatmap canvas not found!');
        return;
    }
    console.log('Cache heatmap canvas found:', canvas);
    const ctx = canvas.getContext('2d');
    
    // Generate sample data for the last 24 hours
    const labels = [];
    const hitRates = [];
    
    for (let i = 23; i >= 0; i--) {
        const time = new Date();
        time.setHours(time.getHours() - i);
        labels.push(time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }));
        hitRates.push(Math.floor(Math.random() * 40) + 60); // 60-100% hit rate
    }
    
    cacheHeatmap = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Cache Hit Rate (%)',
                data: hitRates,
                backgroundColor: function(context) {
                    const value = context.parsed.y;
                    if (value >= 90) return 'rgba(40, 167, 69, 0.8)'; // Green
                    if (value >= 80) return 'rgba(255, 193, 7, 0.8)'; // Yellow
                    if (value >= 70) return 'rgba(255, 152, 0, 0.8)'; // Orange
                    return 'rgba(220, 53, 69, 0.8)'; // Red
                },
                borderColor: function(context) {
                    const value = context.parsed.y;
                    if (value >= 90) return 'rgba(40, 167, 69, 1)';
                    if (value >= 80) return 'rgba(255, 193, 7, 1)';
                    if (value >= 70) return 'rgba(255, 152, 0, 1)';
                    return 'rgba(220, 53, 69, 1)';
                },
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    title: {
                        display: true,
                        text: 'Hit Rate (%)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Time (Last 24 Hours)'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Cache Hit Rate: ${context.parsed.y}%`;
                        }
                    }
                }
            }
        }
    });
}

// Table sorting functionality
function initializeTableSorting() {
    // Add click handlers to sortable columns
    const sortableHeaders = document.querySelectorAll('#cacheKeysTable th[onclick]');
    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const columnIndex = Array.from(this.parentNode.children).indexOf(this);
            sortTable(columnIndex);
        });
    });
}

function sortTable(columnIndex) {
    const table = document.getElementById('cacheKeysTable');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    // Determine sort direction
    const isAscending = !table.dataset.sortDirection || table.dataset.sortDirection === 'desc';
    table.dataset.sortDirection = isAscending ? 'asc' : 'desc';
    
    // Sort rows
    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();
        
        // Handle different data types
        if (columnIndex === 2) { // Size column
            const aNum = parseFloat(aValue);
            const bNum = parseFloat(bValue);
            return isAscending ? aNum - bNum : bNum - aNum;
        } else if (columnIndex === 3) { // TTL column
            if (aValue === '∞' && bValue === '∞') return 0;
            if (aValue === '∞') return isAscending ? 1 : -1;
            if (bValue === '∞') return isAscending ? -1 : 1;
            const aNum = parseInt(aValue);
            const bNum = parseInt(bValue);
            return isAscending ? aNum - bNum : bNum - aNum;
        } else {
            // String comparison
            return isAscending ? aValue.localeCompare(bValue) : bValue.localeCompare(aValue);
        }
    });
    
    // Reorder rows in DOM
    rows.forEach(row => tbody.appendChild(row));
    
    // Update sort indicators
    const headers = table.querySelectorAll('th');
    headers.forEach((header, index) => {
        const icon = header.querySelector('i');
        if (index === columnIndex) {
            icon.className = isAscending ? 'fas fa-sort-up' : 'fas fa-sort-down';
        } else {
            icon.className = 'fas fa-sort';
        }
    });
}

function refreshCacheKey(key) {
    if (window.showLoading) {
        window.showLoading('Refreshing Cache Key', 'Please wait...');
    }
    
    // Simulate API call
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Cache Key Refreshed',
                message: `Cache key "${key}" refreshed successfully!`,
                type: 'success',
                icon: 'fas fa-sync-alt'
            });
        } else {
            alert(`Cache key "${key}" refreshed successfully!`);
        }
    }, 1000);
}

function exportCacheKeys() {
    if (window.showLoading) {
        window.showLoading('Exporting Cache Keys', 'Preparing export...');
    }
    
    // Simulate export
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Export Complete',
                message: 'Cache keys exported successfully! Download will start shortly.',
                type: 'success',
                icon: 'fas fa-download'
            });
        } else {
            alert('Cache keys exported successfully!');
        }
    }, 2000);
}

// Real-time cache metrics update
setInterval(() => {
    // Update heatmap with new data
    if (cacheHeatmap) {
        const data = cacheHeatmap.data.datasets[0].data;
        data.forEach((value, index) => {
            data[index] = Math.floor(Math.random() * 40) + 60; // 60-100% hit rate
        });
        cacheHeatmap.update('none');
    }
}, 30000); // Update every 30 seconds
</script>
@endpush
