@extends('shared.layouts.sidebar')

@section('title', 'Database Performance')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Database Performance',
        'subtitle' => 'Monitor database performance and statistics',
        'actions' => [
            [
                'text' => 'Back to Performance',
                'icon' => 'fa-arrow-left',
                'href' => route('superadmin.performance.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Database Metrics -->
    <div class="row g-4">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-database text-primary me-2"></i>
                        <h5 class="mb-0">Database Information</h5>
                    </div>
                </x-slot>
                
                @if(isset($dbMetrics['error']))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ $dbMetrics['error'] }}
                    </div>
                @else
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Database Driver</h6>
                                <h5 class="mb-0">{{ $dbMetrics['driver'] ?? 'Unknown' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Host</h6>
                                <h5 class="mb-0">{{ $dbMetrics['host'] ?? 'Unknown' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Database Name</h6>
                                <h5 class="mb-0">{{ $dbMetrics['database'] ?? 'Unknown' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Total Size</h6>
                                <h5 class="mb-0">{{ $dbMetrics['total_size'] ?? 'Unknown' }}</h5>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Table Count</h6>
                                <h5 class="mb-0">{{ $dbMetrics['table_count'] ?? 'Unknown' }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Connection Status</h6>
                                <h5 class="mb-0 text-success">Connected</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded">
                                <h6 class="text-muted mb-1">Performance</h6>
                                <h5 class="mb-0 text-success">Good</h5>
                            </div>
                        </div>
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
</div>
@endsection
