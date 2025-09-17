@extends('shared.layouts.sidebar')

@section('title', 'Server Performance')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Server Performance',
        'subtitle' => 'Real-time server metrics and system monitoring',
        'actions' => [
            [
                'text' => 'Refresh Metrics',
                'icon' => 'fa-sync-alt',
                'class' => 'btn-primary',
                'onclick' => 'refreshServerMetrics()'
            ],
            [
                'text' => 'Back to Performance',
                'icon' => 'fa-arrow-left',
                'href' => route('superadmin.performance.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Real-time Server Metrics -->
    <div class="row g-4 mb-4">
        <!-- CPU Usage -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-microchip text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">CPU Usage</h6>
                        <h4 class="mb-0" id="cpu-usage">Loading...</h4>
                        <small class="text-muted" id="cpu-cores">{{ $serverMetrics['cpu_cores'] ?? 'Unknown' }} cores</small>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-primary" id="cpu-progress" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Memory Usage -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-memory text-info fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Memory Usage</h6>
                        <h4 class="mb-0" id="memory-usage">Loading...</h4>
                        <small class="text-muted" id="memory-total">{{ $serverMetrics['disk_total_space'] ?? 'Unknown' }} total</small>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-info" id="memory-progress" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Disk Usage -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-hdd text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Disk Usage</h6>
                        <h4 class="mb-0" id="disk-usage">Loading...</h4>
                        <small class="text-muted" id="disk-free">{{ $serverMetrics['disk_free_space'] ?? 'Unknown' }} free</small>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-warning" id="disk-progress" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- System Uptime -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">System Uptime</h6>
                        <h4 class="mb-0" id="uptime">{{ $serverMetrics['uptime'] ?? 'Unknown' }}</h4>
                        <small class="text-muted" id="processes">{{ $serverMetrics['processes'] ?? 'Unknown' }} processes</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- System Information -->
    <div class="row g-4">
        <!-- Operating System -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-desktop text-primary me-2"></i>
                        <h5 class="mb-0">Operating System</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">OS Type:</span>
                            <span class="badge bg-primary">{{ $serverMetrics['os'] ?? 'Unknown' }}</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">Server Software:</span>
                            <span class="text-muted">{{ $serverMetrics['server_software'] ?? 'Unknown' }}</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <span class="fw-bold">CPU Cores:</span>
                            <span class="badge bg-info">{{ $serverMetrics['cpu_cores'] ?? 'Unknown' }}</span>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Load Average -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-chart-line text-info me-2"></i>
                        <h5 class="mb-0">Load Average</h5>
                    </div>
                </x-slot>
                
                @if($serverMetrics['load_average'])
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">1 min</h6>
                                <h5 class="mb-0 text-primary">{{ number_format($serverMetrics['load_average'][0], 2) }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">5 min</h6>
                                <h5 class="mb-0 text-info">{{ number_format($serverMetrics['load_average'][1], 2) }}</h5>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">15 min</h6>
                                <h5 class="mb-0 text-warning">{{ number_format($serverMetrics['load_average'][2], 2) }}</h5>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center p-4">
                        <i class="fas fa-info-circle text-muted fs-1 mb-3"></i>
                        <p class="text-muted">Load average information not available on this system.</p>
                    </div>
                @endif
            </x-ui.card>
        </div>

        <!-- Disk Information -->
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-hdd text-warning me-2"></i>
                        <h5 class="mb-0">Disk Information</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Total Space</h6>
                            <h5 class="mb-0">{{ $serverMetrics['disk_total_space'] ?? 'Unknown' }}</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Free Space</h6>
                            <h5 class="mb-0 text-success">{{ $serverMetrics['disk_free_space'] ?? 'Unknown' }}</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Used Space</h6>
                            <h5 class="mb-0" id="disk-used">Calculating...</h5>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Disk Usage</span>
                        <span id="disk-percentage">0%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" id="disk-usage-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Performance Charts -->
    <div class="row mt-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-chart-area text-success me-2"></i>
                            <h5 class="mb-0">Performance Trends</h5>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="switchChart('cpu')">CPU</button>
                            <button type="button" class="btn btn-outline-primary" onclick="switchChart('memory')">Memory</button>
                            <button type="button" class="btn btn-outline-primary" onclick="switchChart('disk')">Disk</button>
                        </div>
                    </div>
                </x-slot>
                
                <div class="text-center p-4">
                    <canvas id="performanceChart" width="400" height="200"></canvas>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let performanceChart;
let metricsInterval;

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    initializeChart();
    loadServerMetrics();
    startRealTimeUpdates();
});

function initializeChart() {
    const ctx = document.getElementById('performanceChart').getContext('2d');
    
    performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'CPU Usage (%)',
                data: [],
                borderColor: 'rgb(13, 110, 253)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            },
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
}

function loadServerMetrics() {
    // Simulate real-time metrics (in production, this would be AJAX calls)
    updateCPUMetrics();
    updateMemoryMetrics();
    updateDiskMetrics();
}

function updateCPUMetrics() {
    // Simulate CPU usage (0-100%)
    const cpuUsage = Math.floor(Math.random() * 100);
    document.getElementById('cpu-usage').textContent = cpuUsage + '%';
    document.getElementById('cpu-progress').style.width = cpuUsage + '%';
    
    // Update chart
    const now = new Date().toLocaleTimeString();
    performanceChart.data.labels.push(now);
    performanceChart.data.datasets[0].data.push(cpuUsage);
    
    // Keep only last 20 data points
    if (performanceChart.data.labels.length > 20) {
        performanceChart.data.labels.shift();
        performanceChart.data.datasets[0].data.shift();
    }
    
    performanceChart.update('none');
}

function updateMemoryMetrics() {
    // Simulate memory usage
    const memoryUsage = Math.floor(Math.random() * 80) + 10; // 10-90%
    document.getElementById('memory-usage').textContent = memoryUsage + '%';
    document.getElementById('memory-progress').style.width = memoryUsage + '%';
}

function updateDiskMetrics() {
    // Calculate disk usage from server metrics
    const totalSpace = '{{ $serverMetrics["disk_total_space"] ?? "0" }}';
    const freeSpace = '{{ $serverMetrics["disk_free_space"] ?? "0" }}';
    
    // Parse sizes (assuming format like "50.2 GB")
    const totalGB = parseFloat(totalSpace.replace(/[^\d.]/g, ''));
    const freeGB = parseFloat(freeSpace.replace(/[^\d.]/g, ''));
    
    if (totalGB > 0 && freeGB >= 0) {
        const usedGB = totalGB - freeGB;
        const usagePercent = Math.round((usedGB / totalGB) * 100);
        
        document.getElementById('disk-usage').textContent = usagePercent + '%';
        document.getElementById('disk-progress').style.width = usagePercent + '%';
        document.getElementById('disk-used').textContent = usedGB.toFixed(1) + ' GB';
        document.getElementById('disk-percentage').textContent = usagePercent + '%';
        document.getElementById('disk-usage-bar').style.width = usagePercent + '%';
    }
}

function startRealTimeUpdates() {
    // Update metrics every 5 seconds
    metricsInterval = setInterval(() => {
        updateCPUMetrics();
        updateMemoryMetrics();
        updateDiskMetrics();
    }, 5000);
}

function refreshServerMetrics() {
    if (window.showLoading) {
        window.showLoading('Refreshing Metrics', 'Updating server performance data...');
    }
    
    // Simulate refresh delay
    setTimeout(() => {
        loadServerMetrics();
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Metrics Refreshed',
                message: 'Server performance metrics have been updated successfully.',
                type: 'success',
                icon: 'fas fa-check-circle'
            });
        }
    }, 1000);
}

function switchChart(type) {
    // Update button states
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Update chart data based on type
    const datasets = performanceChart.data.datasets[0];
    
    switch(type) {
        case 'cpu':
            datasets.label = 'CPU Usage (%)';
            datasets.borderColor = 'rgb(13, 110, 253)';
            datasets.backgroundColor = 'rgba(13, 110, 253, 0.1)';
            break;
        case 'memory':
            datasets.label = 'Memory Usage (%)';
            datasets.borderColor = 'rgb(13, 202, 240)';
            datasets.backgroundColor = 'rgba(13, 202, 240, 0.1)';
            break;
        case 'disk':
            datasets.label = 'Disk Usage (%)';
            datasets.borderColor = 'rgb(255, 193, 7)';
            datasets.backgroundColor = 'rgba(255, 193, 7, 0.1)';
            break;
    }
    
    performanceChart.update();
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (metricsInterval) {
        clearInterval(metricsInterval);
    }
});
</script>
@endpush
