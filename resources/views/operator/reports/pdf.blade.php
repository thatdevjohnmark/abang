<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $reportTitle }} - ABANG</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            background: #fff;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .report-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .report-subtitle {
            font-size: 14px;
            color: #666;
        }
        
        .report-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        
        .info-item {
            text-align: center;
        }
        
        .info-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 14px;
            font-weight: bold;
            color: #333;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th {
            background: #007bff;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
        }
        
        .table td {
            padding: 10px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        
        .table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-maintenance {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-good {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-due {
            background: #f8d7da;
            color: #721c24;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .summary-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .summary-title {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }
        
        .summary-item {
            text-align: center;
            padding: 10px;
            background: white;
            border-radius: 3px;
        }
        
        .summary-number {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        
        .summary-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">ABANG</div>
        <div class="report-title">{{ $reportTitle }}</div>
        <div class="report-subtitle">Generated for {{ $operator->name }}</div>
    </div>
    
    <!-- Report Information -->
    <div class="report-info">
        <div class="info-item">
            <div class="info-label">Report Period</div>
            <div class="info-value">{{ $dateFrom->format('M d, Y') }} - {{ $dateTo->format('M d, Y') }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Generated On</div>
            <div class="info-value">{{ $generatedAt->format('M d, Y H:i') }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Operator</div>
            <div class="info-value">{{ $operator->name }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Total Records</div>
            <div class="info-value">{{ count($data) }}</div>
        </div>
    </div>
    
    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-title">Report Summary</div>
        <div class="summary-grid">
            @if($reportType === 'driver_performance')
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('status', 'active')->count() }}</div>
                    <div class="summary-label">Active Drivers</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ number_format($data->avg('rating'), 1) }}</div>
                    <div class="summary-label">Avg Rating</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->sum('total_rides') }}</div>
                    <div class="summary-label">Total Rides</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ number_format($data->avg('completion_rate'), 1) }}%</div>
                    <div class="summary-label">Avg Completion</div>
                </div>
            @elseif($reportType === 'vehicle_utilization')
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('status', 'active')->count() }}</div>
                    <div class="summary-label">Active Vehicles</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ number_format($data->avg('utilization_rate'), 1) }}%</div>
                    <div class="summary-label">Avg Utilization</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->sum('total_rides') }}</div>
                    <div class="summary-label">Total Rides</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('driver', '!=', null)->count() }}</div>
                    <div class="summary-label">Assigned Vehicles</div>
                </div>
            @elseif($reportType === 'driver_activity')
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('status', 'active')->count() }}</div>
                    <div class="summary-label">Active Drivers</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->sum('total_rides') }}</div>
                    <div class="summary-label">Total Rides</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ number_format($data->avg('rating'), 1) }}</div>
                    <div class="summary-label">Avg Rating</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('status', 'active')->count() }}</div>
                    <div class="summary-label">Online Drivers</div>
                </div>
            @elseif($reportType === 'vehicle_maintenance')
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('maintenance_status', 'Good Condition')->count() }}</div>
                    <div class="summary-label">Good Condition</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('maintenance_status', 'Due for Maintenance')->count() }}</div>
                    <div class="summary-label">Due for Maintenance</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->where('status', 'maintenance')->count() }}</div>
                    <div class="summary-label">In Maintenance</div>
                </div>
                <div class="summary-item">
                    <div class="summary-number">{{ $data->sum('total_rides') }}</div>
                    <div class="summary-label">Total Rides</div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Data Table -->
    @if($reportType === 'driver_performance')
        <table class="table">
            <thead>
                <tr>
                    <th>Driver Name</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Vehicle</th>
                    <th>Total Rides</th>
                    <th>Completed</th>
                    <th>Completion Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $driver)
                <tr>
                    <td>{{ $driver['name'] }}</td>
                    <td>{{ $driver['phone'] }}</td>
                    <td>
                        <span class="status-badge {{ $driver['status'] === 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ $driver['status'] }}
                        </span>
                    </td>
                    <td>{{ number_format($driver['rating'], 1) }}</td>
                    <td>{{ $driver['vehicle'] ? $driver['vehicle']['plate_number'] : 'N/A' }}</td>
                    <td>{{ $driver['total_rides'] }}</td>
                    <td>{{ $driver['completed_rides'] }}</td>
                    <td>{{ $driver['completion_rate'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'vehicle_utilization')
        <table class="table">
            <thead>
                <tr>
                    <th>Plate Number</th>
                    <th>Vehicle Type</th>
                    <th>Model</th>
                    <th>Status</th>
                    <th>Driver</th>
                    <th>Total Rides</th>
                    <th>Utilization Rate</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $vehicle)
                <tr>
                    <td>{{ $vehicle['plate_number'] }}</td>
                    <td>{{ $vehicle['vehicle_type'] }}</td>
                    <td>{{ $vehicle['model'] ?? 'N/A' }}</td>
                    <td>
                        <span class="status-badge {{ $vehicle['status'] === 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ $vehicle['status'] }}
                        </span>
                    </td>
                    <td>{{ $vehicle['driver'] ? $vehicle['driver']['name'] : 'Unassigned' }}</td>
                    <td>{{ $vehicle['total_rides'] }}</td>
                    <td>{{ $vehicle['utilization_rate'] }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'driver_activity')
        <table class="table">
            <thead>
                <tr>
                    <th>Driver Name</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Total Rides</th>
                    <th>Activity Period</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $driver)
                <tr>
                    <td>{{ $driver['name'] }}</td>
                    <td>{{ $driver['phone'] }}</td>
                    <td>
                        <span class="status-badge {{ $driver['status'] === 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ $driver['status'] }}
                        </span>
                    </td>
                    <td>{{ number_format($driver['rating'], 1) }}</td>
                    <td>{{ $driver['total_rides'] }}</td>
                    <td>{{ $dateFrom->format('M d') }} - {{ $dateTo->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @elseif($reportType === 'vehicle_maintenance')
        <table class="table">
            <thead>
                <tr>
                    <th>Plate Number</th>
                    <th>Vehicle Type</th>
                    <th>Model</th>
                    <th>Status</th>
                    <th>Driver</th>
                    <th>Total Rides</th>
                    <th>Maintenance Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $vehicle)
                <tr>
                    <td>{{ $vehicle['plate_number'] }}</td>
                    <td>{{ $vehicle['vehicle_type'] }}</td>
                    <td>{{ $vehicle['model'] ?? 'N/A' }}</td>
                    <td>
                        <span class="status-badge {{ $vehicle['status'] === 'active' ? 'status-active' : 'status-inactive' }}">
                            {{ $vehicle['status'] }}
                        </span>
                    </td>
                    <td>{{ $vehicle['driver'] ? $vehicle['driver']['name'] : 'Unassigned' }}</td>
                    <td>{{ $vehicle['total_rides'] }}</td>
                    <td>
                        <span class="status-badge 
                            @if($vehicle['maintenance_status'] === 'Good Condition') status-good
                            @elseif($vehicle['maintenance_status'] === 'Due for Maintenance') status-due
                            @elseif($vehicle['maintenance_status'] === 'In Maintenance') status-maintenance
                            @else status-good
                            @endif">
                            {{ $vehicle['maintenance_status'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    
    <!-- Footer -->
    <div class="footer">
        <p>This report was generated by the ABANG Operator Dashboard on {{ $generatedAt->format('F d, Y \a\t H:i') }}</p>
        <p>For questions or support, please contact the ABANG support team.</p>
    </div>
</body>
</html>
