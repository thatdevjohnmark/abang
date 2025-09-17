@extends('shared.layouts.sidebar')

@section('title', 'Reports & Analytics')

@section('content')
<div class="container-fluid">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Reports & Analytics',
        'subtitle' => 'Generate and view system reports',
        'actions' => [
            [
                'text' => 'Test Generate',
                'icon' => 'fa-test',
                'href' => '#',
                'class' => 'btn-warning',
                'onclick' => 'testGenerateReport()'
            ],
            [
                'text' => 'Generate New Report',
                'icon' => 'fa-plus',
                'href' => '#',
                'class' => 'btn-primary',
                'data' => [
                    'bs-toggle' => 'modal',
                    'bs-target' => '#generateReportModal'
                ]
            ]
        ]
    ])

    <!-- Report Generation Modal -->
    <div class="modal fade" id="generateReportModal" tabindex="-1" aria-labelledby="generateReportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="generateReportModalLabel">
                        <i class="fas fa-chart-bar me-2"></i>Generate New Report
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('management.reports.generate') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="report_type" class="form-label">Report Type</label>
                                <select class="form-select" id="report_type" name="report_type" required>
                                    <option value="">Select Report Type</option>
                                    <option value="user_registrations">User Registrations</option>
                                    <option value="driver_performance">Driver Performance</option>
                                    <option value="vehicle_analytics">Vehicle Analytics</option>
                                    <option value="route_performance">Route Performance</option>
                                    <option value="operator_metrics">Operator Metrics</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="generateReportBtn" onclick="submitReportForm()">
                            <i class="fas fa-chart-bar me-2"></i>Generate Report
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-file-alt fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Reports</h6>
                        <h3 class="card-title mb-0 fw-bold text-primary">{{ $reports->total() ?? 0 }}</h3>
                        <small class="text-muted">Generated</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-calendar-day fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Today's Reports</h6>
                        <h3 class="card-title mb-0 fw-bold text-success">{{ $reports->where('created_at', '>=', today())->count() ?? 0 }}</h3>
                        <small class="text-muted">Generated today</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
        <div class="col-md-3">
            <x-ui.card>
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                        <i class="fas fa-chart-line fs-4"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Performance Reports</h6>
                        <h3 class="card-title mb-0 fw-bold text-warning">{{ $reports->where('type', 'driver_performance')->count() ?? 0 }}</h3>
                        <small class="text-muted">Performance data</small>
                    </div>
                </div>
            </x-ui.card>
        </div>
        
    </div>

    <!-- Reports List -->
    <div class="row">
        <div class="col-12">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Recent Reports</h5>
                        <span class="badge bg-primary">{{ $reports->total() ?? 0 }} Total</span>
                    </div>
                </x-slot>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Report</th>
                                <th>Type</th>
                                <th>Generated By</th>
                                <th>Generated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports ?? [] as $report)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <i class="fas fa-file-alt text-primary fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $report->title ?? 'Untitled Report' }}</div>
                                                <small class="text-muted">ID: {{ $report->id ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $report->type ?? 'unknown')) }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-2">
                                                @if($report->generatedBy && $report->generatedBy->profile_image)
                                                    <img src="{{ asset('storage/' . $report->generatedBy->profile_image) }}" 
                                                         alt="Avatar" class="rounded-circle" style="width: 30px; height: 30px;">
                                                @else
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 30px; height: 30px; font-size: 12px;">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-semibold small">{{ $report->generatedBy->name ?? 'System' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-muted small">
                                            {{ $report->created_at ? $report->created_at->format('M d, Y') : 'N/A' }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $report->created_at ? $report->created_at->format('H:i') : 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('management.reports.show', $report) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View Report">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('management.reports.download', $report) }}" 
                                               class="btn btn-sm btn-outline-success" title="Download PDF">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    title="Delete Report"
                                                    onclick="deleteReport({{ $report->id }}, '{{ $report->title }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <x-data.empty-state 
                                            icon="fa-chart-bar"
                                            title="No Reports Found"
                                            message="No reports have been generated yet."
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
    @if(isset($reports) && $reports->hasPages())
        <div class="row mt-4">
            <div class="col-12">
                <x-data.pagination :paginator="$reports" />
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Reports Management with reusable components loaded!');
    
    // Test button click
    const generateBtn = document.getElementById('generateReportBtn');
    if (generateBtn) {
        generateBtn.addEventListener('click', function(e) {
            console.log('Generate button clicked!');
            // Don't prevent default - let the form submit naturally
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
    const statCards = document.querySelectorAll('.card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
        card.style.animation = 'slideInUp 0.6s ease-out forwards';
    });
    
    // Form validation for report generation
    const reportForm = document.querySelector('#generateReportModal form');
    console.log('Report form found:', reportForm);
    
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            console.log('Form submit event triggered!');
            
            const reportType = document.getElementById('report_type').value;
            const startDate = document.getElementById('start_date').value;
            const endDate = document.getElementById('end_date').value;
            
            console.log('Form data:', { reportType, startDate, endDate });
            
            // Basic validation
            if (!reportType) {
                e.preventDefault();
                alert('Please select a report type.');
                return false;
            }
            
            if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
                e.preventDefault();
                alert('Start date cannot be after end date.');
                return false;
            }
            
            console.log('Validation passed, submitting form...');
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
                submitBtn.disabled = true;
                
                // Re-enable button after 10 seconds as fallback
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 10000);
            }
            
            // Close modal after a short delay to allow form submission
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('generateReportModal'));
                if (modal) {
                    modal.hide();
                }
            }, 100);
            
            console.log('Form submission allowed');
            // Don't prevent default - let the form submit
            return true;
        });
    } else {
        console.error('Report form not found!');
    }
});

// Submit report form function
function submitReportForm() {
    console.log('Submit report form called!');
    
    const reportType = document.getElementById('report_type').value;
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    console.log('Form data:', { reportType, startDate, endDate });
    
    // Validation
    if (!reportType) {
        alert('Please select a report type.');
        return;
    }
    
    if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
        alert('Start date cannot be after end date.');
        return;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('generateReportBtn');
    if (submitBtn) {
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
        submitBtn.disabled = true;
        
        // Re-enable button after 10 seconds as fallback
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    }
    
    // Create and submit form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("management.reports.generate") }}';
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    // Add form data
    const reportTypeInput = document.createElement('input');
    reportTypeInput.type = 'hidden';
    reportTypeInput.name = 'report_type';
    reportTypeInput.value = reportType;
    form.appendChild(reportTypeInput);
    
    if (startDate) {
        const startDateInput = document.createElement('input');
        startDateInput.type = 'hidden';
        startDateInput.name = 'start_date';
        startDateInput.value = startDate;
        form.appendChild(startDateInput);
    }
    
    if (endDate) {
        const endDateInput = document.createElement('input');
        endDateInput.type = 'hidden';
        endDateInput.name = 'end_date';
        endDateInput.value = endDate;
        form.appendChild(endDateInput);
    }
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('generateReportModal'));
    if (modal) {
        modal.hide();
    }
    
    // Submit the form
    document.body.appendChild(form);
    console.log('Submitting form...');
    form.submit();
    document.body.removeChild(form);
}

// Test generate report function
function testGenerateReport() {
    console.log('Test generate report clicked!');
    
    // Create a simple form to test
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("management.reports.generate") }}';
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    // Add report type
    const reportType = document.createElement('input');
    reportType.type = 'hidden';
    reportType.name = 'report_type';
    reportType.value = 'user_registrations';
    form.appendChild(reportType);
    
    // Submit the form
    document.body.appendChild(form);
    console.log('Submitting test form...');
    form.submit();
    document.body.removeChild(form);
}

// Delete report function
function deleteReport(reportId, reportTitle) {
    if (confirm(`Are you sure you want to delete the report "${reportTitle}"? This action cannot be undone.`)) {
        // Create a form to submit the DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/management/reports/${reportId}`;
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add method override for DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        // Submit the form
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }
}
</script>
@endpush