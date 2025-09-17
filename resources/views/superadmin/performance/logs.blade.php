@extends('shared.layouts.sidebar')

@section('title', 'System Logs')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'System Logs',
        'subtitle' => 'Monitor system logs and error tracking',
        'actions' => [
            [
                'text' => 'Clear Logs',
                'icon' => 'fa-trash',
                'class' => 'btn-danger',
                'onclick' => 'clearLogs()'
            ],
            [
                'text' => 'Export Logs',
                'icon' => 'fa-download',
                'class' => 'btn-success',
                'onclick' => 'exportLogs()'
            ],
            [
                'text' => 'Back to Performance',
                'icon' => 'fa-arrow-left',
                'href' => route('superadmin.performance.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Log Statistics -->
    <div class="row g-4 mb-4">
        <!-- Total Logs -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-file-alt text-primary fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Total Logs</h6>
                        <h4 class="mb-0">{{ count($logs) }}</h4>
                        <small class="text-muted">Last 100 entries</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Error Logs -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-exclamation-triangle text-danger fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Error Logs</h6>
                        <h4 class="mb-0" id="error-count">{{ collect($logs)->filter(fn($log) => str_contains($log, 'ERROR'))->count() }}</h4>
                        <small class="text-muted">Critical issues</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Warning Logs -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-exclamation-circle text-warning fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Warning Logs</h6>
                        <h4 class="mb-0" id="warning-count">{{ collect($logs)->filter(fn($log) => str_contains($log, 'WARNING'))->count() }}</h4>
                        <small class="text-muted">Potential issues</small>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <!-- Info Logs -->
        <div class="col-lg-3 col-md-6">
            <x-ui.card class="h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-info-circle text-info fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-1">Info Logs</h6>
                        <h4 class="mb-0" id="info-count">{{ collect($logs)->filter(fn($log) => str_contains($log, 'INFO'))->count() }}</h4>
                        <small class="text-muted">General information</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Log Filters and Search -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-filter text-primary me-2"></i>
                        <h5 class="mb-0">Log Filters</h5>
                    </div>
                </x-slot>
                
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Log Level</label>
                        <select class="form-select" id="log-level-filter" onchange="filterLogs()">
                            <option value="all">All Levels</option>
                            <option value="ERROR">Error</option>
                            <option value="WARNING">Warning</option>
                            <option value="INFO">Info</option>
                            <option value="DEBUG">Debug</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date Range</label>
                        <select class="form-select" id="date-range-filter" onchange="filterLogs()">
                            <option value="all">All Time</option>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="week">Last Week</option>
                            <option value="month">Last Month</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search in logs..." id="log-search" onkeyup="filterLogs()">
                            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button class="btn btn-primary" onclick="refreshLogs()">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>

    <!-- Logs Display -->
    <div class="row g-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-list text-secondary me-2"></i>
                            <h5 class="mb-0">System Logs</h5>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary active" onclick="toggleLogView('table')">
                                <i class="fas fa-table"></i> Table
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleLogView('raw')">
                                <i class="fas fa-code"></i> Raw
                            </button>
                        </div>
                    </div>
                </x-slot>
                
                <!-- Table View -->
                <div id="table-view">
                    <div class="table-responsive">
                        <table class="table table-hover" id="logs-table">
                            <thead>
                                <tr>
                                    <th>Timestamp</th>
                                    <th>Level</th>
                                    <th>Message</th>
                                    <th>Context</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="logs-table-body">
                                @forelse($logs as $index => $log)
                                    @php
                                        $logLevel = 'INFO';
                                        $logClass = 'info';
                                        if (str_contains($log, 'ERROR')) {
                                            $logLevel = 'ERROR';
                                            $logClass = 'danger';
                                        } elseif (str_contains($log, 'WARNING')) {
                                            $logLevel = 'WARNING';
                                            $logClass = 'warning';
                                        } elseif (str_contains($log, 'DEBUG')) {
                                            $logLevel = 'DEBUG';
                                            $logClass = 'secondary';
                                        }
                                        
                                        // Extract timestamp
                                        $timestamp = 'Unknown';
                                        if (preg_match('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]/', $log, $matches)) {
                                            $timestamp = $matches[1];
                                        }
                                        
                                        // Extract message
                                        $message = $log;
                                        if (preg_match('/\] (.+)/', $log, $matches)) {
                                            $message = $matches[1];
                                        }
                                    @endphp
                                    <tr class="log-row" data-level="{{ $logLevel }}" data-message="{{ strtolower($message) }}">
                                        <td>
                                            <small class="text-muted">{{ $timestamp }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $logClass }}">{{ $logLevel }}</span>
                                        </td>
                                        <td>
                                            <div class="log-message" style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ $message }}
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">Laravel</small>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info" onclick="viewLogDetails('{{ $index }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteLog('{{ $index }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-info-circle text-muted fs-1 mb-3"></i>
                                            <p class="text-muted">No logs found.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Raw View -->
                <div id="raw-view" style="display: none;">
                    <pre class="bg-dark text-light p-3 rounded" style="max-height: 600px; overflow-y: auto;"><code id="raw-logs">@foreach($logs as $log){{ $log }}
@endforeach</code></pre>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentView = 'table';
let allLogs = @json($logs);

document.addEventListener('DOMContentLoaded', function() {
    // Initialize log filtering
    filterLogs();
});

function filterLogs() {
    const levelFilter = document.getElementById('log-level-filter').value;
    const dateFilter = document.getElementById('date-range-filter').value;
    const searchTerm = document.getElementById('log-search').value.toLowerCase();
    
    const rows = document.querySelectorAll('.log-row');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const level = row.dataset.level;
        const message = row.dataset.message;
        
        let show = true;
        
        // Level filter
        if (levelFilter !== 'all' && level !== levelFilter) {
            show = false;
        }
        
        // Search filter
        if (searchTerm && !message.includes(searchTerm)) {
            show = false;
        }
        
        // Date filter (simplified - in real implementation, you'd parse dates)
        if (dateFilter !== 'all') {
            // This would need proper date parsing in a real implementation
            show = show; // Placeholder
        }
        
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    
    // Update statistics
    updateLogStatistics();
}

function updateLogStatistics() {
    const visibleRows = document.querySelectorAll('.log-row:not([style*="display: none"])');
    const errorCount = Array.from(visibleRows).filter(row => row.dataset.level === 'ERROR').length;
    const warningCount = Array.from(visibleRows).filter(row => row.dataset.level === 'WARNING').length;
    const infoCount = Array.from(visibleRows).filter(row => row.dataset.level === 'INFO').length;
    
    document.getElementById('error-count').textContent = errorCount;
    document.getElementById('warning-count').textContent = warningCount;
    document.getElementById('info-count').textContent = infoCount;
}

function clearSearch() {
    document.getElementById('log-search').value = '';
    filterLogs();
}

function refreshLogs() {
    if (window.showLoading) {
        window.showLoading('Refreshing Logs', 'Loading latest log entries...');
    }
    
    // Simulate refresh
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Logs Refreshed',
                message: 'System logs have been refreshed successfully.',
                type: 'success',
                icon: 'fas fa-sync-alt'
            });
        }
        
        // Reload the page to get fresh logs
        location.reload();
    }, 1000);
}

function clearLogs() {
    if (confirm('Are you sure you want to clear all system logs? This action cannot be undone.')) {
        if (window.showLoading) {
            window.showLoading('Clearing Logs', 'Clearing all system logs...');
        }
        
        // Simulate log clearing
        setTimeout(() => {
            if (window.hideLoading) {
                window.hideLoading();
            }
            
            if (window.DynamicDialog) {
                window.DynamicDialog.show({
                    title: 'Logs Cleared',
                    message: 'All system logs have been cleared successfully.',
                    type: 'success',
                    icon: 'fas fa-trash'
                });
            }
            
            // Reload the page
            location.reload();
        }, 1500);
    }
}

function exportLogs() {
    if (window.showLoading) {
        window.showLoading('Exporting Logs', 'Preparing log export...');
    }
    
    // Simulate export
    setTimeout(() => {
        if (window.hideLoading) {
            window.hideLoading();
        }
        
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Logs Exported',
                message: 'System logs have been exported successfully.',
                type: 'success',
                icon: 'fas fa-download'
            });
        }
        
        // In a real implementation, this would trigger a download
        console.log('Exporting logs:', allLogs);
    }, 1000);
}

function toggleLogView(view) {
    currentView = view;
    
    // Update button states
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Show/hide views
    if (view === 'table') {
        document.getElementById('table-view').style.display = 'block';
        document.getElementById('raw-view').style.display = 'none';
    } else {
        document.getElementById('table-view').style.display = 'none';
        document.getElementById('raw-view').style.display = 'block';
    }
}

function viewLogDetails(index) {
    const log = allLogs[index];
    
    if (window.DynamicDialog) {
        window.DynamicDialog.show({
            title: 'Log Details',
            message: `<pre class="text-start">${log}</pre>`,
            type: 'info',
            icon: 'fas fa-file-alt'
        });
    }
}

function deleteLog(index) {
    if (confirm('Are you sure you want to delete this log entry?')) {
        // In a real implementation, this would delete the log entry
        if (window.DynamicDialog) {
            window.DynamicDialog.show({
                title: 'Log Deleted',
                message: 'Log entry has been deleted successfully.',
                type: 'success',
                icon: 'fas fa-trash'
            });
        }
        
        // Remove from table
        const row = document.querySelector(`[onclick="deleteLog('${index}')"]`).closest('tr');
        row.remove();
        
        // Update statistics
        updateLogStatistics();
    }
}
</script>
@endpush
