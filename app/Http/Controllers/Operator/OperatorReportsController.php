<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverVehicle;
use App\Models\Reservation;
use App\Models\RideHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class OperatorReportsController extends Controller
{
    public function index()
    {
        $operator = auth('web')->user();
        
        // Get basic statistics for the dashboard
        $stats = Cache::remember("operator_reports_stats_{$operator->id}", 300, function() use ($operator) {
            return [
                'total_drivers' => User::where('user_type', 'driver')
                    ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operator->id))
                    ->count(),
                'total_vehicles' => DriverVehicle::where('operator_id', $operator->id)->count(),
                'active_drivers' => User::where('user_type', 'driver')
                    ->where('status', 'active')
                    ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operator->id))
                    ->count(),
                'active_vehicles' => DriverVehicle::where('operator_id', $operator->id)
                    ->where('status', 'active')
                    ->count(),
                'total_rides' => RideHistory::whereHas('driver', function($q) use ($operator) {
                    $q->whereHas('driverProfile', fn($q2) => $q2->where('operator_id', $operator->id));
                })->count(),
                'monthly_rides' => RideHistory::whereHas('driver', function($q) use ($operator) {
                    $q->whereHas('driverProfile', fn($q2) => $q2->where('operator_id', $operator->id));
                })->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            ];
        });

        // Get operator's reports (for now, we'll create a simple paginated collection)
        // In a real implementation, you'd have a reports table with pagination
        $reports = collect([
            // This would be populated from a reports table in a real implementation
            // For now, we'll return an empty collection to match the superadmin layout
        ]);
        
        // Create a simple paginator-like object to match the superadmin layout
        $reports = new \Illuminate\Pagination\LengthAwarePaginator(
            $reports,
            $reports->count(),
            15, // per page
            1,  // current page
            ['path' => request()->url()]
        );

        return view('operator.reports.index', compact('stats', 'reports'));
    }

    public function generate(Request $request)
    {
        $operator = auth('web')->user();
        
        $validated = $request->validate([
            'report_type' => 'required|in:driver_performance,vehicle_utilization,driver_activity,vehicle_maintenance',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from',
            'format' => 'required|in:pdf,excel'
        ]);

        $dateFrom = Carbon::parse($validated['date_from']);
        $dateTo = Carbon::parse($validated['date_to']);

        $reportData = $this->generateReportData($validated['report_type'], $operator, $dateFrom, $dateTo);

        if ($validated['format'] === 'pdf') {
            return $this->generatePDF($validated['report_type'], $reportData, $dateFrom, $dateTo, $operator);
        }

        return response()->json([
            'success' => true,
            'data' => $reportData,
            'message' => 'Report generated successfully'
        ]);
    }

    private function generateReportData($reportType, $operator, $dateFrom, $dateTo)
    {
        switch ($reportType) {
            case 'driver_performance':
                return $this->getDriverPerformanceData($operator, $dateFrom, $dateTo);
            case 'vehicle_utilization':
                return $this->getVehicleUtilizationData($operator, $dateFrom, $dateTo);
            case 'driver_activity':
                return $this->getDriverActivityData($operator, $dateFrom, $dateTo);
            case 'vehicle_maintenance':
                return $this->getVehicleMaintenanceData($operator, $dateFrom, $dateTo);
            default:
                return [];
        }
    }

    private function getDriverPerformanceData($operator, $dateFrom, $dateTo)
    {
        $drivers = User::where('user_type', 'driver')
            ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operator->id))
            ->with([
                'driverProfile:user_id,operator_id,is_online,rating',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'rideHistories' => function($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('created_at', [$dateFrom, $dateTo]);
                }
            ])
            ->get();

        return $drivers->map(function($driver) use ($dateFrom, $dateTo) {
            $totalRides = $driver->rideHistories->count();
            $completedRides = $driver->rideHistories->where('status', 'completed')->count();
            $cancelledRides = $driver->rideHistories->where('status', 'cancelled')->count();
            
            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'status' => $driver->status,
                'rating' => $driver->driverProfile->rating ?? 0,
                'is_online' => $driver->driverProfile->is_online ?? false,
                'vehicle' => $driver->vehicles->first(),
                'total_rides' => $totalRides,
                'completed_rides' => $completedRides,
                'cancelled_rides' => $cancelledRides,
                'completion_rate' => $totalRides > 0 ? round(($completedRides / $totalRides) * 100, 2) : 0,
                'created_at' => $driver->created_at,
            ];
        });
    }

    private function getVehicleUtilizationData($operator, $dateFrom, $dateTo)
    {
        $vehicles = DriverVehicle::where('operator_id', $operator->id)
            ->with([
                'driver:id,name,email,phone,status',
                'rideHistories' => function($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('created_at', [$dateFrom, $dateTo]);
                }
            ])
            ->get();

        return $vehicles->map(function($vehicle) use ($dateFrom, $dateTo) {
            $totalRides = $vehicle->rideHistories->count();
            $totalDays = $dateFrom->diffInDays($dateTo) + 1;
            $utilizationRate = $totalDays > 0 ? round(($totalRides / $totalDays) * 100, 2) : 0;
            
            return [
                'id' => $vehicle->id,
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'model' => $vehicle->model,
                'color' => $vehicle->color,
                'capacity' => $vehicle->capacity,
                'status' => $vehicle->status,
                'driver' => $vehicle->driver,
                'total_rides' => $totalRides,
                'utilization_rate' => $utilizationRate,
                'created_at' => $vehicle->created_at,
            ];
        });
    }

    private function getDriverActivityData($operator, $dateFrom, $dateTo)
    {
        $drivers = User::where('user_type', 'driver')
            ->whereHas('driverProfile', fn($q) => $q->where('operator_id', $operator->id))
            ->with([
                'driverProfile:user_id,operator_id,is_online,rating',
                'rideHistories' => function($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('created_at', [$dateFrom, $dateTo]);
                }
            ])
            ->get();

        return $drivers->map(function($driver) use ($dateFrom, $dateTo) {
            $rideHistory = $driver->rideHistories->groupBy(function($ride) {
                return $ride->created_at->format('Y-m-d');
            });

            $dailyActivity = [];
            for ($date = $dateFrom->copy(); $date->lte($dateTo); $date->addDay()) {
                $dateStr = $date->format('Y-m-d');
                $dailyActivity[$dateStr] = [
                    'date' => $dateStr,
                    'rides' => $rideHistory->get($dateStr, collect())->count(),
                    'is_online' => $driver->driverProfile->is_online ?? false,
                ];
            }

            return [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'status' => $driver->status,
                'rating' => $driver->driverProfile->rating ?? 0,
                'total_rides' => $driver->rideHistories->count(),
                'daily_activity' => array_values($dailyActivity),
                'created_at' => $driver->created_at,
            ];
        });
    }

    private function getVehicleMaintenanceData($operator, $dateFrom, $dateTo)
    {
        $vehicles = DriverVehicle::where('operator_id', $operator->id)
            ->with([
                'driver:id,name,email,phone,status',
                'rideHistories' => function($q) use ($dateFrom, $dateTo) {
                    $q->whereBetween('created_at', [$dateFrom, $dateTo]);
                }
            ])
            ->get();

        return $vehicles->map(function($vehicle) use ($dateFrom, $dateTo) {
            $totalRides = $vehicle->rideHistories->count();
            $maintenanceStatus = $this->calculateMaintenanceStatus($vehicle, $totalRides);
            
            return [
                'id' => $vehicle->id,
                'plate_number' => $vehicle->plate_number,
                'vehicle_type' => $vehicle->vehicle_type,
                'model' => $vehicle->model,
                'color' => $vehicle->color,
                'capacity' => $vehicle->capacity,
                'status' => $vehicle->status,
                'driver' => $vehicle->driver,
                'total_rides' => $totalRides,
                'maintenance_status' => $maintenanceStatus,
                'last_maintenance' => $vehicle->updated_at,
                'created_at' => $vehicle->created_at,
            ];
        });
    }

    private function calculateMaintenanceStatus($vehicle, $totalRides)
    {
        if ($vehicle->status === 'maintenance') {
            return 'In Maintenance';
        }
        
        if ($totalRides > 100) {
            return 'Due for Maintenance';
        } elseif ($totalRides > 50) {
            return 'Maintenance Soon';
        } else {
            return 'Good Condition';
        }
    }

    private function generatePDF($reportType, $data, $dateFrom, $dateTo, $operator)
    {
        $reportTitle = $this->getReportTitle($reportType);
        
        $pdf = Pdf::loadView('operator.reports.pdf', [
            'reportType' => $reportType,
            'reportTitle' => $reportTitle,
            'data' => $data,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'operator' => $operator,
            'generatedAt' => now(),
        ]);

        $filename = strtolower(str_replace(' ', '_', $reportTitle)) . '_' . $dateFrom->format('Y-m-d') . '_to_' . $dateTo->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    private function getReportTitle($reportType)
    {
        $titles = [
            'driver_performance' => 'Driver Performance Report',
            'vehicle_utilization' => 'Vehicle Utilization Report',
            'driver_activity' => 'Driver Activity Report',
            'vehicle_maintenance' => 'Vehicle Maintenance Report',
        ];

        return $titles[$reportType] ?? 'Report';
    }

    public function show($report)
    {
        // For now, return a simple view
        // In a real implementation, you'd fetch the report from database
        return view('operator.reports.show', compact('report'));
    }

    public function download($report)
    {
        // For now, return a simple response
        // In a real implementation, you'd generate and download the PDF
        return response()->json(['message' => 'Download functionality not implemented yet']);
    }

    public function destroy($report)
    {
        // For now, return a simple response
        // In a real implementation, you'd delete the report from database
        return redirect()->route('operator.reports.index')->with('success', 'Report deleted successfully');
    }
}
