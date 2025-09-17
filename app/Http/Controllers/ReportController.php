<?php

namespace App\Http\Controllers;

use App\Models\AdminReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $reports = AdminReport::with('generatedBy')->latest()->paginate(10);
        return view('management.reports.index', compact('reports'));
    }

    public function generate(Request $request)
    {
        try {
            $request->validate([
                'report_type' => 'required|in:user_registrations,driver_performance,vehicle_analytics,route_performance,operator_metrics',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            \Log::info('Generating report', [
                'type' => $request->report_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'user_id' => Auth::id()
            ]);

            $reportData = $this->generateReportData($request->report_type, $request->start_date, $request->end_date);

            $report = AdminReport::create([
                'title' => ucwords(str_replace('_', ' ', $request->report_type)) . ' Report',
                'type' => $request->report_type,
                'generated_by' => Auth::id(),
                'data' => $reportData,
            ]);

            \Log::info('Report generated successfully', ['report_id' => $report->id]);

            return redirect()->route('management.reports.show', $report)->with('success', 'Report generated successfully.');
        } catch (\Exception $e) {
            \Log::error('Report generation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Failed to generate report: ' . $e->getMessage());
        }
    }

    public function show(AdminReport $report)
    {
        return view('management.reports.show', compact('report'));
    }

    public function download(AdminReport $report)
    {
        // Generate PDF with MAX POWER branding!
        $pdf = Pdf::loadView('pdf.report', compact('report'));
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'Arial'
        ]);
        
        $filename = Str::slug($report->title) . '_' . $report->created_at->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function destroy(AdminReport $report)
    {
        $report->delete();
        
        return redirect()->route('management.reports.index')
            ->with('success', 'Report deleted successfully.');
    }

    private function generateReportData($type, $startDate, $endDate)
    {
        // Set default date range if not provided
        if (!$startDate) {
            $startDate = now()->subDays(30)->startOfDay();
        } else {
            $startDate = Carbon::parse($startDate)->startOfDay();
        }
        
        if (!$endDate) {
            $endDate = now()->endOfDay();
        } else {
            $endDate = Carbon::parse($endDate)->endOfDay();
        }

        switch ($type) {
            case 'user_registrations':
                return $this->generateUserRegistrationsData($startDate, $endDate);
            case 'driver_performance':
                return $this->generateDriverPerformanceData($startDate, $endDate);
            case 'vehicle_analytics':
                return $this->generateVehicleAnalyticsData($startDate, $endDate);
            case 'route_performance':
                return $this->generateRoutePerformanceData($startDate, $endDate);
            case 'operator_metrics':
                return $this->generateOperatorMetricsData($startDate, $endDate);
            default:
                return [];
        }
    }

    private function generateUserRegistrationsData($startDate, $endDate)
    {
        $users = User::whereBetween('created_at', [$startDate, $endDate])
            ->with(['driverProfile:user_id,operator_id,is_online,rating', 'passengerProfile:user_id,rating'])
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id ?? null,
                    'name' => $user->name ?? 'Unknown',
                    'email' => $user->email ?? 'No email',
                    'phone' => $user->phone ?? 'No phone',
                    'user_type' => $user->user_type ?? 'unknown',
                    'status' => $user->status ?? 'unknown',
                    'created_at' => $user->created_at ? $user->created_at->toISOString() : null,
                    'profile_completed' => ($user->user_type ?? '') === 'driver' ? 
                        ($user->driverProfile ? 'Yes' : 'No') : 
                        ($user->passengerProfile ? 'Yes' : 'No'),
                    'last_login' => $user->last_login_at ? $user->last_login_at->toISOString() : null,
                ];
            });

        $usersArray = $users->toArray();
        
        return [
            'summary' => [
                'total_users' => count($usersArray),
                'drivers' => count(array_filter($usersArray, fn($user) => ($user['user_type'] ?? '') === 'driver')),
                'operators' => count(array_filter($usersArray, fn($user) => ($user['user_type'] ?? '') === 'operator')),
                'passengers' => count(array_filter($usersArray, fn($user) => ($user['user_type'] ?? '') === 'passenger')),
                'active_users' => count(array_filter($usersArray, fn($user) => ($user['status'] ?? '') === 'active')),
                'date_range' => [
                    'start' => $startDate->toISOString(),
                    'end' => $endDate->toISOString(),
                ]
            ],
            'data' => $usersArray
        ];
    }

    private function generateDriverPerformanceData($startDate, $endDate)
    {
        $drivers = User::where('user_type', 'driver')
            ->whereHas('driverProfile')
            ->with([
                'driverProfile',
                'vehicles',
                'rideHistory' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            ])
            ->get()
            ->map(function ($driver) {
                $totalRides = $driver->rideHistory->count();
                $completedRides = $driver->rideHistory->where('status', 'completed')->count();
                $cancelledRides = $driver->rideHistory->where('status', 'cancelled')->count();
                
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'rating' => $driver->driverProfile->rating ?? 0,
                    'total_rides' => $totalRides,
                    'completed_rides' => $completedRides,
                    'cancelled_rides' => $cancelledRides,
                    'completion_rate' => $totalRides > 0 ? round(($completedRides / $totalRides) * 100, 2) : 0,
                    'is_online' => $driver->driverProfile->is_online ?? false,
                    'vehicle_count' => $driver->vehicles->count(),
                    'status' => $driver->status,
                ];
            });

        $driversArray = $drivers->toArray();
        
        return [
            'summary' => [
                'total_drivers' => count($driversArray),
                'active_drivers' => count(array_filter($driversArray, fn($driver) => ($driver['status'] ?? '') === 'active')),
                'online_drivers' => count(array_filter($driversArray, fn($driver) => ($driver['is_online'] ?? false) === true)),
                'average_rating' => count($driversArray) > 0 ? round(array_sum(array_column($driversArray, 'rating')) / count($driversArray), 2) : 0,
                'total_rides' => array_sum(array_column($driversArray, 'total_rides')),
                'average_completion_rate' => count($driversArray) > 0 ? round(array_sum(array_column($driversArray, 'completion_rate')) / count($driversArray), 2) : 0,
                'date_range' => [
                    'start' => $startDate->toISOString(),
                    'end' => $endDate->toISOString(),
                ]
            ],
            'data' => $driversArray
        ];
    }


    private function generateVehicleAnalyticsData($startDate, $endDate)
    {
        $vehicles = \App\Models\DriverVehicle::with(['driver', 'operator'])
            ->get()
            ->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'plate_number' => $vehicle->plate_number,
                    'vehicle_type' => $vehicle->vehicle_type,
                    'model' => $vehicle->model,
                    'color' => $vehicle->color,
                    'capacity' => $vehicle->capacity,
                    'status' => $vehicle->status,
                    'driver_name' => $vehicle->driver->name ?? 'Unassigned',
                    'operator_name' => $vehicle->operator->name ?? 'Unknown',
                    'created_at' => $vehicle->created_at->toISOString(),
                ];
            });

        $vehiclesArray = $vehicles->toArray();
        
        return [
            'summary' => [
                'total_vehicles' => count($vehiclesArray),
                'active_vehicles' => count(array_filter($vehiclesArray, fn($vehicle) => ($vehicle['status'] ?? '') === 'active')),
                'maintenance_vehicles' => count(array_filter($vehiclesArray, fn($vehicle) => ($vehicle['status'] ?? '') === 'maintenance')),
                'inactive_vehicles' => count(array_filter($vehiclesArray, fn($vehicle) => ($vehicle['status'] ?? '') === 'inactive')),
                'by_type' => array_count_values(array_column($vehiclesArray, 'vehicle_type')),
                'date_range' => [
                    'start' => $startDate->toISOString(),
                    'end' => $endDate->toISOString(),
                ]
            ],
            'data' => $vehiclesArray
        ];
    }

    private function generateRoutePerformanceData($startDate, $endDate)
    {
        $routes = \App\Models\Route::with(['reservations' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])
            ->get()
            ->map(function ($route) {
                $totalReservations = $route->reservations->count();
                $completedReservations = $route->reservations->where('status', 'completed')->count();
                
                return [
                    'id' => $route->id,
                    'name' => $route->name,
                    'origin' => $route->origin,
                    'destination' => $route->destination,
                    'distance' => $route->distance,
                    'estimated_duration' => $route->estimated_duration,
                    'total_reservations' => $totalReservations,
                    'completed_reservations' => $completedReservations,
                    'completion_rate' => $totalReservations > 0 ? round(($completedReservations / $totalReservations) * 100, 2) : 0,
                    'status' => $route->status,
                ];
            });

        $routesArray = $routes->toArray();
        
        return [
            'summary' => [
                'total_routes' => count($routesArray),
                'active_routes' => count(array_filter($routesArray, fn($route) => ($route['status'] ?? '') === 'active')),
                'total_reservations' => array_sum(array_column($routesArray, 'total_reservations')),
                'average_completion_rate' => count($routesArray) > 0 ? round(array_sum(array_column($routesArray, 'completion_rate')) / count($routesArray), 2) : 0,
                'date_range' => [
                    'start' => $startDate->toISOString(),
                    'end' => $endDate->toISOString(),
                ]
            ],
            'data' => $routesArray
        ];
    }

    private function generateOperatorMetricsData($startDate, $endDate)
    {
        $operators = User::where('user_type', 'operator')
            ->with([
                'driverProfile',
                'vehicles',
                'reservations' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            ])
            ->get()
            ->map(function ($operator) {
                return [
                    'id' => $operator->id,
                    'name' => $operator->name,
                    'email' => $operator->email,
                    'status' => $operator->status,
                    'vehicle_count' => $operator->vehicles->count(),
                    'driver_count' => $operator->driverProfile->count(),
                    'total_reservations' => $operator->reservations->count(),
                    'completed_reservations' => $operator->reservations->where('status', 'completed')->count(),
                    'created_at' => $operator->created_at->toISOString(),
                ];
            });

        $operatorsArray = $operators->toArray();
        
        return [
            'summary' => [
                'total_operators' => count($operatorsArray),
                'active_operators' => count(array_filter($operatorsArray, fn($operator) => ($operator['status'] ?? '') === 'active')),
                'total_vehicles' => array_sum(array_column($operatorsArray, 'vehicle_count')),
                'total_drivers' => array_sum(array_column($operatorsArray, 'driver_count')),
                'total_reservations' => array_sum(array_column($operatorsArray, 'total_reservations')),
                'date_range' => [
                    'start' => $startDate->toISOString(),
                    'end' => $endDate->toISOString(),
                ]
            ],
            'data' => $operatorsArray
        ];
    }
}
