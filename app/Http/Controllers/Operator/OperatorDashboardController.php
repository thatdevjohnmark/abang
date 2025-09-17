<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\DriverVehicle;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OperatorDashboardController extends Controller
{
    /**
     * Show the operator dashboard with comprehensive metrics
     */
    public function index(Request $request)
    {
        $operator = auth('web')->user();
        
        // Get comprehensive dashboard statistics with caching
        $cacheKey = "operator_dashboard_comprehensive_{$operator->id}";
        
        $stats = Cache::remember($cacheKey, 300, function() use ($operator) {
            return $this->getDashboardStats($operator);
        });

        // Get drivers with pagination and search
        $drivers = $this->getDriversData($operator, $request);
        
        // Get drivers for map (only those with locations)
        $mapDrivers = $this->getMapDriversData($operator);
        
        // Get vehicles data
        $allVehicles = $this->getVehiclesData($operator);
        
        // Get recent activity
        $recentActivity = $this->getRecentActivity($operator);

        return view('dashboard.operator', compact(
            'drivers', 
            'mapDrivers',
            'stats',
            'allVehicles',
            'operator',
            'recentActivity'
        ));
    }

    /**
     * Get comprehensive dashboard statistics
     */
    private function getDashboardStats($operator)
    {
        return DB::table('users')
            ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
            ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
            ->leftJoin('reservations', 'users.id', '=', 'reservations.driver_id')
            ->where('users.user_type', 'driver')
            ->where('driver_profiles.operator_id', $operator->id)
            ->selectRaw('
                COUNT(DISTINCT users.id) as total_drivers,
                COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as active_drivers,
                COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as inactive_drivers,
                COALESCE(SUM(CASE WHEN user_locations.id IS NOT NULL THEN 1 ELSE 0 END), 0) as online_drivers,
                COALESCE(SUM(CASE WHEN reservations.status = ? AND DATE(reservations.created_at) = CURRENT_DATE THEN 1 ELSE 0 END), 0) as today_rides,
                COALESCE(AVG(driver_profiles.rating), 0) as avg_rating,
                COALESCE(SUM(CASE WHEN reservations.status = ? AND reservations.created_at >= CURRENT_DATE - INTERVAL \'7 days\' THEN 1 ELSE 0 END), 0) as weekly_rides,
                COALESCE(SUM(CASE WHEN reservations.status = ? AND reservations.created_at >= CURRENT_DATE - INTERVAL \'30 days\' THEN 1 ELSE 0 END), 0) as monthly_rides
            ', ['active', 'inactive', 'completed', 'completed', 'completed'])
            ->first();
    }

    /**
     * Get drivers data with search and pagination
     */
    private function getDriversData($operator, $request)
    {
        $query = User::where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating'
            ]);

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Add status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        return $query->orderBy('updated_at', 'desc')
                     ->orderBy('created_at', 'desc')
                     ->paginate(10);
    }

    /**
     * Get drivers data for map display
     */
    private function getMapDriversData($operator)
    {
        return User::where('user_type', 'driver')
            ->whereHas('driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->whereHas('location')
            ->with([
                'location:id,user_id,latitude,longitude,speed,updated_at',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity',
                'driverProfile:user_id,operator_id,is_online,rating'
            ])
            ->get(['id', 'name', 'email', 'phone', 'status']);
    }

    /**
     * Get vehicles data
     */
    private function getVehiclesData($operator)
    {
        return Cache::remember("operator_vehicles_{$operator->id}", 600, function() use ($operator) {
            return DriverVehicle::where('operator_id', $operator->id)
                ->select(['id', 'plate_number', 'vehicle_type', 'capacity', 'driver_id', 'status'])
                ->orderBy('updated_at', 'desc')
                ->get();
        });
    }

    /**
     * Get recent activity data
     */
    private function getRecentActivity($operator)
    {
        return Cache::remember("operator_activity_{$operator->id}", 300, function() use ($operator) {
            // Get recent reservations
            $recentReservations = Reservation::whereHas('driver.driverProfile', function($q) use ($operator) {
                $q->where('operator_id', $operator->id);
            })
            ->with(['driver:id,name', 'passenger:id,name'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

            // Get recent driver status changes (this would need to be implemented with activity logs)
            $activities = collect();
            
            foreach ($recentReservations as $reservation) {
                $activities->push([
                    'type' => 'reservation',
                    'message' => "Trip {$reservation->status}: " . ($reservation->passenger->name ?? 'Unknown') . " to " . ($reservation->dropoff_location ?? 'Destination'),
                    'time' => $reservation->created_at,
                    'icon' => 'route',
                    'color' => 'info'
                ]);
            }

            return $activities->sortByDesc('time')->take(4);
        });
    }

    /**
     * Get dashboard data via AJAX for real-time updates
     */
    public function getDashboardData(Request $request)
    {
        $operator = auth('web')->user();
        
        // Clear cache to get fresh data
        Cache::forget("operator_dashboard_comprehensive_{$operator->id}");
        
        $stats = $this->getDashboardStats($operator);
        $mapDrivers = $this->getMapDriversData($operator);
        
        return response()->json([
            'stats' => $stats,
            'mapDrivers' => $mapDrivers,
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Get operator performance metrics
     */
    public function getPerformanceMetrics(Request $request)
    {
        $operator = auth('web')->user();
        $period = $request->get('period', 'week'); // week, month, year
        
        $cacheKey = "operator_performance_{$operator->id}_{$period}";
        
        $metrics = Cache::remember($cacheKey, 600, function() use ($operator, $period) {
            $dateCondition = $this->getDateCondition($period);
            
            return DB::table('reservations')
                ->join('users', 'reservations.driver_id', '=', 'users.id')
                ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
                ->where('driver_profiles.operator_id', $operator->id)
                ->whereRaw($dateCondition)
                ->selectRaw('
                    COUNT(*) as total_trips,
                    COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as completed_trips,
                    COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as cancelled_trips,
                    COALESCE(AVG(CASE WHEN status = ? THEN fare ELSE NULL END), 0) as avg_fare,
                    COALESCE(AVG(driver_profiles.rating), 0) as avg_rating
                ', ['completed', 'cancelled', 'completed'])
                ->first();
        });
        
        return response()->json($metrics);
    }

    /**
     * Get date condition based on period
     */
    private function getDateCondition($period)
    {
        switch ($period) {
            case 'week':
                return 'reservations.created_at >= CURRENT_DATE - INTERVAL \'7 days\'';
            case 'month':
                return 'reservations.created_at >= CURRENT_DATE - INTERVAL \'30 days\'';
            case 'year':
                return 'reservations.created_at >= CURRENT_DATE - INTERVAL \'365 days\'';
            default:
                return 'reservations.created_at >= CURRENT_DATE - INTERVAL \'7 days\'';
        }
    }
}
