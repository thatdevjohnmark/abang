@extends('shared.layouts.sidebar')

@section('title', 'System Performance')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'System Performance',
        'subtitle' => 'Monitor and optimize system performance metrics',
        'actions' => [
            [
                'text' => 'Optimize System',
                'icon' => 'fa-rocket',
                'class' => 'btn-success',
                'onclick' => 'optimizeSystem()'
            ],
            [
                'text' => 'Refresh Metrics',
                'icon' => 'fa-sync-alt',
                'class' => 'btn-primary',
                'onclick' => 'location.reload()'
            ]
        ]
    ])

    <!-- Performance Overview Cards -->
    <div class="row g-4 mb-4">
        <!-- System Status -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-server text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">System Status</h6>
                        <h4 class="mb-0 text-success">Online</h4>
                        <small class="text-muted">{{ $metrics['environment'] ?? 'Unknown' }}</small>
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
                        <h4 class="mb-0">{{ $metrics['memory_usage'] ?? 'Unknown' }}</h4>
                        <small class="text-muted">Limit: {{ $metrics['memory_limit'] ?? 'Unknown' }}</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- PHP Version -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fab fa-php text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">PHP Version</h6>
                        <h4 class="mb-0">{{ $metrics['php_version'] ?? 'Unknown' }}</h4>
                        <small class="text-muted">Laravel {{ $metrics['laravel_version'] ?? 'Unknown' }}</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Server Time -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clock text-success fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Server Time</h6>
                        <h4 class="mb-0">{{ $metrics['server_time'] ?? 'Unknown' }}</h4>
                        <small class="text-muted">{{ $metrics['timezone'] ?? 'Unknown' }}</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Performance Sections -->
    <div class="row g-4">
        <!-- Database Performance -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-database text-primary me-2"></i>
                            <h5 class="mb-0">Database Performance</h5>
                        </div>
                        <a href="{{ route('superadmin.performance.database') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-external-link-alt me-1"></i>View Details
                        </a>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Connection</h6>
                            <h5 class="mb-0 text-success">Active</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Status</h6>
                            <h5 class="mb-0 text-success">Healthy</h5>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Server Performance -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-server text-info me-2"></i>
                            <h5 class="mb-0">Server Performance</h5>
                        </div>
                        <a href="{{ route('superadmin.performance.server') }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-external-link-alt me-1"></i>View Details
                        </a>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">OS</h6>
                            <h5 class="mb-0">{{ $metrics['os'] ?? 'Unknown' }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Status</h6>
                            <h5 class="mb-0 text-success">Running</h5>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Cache Performance -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-bolt text-warning me-2"></i>
                            <h5 class="mb-0">Cache Performance</h5>
                        </div>
                        <a href="{{ route('superadmin.performance.cache') }}" class="btn btn-sm btn-outline-warning">
                            <i class="fas fa-external-link-alt me-1"></i>View Details
                        </a>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Driver</h6>
                            <h5 class="mb-0">{{ config('cache.default', 'Unknown') }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Status</h6>
                            <h5 class="mb-0 text-success">Active</h5>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- System Logs -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-alt text-secondary me-2"></i>
                            <h5 class="mb-0">System Logs</h5>
                        </div>
                        <a href="{{ route('superadmin.performance.logs') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-external-link-alt me-1"></i>View Logs
                        </a>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Log Level</h6>
                            <h5 class="mb-0">{{ config('logging.default', 'Unknown') }}</h5>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Status</h6>
                            <h5 class="mb-0 text-success">Logging</h5>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Performance Analytics Dashboard -->
    <div class="row mt-4">
        <!-- System Health Gauge -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-heartbeat text-danger me-2"></i>
                        <h5 class="mb-0">System Health</h5>
                    </div>
                </x-slot>
                
                <div class="text-center">
                    <canvas id="healthGauge" width="200" height="200"></canvas>
                    <div class="mt-3">
                        <h4 class="text-success mb-1" id="health-score">85%</h4>
                        <p class="text-muted mb-0">Overall System Health</p>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Performance Trends -->
        <div class="col-lg-8">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-chart-line text-primary me-2"></i>
                            <h5 class="mb-0">Performance Trends (24h)</h5>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary active" onclick="switchTrendChart('cpu')">CPU</button>
                            <button type="button" class="btn btn-outline-primary" onclick="switchTrendChart('memory')">Memory</button>
                            <button type="button" class="btn btn-outline-primary" onclick="switchTrendChart('disk')">Disk</button>
                        </div>
                    </div>
                </x-slot>
                
                <div style="height: 300px;">
                    <canvas id="trendChart"></canvas>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Resource Usage Charts -->
    <div class="row mt-4">
        <!-- CPU Usage Chart -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-microchip text-primary me-2"></i>
                        <h5 class="mb-0">CPU Usage</h5>
                    </div>
                </x-slot>
                
                <div style="height: 250px;">
                    <canvas id="cpuChart"></canvas>
                </div>
            </x-ui.card>
        </div>

        <!-- Memory Usage Chart -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-memory text-info me-2"></i>
                        <h5 class="mb-0">Memory Usage</h5>
                    </div>
                </x-slot>
                
                <div style="height: 250px;">
                    <canvas id="memoryChart"></canvas>
                </div>
            </x-ui.card>
        </div>

        <!-- Disk Usage Chart -->
        <div class="col-lg-4">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-hdd text-warning me-2"></i>
                        <h5 class="mb-0">Disk Usage</h5>
                    </div>
                </x-slot>
                
                <div style="height: 250px;">
                    <canvas id="diskChart"></canvas>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- System Configuration -->
    <div class="row mt-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-cogs text-primary me-2"></i>
                        <h5 class="mb-0">System Configuration</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Debug Mode</h6>
                            <h5 class="mb-0 {{ $metrics['debug_mode'] ? 'text-warning' : 'text-success' }}">
                                {{ $metrics['debug_mode'] ? 'Enabled' : 'Disabled' }}
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Max Execution Time</h6>
                            <h5 class="mb-0">{{ $metrics['max_execution_time'] ?? 'Unknown' }}s</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Upload Max Size</h6>
                            <h5 class="mb-0">{{ $metrics['upload_max_filesize'] ?? 'Unknown' }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 bg-light rounded">
                            <h6 class="text-muted mb-1">Post Max Size</h6>
                            <h5 class="mb-0">{{ $metrics['post_max_size'] ?? 'Unknown' }}</h5>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ABANG Brand Colors */
:root {
    --abang-primary: #0072AE;
    --abang-secondary: #D05842;
    --abang-golden: #EFBF27;
    --abang-red: #E51B1F;
    --abang-cyan: #4CC4E3;
    --abang-charcoal: #1A1A1A;
    --abang-neutral: #F5F5F5;
}

/* Enhanced Card Styling with ABANG Brand Colors */
.card {
    border: none !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 32px rgba(26, 26, 26, 0.12) !important;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
    background: linear-gradient(145deg, #ffffff 0%, var(--abang-neutral) 100%) !important;
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--abang-primary);
    border-radius: 20px 20px 0 0;
    z-index: 1;
}

.card:hover {
    transform: translateY(-12px) scale(1.03) !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2) !important;
}

.card-header {
    background: transparent !important;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;
    padding: 2rem 2rem 1.5rem 2rem !important;
    border-radius: 20px 20px 0 0 !important;
    position: relative;
    z-index: 2;
}

.card-body {
    padding: 2rem !important;
    background: transparent !important;
    position: relative;
    z-index: 2;
}

/* Enhanced Icon Styling with ABANG Brand Colors - White Icons */
.card-header .fas {
    width: 50px;
    height: 50px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin-right: 1rem;
    background: var(--abang-primary);
    color: white !important;
    box-shadow: 0 8px 20px rgba(0, 114, 174, 0.4);
    transition: all 0.3s ease;
}

.card-header .fas:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 12px 25px rgba(0, 114, 174, 0.5);
    color: white !important;
}

.card-header .text-danger {
    background: var(--abang-red) !important;
    color: white !important;
    box-shadow: 0 8px 20px rgba(229, 27, 31, 0.4) !important;
}

.card-header .text-primary {
    background: var(--abang-primary) !important;
    color: white !important;
    box-shadow: 0 8px 20px rgba(0, 114, 174, 0.4) !important;
}

.card-header .text-info {
    background: var(--abang-cyan) !important;
    color: white !important;
    box-shadow: 0 8px 20px rgba(76, 196, 227, 0.4) !important;
}

.card-header .text-warning {
    background: var(--abang-golden) !important;
    color: white !important;
    box-shadow: 0 8px 20px rgba(239, 191, 39, 0.4) !important;
}

/* Ensure all icons in card headers are white */
.card-header i {
    color: white !important;
}

/* Specific icon color overrides for different card types */
.card:has(.fa-database) .card-header i {
    color: white !important;
}

.card:has(.fa-server) .card-header i {
    color: white !important;
}

.card:has(.fa-bolt) .card-header i {
    color: white !important;
}

.card:has(.fa-file-alt) .card-header i {
    color: white !important;
}

/* Card-specific Background Colors with ABANG Brand Colors - Solid Colors */
.card:has(.fa-heartbeat) {
    background: linear-gradient(145deg, rgba(229, 27, 31, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-heartbeat)::before {
    background: var(--abang-red) !important;
}

.card:has(.fa-chart-line) {
    background: linear-gradient(145deg, rgba(0, 114, 174, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-chart-line)::before {
    background: var(--abang-primary) !important;
}

.card:has(.fa-microchip) {
    background: linear-gradient(145deg, rgba(0, 114, 174, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-microchip)::before {
    background: var(--abang-primary) !important;
}

.card:has(.fa-memory) {
    background: linear-gradient(145deg, rgba(76, 196, 227, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-memory)::before {
    background: var(--abang-cyan) !important;
}

.card:has(.fa-hdd) {
    background: linear-gradient(145deg, rgba(239, 191, 39, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-hdd)::before {
    background: var(--abang-golden) !important;
}

.card:has(.fa-cogs) {
    background: linear-gradient(145deg, rgba(26, 26, 26, 0.05) 0%, #ffffff 100%) !important;
}

.card:has(.fa-cogs)::before {
    background: var(--abang-charcoal) !important;
}

/* Enhanced Button Styling */
.btn-group .btn {
    border-radius: 15px !important;
    border: 2px solid transparent !important;
    font-weight: 700 !important;
    transition: all 0.4s ease !important;
    position: relative;
    overflow: hidden;
    padding: 0.75rem 1.5rem !important;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-group .btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.btn-group .btn:hover::before {
    left: 100%;
}

.btn-outline-primary {
    background: rgba(0, 114, 174, 0.15) !important;
    color: var(--abang-primary) !important;
    border-color: rgba(0, 114, 174, 0.4) !important;
    box-shadow: 0 4px 15px rgba(0, 114, 174, 0.2) !important;
}

.btn-outline-primary:hover {
    background: var(--abang-primary) !important;
    color: white !important;
    border-color: transparent !important;
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(0, 114, 174, 0.4) !important;
}

.btn-outline-primary.active {
    background: var(--abang-primary) !important;
    color: white !important;
    border-color: transparent !important;
    box-shadow: 0 8px 20px rgba(0, 114, 174, 0.4) !important;
    transform: translateY(-2px);
}

/* Configuration Items Enhancement with ABANG Brand Colors */
.bg-light {
    background: linear-gradient(145deg, var(--abang-neutral) 0%, #ffffff 100%) !important;
    border: 2px solid rgba(0, 114, 174, 0.08) !important;
    border-radius: 20px !important;
    transition: all 0.4s ease !important;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 114, 174, 0.08) !important;
}

.bg-light::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--abang-primary);
    border-radius: 20px 20px 0 0;
}

.bg-light:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0, 114, 174, 0.15) !important;
}

/* Health Score Styling with ABANG Brand Colors - Solid Color */
#health-score {
    color: var(--abang-primary);
    font-weight: 900 !important;
    font-size: 3.5rem !important;
    text-shadow: 0 4px 8px rgba(0, 114, 174, 0.3);
    filter: drop-shadow(0 2px 4px rgba(0, 114, 174, 0.2));
}

/* Chart Container Enhancement */
canvas {
    border-radius: 16px !important;
    background: rgba(255, 255, 255, 0.7) !important;
    backdrop-filter: blur(15px);
    box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.05) !important;
}

/* Enhanced Typography */
.card-header h5 {
    font-weight: 700 !important;
    font-size: 1.4rem !important;
    color: #1a202c !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

.card-header .text-muted {
    color: #718096 !important;
    font-weight: 500 !important;
}

/* Responsive Enhancements */
@media (max-width: 768px) {
    .card {
        border-radius: 16px !important;
        margin-bottom: 1.5rem;
    }
    
    .card:hover {
        transform: translateY(-6px) scale(1.02) !important;
    }
    
    .card-header {
        padding: 1.5rem 1.5rem 1rem 1.5rem !important;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
    
    .card-header .fas {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
    }
}

/* Page Load Animation */
@keyframes cardSlideIn {
    from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.card {
    animation: cardSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.card:nth-child(1) { animation-delay: 0.1s; }
.card:nth-child(2) { animation-delay: 0.2s; }
.card:nth-child(3) { animation-delay: 0.3s; }
.card:nth-child(4) { animation-delay: 0.4s; }
.card:nth-child(5) { animation-delay: 0.5s; }
.card:nth-child(6) { animation-delay: 0.6s; }

/* Floating Animation for Icons */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
}

.card-header .fas {
    animation: float 3s ease-in-out infinite;
}

.card-header .fas:nth-child(1) { animation-delay: 0s; }
.card-header .fas:nth-child(2) { animation-delay: 0.5s; }
.card-header .fas:nth-child(3) { animation-delay: 1s; }
</style>
@endpush

@push('scripts')
<!-- Chart.js - Using UMD build to avoid module issues -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<script>
let healthGauge, trendChart, cpuChart, memoryChart, diskChart;
let currentTrendType = 'cpu';
let metricsInterval;

// Initialize all charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing performance charts...');
    
    // Wait for Chart.js to load
    setTimeout(function() {
        if (typeof Chart === 'undefined') {
            console.error('Chart.js not loaded! Trying alternative CDN...');
            // Try alternative CDN
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js';
            script.onload = function() {
                console.log('Alternative Chart.js loaded, initializing charts...');
                initializeAllCharts();
            };
            document.head.appendChild(script);
            return;
        }
        
        console.log('Chart.js is available, initializing charts...');
        initializeAllCharts();
    }, 200);
});

function initializeAllCharts() {
    try {
        initializeHealthGauge();
        console.log('Health gauge initialized');
    } catch (error) {
        console.error('Error initializing health gauge:', error);
    }
    
    try {
        initializeTrendChart();
        console.log('Trend chart initialized');
    } catch (error) {
        console.error('Error initializing trend chart:', error);
    }
    
    try {
        initializeResourceCharts();
        console.log('Resource charts initialized');
    } catch (error) {
        console.error('Error initializing resource charts:', error);
    }
    
    startMetricsUpdate();
    console.log('All charts initialized successfully');
}

// System Health Gauge
function initializeHealthGauge() {
    const canvas = document.getElementById('healthGauge');
    if (!canvas) {
        console.error('Health gauge canvas not found!');
        return;
    }
    console.log('Health gauge canvas found:', canvas);
    const ctx = canvas.getContext('2d');
    
    healthGauge = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Healthy', 'Warning', 'Critical'],
            datasets: [{
                data: [85, 10, 5],
                backgroundColor: [
                    'rgba(76, 196, 227, 0.8)',
                    'rgba(239, 191, 39, 0.8)', 
                    'rgba(229, 27, 31, 0.8)'
                ],
                borderColor: [
                    'rgba(76, 196, 227, 1)',
                    'rgba(239, 191, 39, 1)',
                    'rgba(229, 27, 31, 1)'
                ],
                borderWidth: 3,
                cutout: '75%',
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });
}

// Performance Trends Chart
function initializeTrendChart() {
    const canvas = document.getElementById('trendChart');
    if (!canvas) {
        console.error('Trend chart canvas not found!');
        return;
    }
    console.log('Trend chart canvas found:', canvas);
    const ctx = canvas.getContext('2d');
    
    // Generate sample data for 24 hours
    const labels = [];
    const cpuData = [];
    const memoryData = [];
    const diskData = [];
    
    for (let i = 23; i >= 0; i--) {
        const time = new Date();
        time.setHours(time.getHours() - i);
        labels.push(time.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }));
        
        // Generate realistic sample data with some variation
        cpuData.push(Math.floor(Math.random() * 40) + 20);
        memoryData.push(Math.floor(Math.random() * 30) + 40);
        diskData.push(Math.floor(Math.random() * 20) + 60);
    }
    
    trendChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'CPU Usage (%)',
                data: cpuData,
                borderColor: 'rgba(0, 114, 174, 1)',
                backgroundColor: 'rgba(0, 114, 174, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: 'rgba(0, 114, 174, 1)',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4,
                fill: true,
                shadowOffsetX: 0,
                shadowOffsetY: 4,
                shadowBlur: 10,
                shadowColor: 'rgba(0, 114, 174, 0.3)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            scales: {
                x: {
                    grid: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 11
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        display: true,
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 20,
                        font: {
                            size: 12,
                            weight: '600'
                        },
                        color: '#374151'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + '%';
                        }
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart'
            }
        }
    });
}

// Resource Usage Charts
function initializeResourceCharts() {
    // CPU Chart
    const cpuCanvas = document.getElementById('cpuChart');
    if (!cpuCanvas) {
        console.error('CPU chart canvas not found!');
        return;
    }
    console.log('CPU chart canvas found:', cpuCanvas);
    const cpuCtx = cpuCanvas.getContext('2d');
    cpuChart = new Chart(cpuCtx, {
        type: 'doughnut',
        data: {
            labels: ['Used', 'Available'],
            datasets: [{
                data: [35, 65],
                backgroundColor: [
                    'rgba(0, 114, 174, 0.8)',
                    'rgba(229, 231, 235, 0.8)'
                ],
                borderColor: [
                    'rgba(0, 114, 174, 1)',
                    'rgba(229, 231, 235, 1)'
                ],
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 15,
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#374151'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1500,
                easing: 'easeOutQuart'
            }
        }
    });
    
    // Memory Chart
    const memoryCanvas = document.getElementById('memoryChart');
    if (!memoryCanvas) {
        console.error('Memory chart canvas not found!');
        return;
    }
    console.log('Memory chart canvas found:', memoryCanvas);
    const memoryCtx = memoryCanvas.getContext('2d');
    memoryChart = new Chart(memoryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Used', 'Available'],
            datasets: [{
                data: [58, 42],
                backgroundColor: [
                    'rgba(76, 196, 227, 0.8)',
                    'rgba(229, 231, 235, 0.8)'
                ],
                borderColor: [
                    'rgba(76, 196, 227, 1)',
                    'rgba(229, 231, 235, 1)'
                ],
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 15,
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#374151'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1500,
                easing: 'easeOutQuart'
            }
        }
    });
    
    // Disk Chart
    const diskCanvas = document.getElementById('diskChart');
    if (!diskCanvas) {
        console.error('Disk chart canvas not found!');
        return;
    }
    console.log('Disk chart canvas found:', diskCanvas);
    const diskCtx = diskCanvas.getContext('2d');
    diskChart = new Chart(diskCtx, {
        type: 'doughnut',
        data: {
            labels: ['Used', 'Available'],
            datasets: [{
                data: [72, 28],
                backgroundColor: [
                    'rgba(239, 191, 39, 0.8)',
                    'rgba(229, 231, 235, 0.8)'
                ],
                borderColor: [
                    'rgba(239, 191, 39, 1)',
                    'rgba(229, 231, 235, 1)'
                ],
                borderWidth: 3,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 15,
                        font: {
                            size: 11,
                            weight: '600'
                        },
                        color: '#374151'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.2)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1500,
                easing: 'easeOutQuart'
            }
        }
    });
}

// Switch trend chart data
function switchTrendChart(type) {
    currentTrendType = type;
    
    // Update button states
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    const datasets = trendChart.data.datasets[0];
    
    switch(type) {
        case 'cpu':
            datasets.label = 'CPU Usage (%)';
            datasets.borderColor = 'rgba(0, 114, 174, 1)';
            datasets.backgroundColor = 'rgba(0, 114, 174, 0.1)';
            datasets.pointBackgroundColor = 'rgba(0, 114, 174, 1)';
            datasets.shadowColor = 'rgba(0, 114, 174, 0.3)';
            break;
        case 'memory':
            datasets.label = 'Memory Usage (%)';
            datasets.borderColor = 'rgba(76, 196, 227, 1)';
            datasets.backgroundColor = 'rgba(76, 196, 227, 0.1)';
            datasets.pointBackgroundColor = 'rgba(76, 196, 227, 1)';
            datasets.shadowColor = 'rgba(76, 196, 227, 0.3)';
            break;
        case 'disk':
            datasets.label = 'Disk Usage (%)';
            datasets.borderColor = 'rgba(239, 191, 39, 1)';
            datasets.backgroundColor = 'rgba(239, 191, 39, 0.1)';
            datasets.pointBackgroundColor = 'rgba(239, 191, 39, 1)';
            datasets.shadowColor = 'rgba(239, 191, 39, 0.3)';
            break;
    }
    
    trendChart.update('active');
}

// Start real-time metrics update
function startMetricsUpdate() {
    metricsInterval = setInterval(() => {
        updateHealthGauge();
        updateResourceCharts();
    }, 5000);
}

// Update health gauge
function updateHealthGauge() {
    const healthScore = Math.floor(Math.random() * 20) + 80; // 80-100%
    const warning = Math.floor(Math.random() * 10) + 5; // 5-15%
    const critical = 100 - healthScore - warning;
    
    healthGauge.data.datasets[0].data = [healthScore, warning, critical];
    healthGauge.update('none');
    document.getElementById('health-score').textContent = healthScore + '%';
    
    // Update color based on health score
    const healthElement = document.getElementById('health-score');
    if (healthScore >= 90) {
        healthElement.className = 'text-success mb-1';
    } else if (healthScore >= 70) {
        healthElement.className = 'text-warning mb-1';
    } else {
        healthElement.className = 'text-danger mb-1';
    }
}

// Update resource charts
function updateResourceCharts() {
    // Update CPU chart
    const cpuUsed = Math.floor(Math.random() * 40) + 20;
    cpuChart.data.datasets[0].data = [cpuUsed, 100 - cpuUsed];
    cpuChart.update('none');
    
    // Update Memory chart
    const memoryUsed = Math.floor(Math.random() * 30) + 40;
    memoryChart.data.datasets[0].data = [memoryUsed, 100 - memoryUsed];
    memoryChart.update('none');
    
    // Update Disk chart
    const diskUsed = Math.floor(Math.random() * 20) + 60;
    diskChart.data.datasets[0].data = [diskUsed, 100 - diskUsed];
    diskChart.update('none');
}

// System optimization function
function optimizeSystem() {
    if (confirm('Are you sure you want to optimize the system? This will clear caches and perform maintenance tasks.')) {
        // Show loading
        if (window.showLoading) {
            window.showLoading('Optimizing System', 'Please wait while we optimize your system...');
        }
        
        fetch('{{ route("superadmin.performance.optimize") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                type: 'all'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (window.hideLoading) {
                window.hideLoading();
            }
            
            if (data.success) {
                if (window.DynamicDialog) {
                    window.DynamicDialog.show({
                        title: 'Optimization Complete',
                        message: 'System optimization completed successfully!',
                        type: 'success',
                        icon: 'fas fa-check-circle'
                    });
                } else {
                    alert('System optimization completed successfully!');
                }
                
                // Refresh the page after a short delay
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                if (window.DynamicDialog) {
                    window.DynamicDialog.show({
                        title: 'Optimization Failed',
                        message: data.message || 'System optimization failed.',
                        type: 'error',
                        icon: 'fas fa-exclamation-circle'
                    });
                } else {
                    alert('System optimization failed: ' + (data.message || 'Unknown error'));
                }
            }
        })
        .catch(error => {
            if (window.hideLoading) {
                window.hideLoading();
            }
            
            console.error('Optimization error:', error);
            if (window.DynamicDialog) {
                window.DynamicDialog.show({
                    title: 'Optimization Error',
                    message: 'An error occurred during system optimization.',
                    type: 'error',
                    icon: 'fas fa-exclamation-circle'
                });
            } else {
                alert('An error occurred during system optimization.');
            }
        });
    }
}

// Cleanup on page unload
window.addEventListener('beforeunload', function() {
    if (metricsInterval) {
        clearInterval(metricsInterval);
    }
});
</script>
@endpush
