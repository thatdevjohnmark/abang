<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserLocation;
use App\Models\DriverVehicle;
use App\Models\AdminLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Traits\AuditLogging;
use App\Services\QueryOptimizationService;

/**
 * Optimized Users Controller with best practices
 * - Eager loading to prevent N+1 queries
 * - Selective column loading
 * - Strategic caching
 * - Query optimization
 */
class OptimizedUsersController extends Controller
{
    use AuditLogging;

    protected QueryOptimizationService $queryOptimizer;

    public function __construct(QueryOptimizationService $queryOptimizer)
    {
        $this->queryOptimizer = $queryOptimizer;
    }

    /**
     * Get drivers with optimized queries using Laravel best practices
     */
    public function getDrivers(Request $request)
    {
        // Create specific cache key based on request parameters
        $cacheKey = 'drivers_' . md5(serialize($request->only(['search', 'status', 'page', 'per_page'])));
        
        $drivers = Cache::remember($cacheKey, 300, function() use ($request) {
            // Use Query Builder for better performance on large datasets
            $query = DB::table('users')
                ->select([
                    'users.id', 'users.name', 'users.email', 'users.phone', 
                    'users.status', 'users.created_at', 'users.updated_at'
                ])
                ->where('users.user_type', 'driver');

            // Apply search filter with optimized LIKE queries
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('users.name', 'LIKE', "%{$search}%")
                      ->orWhere('users.email', 'LIKE', "%{$search}%")
                      ->orWhere('users.phone', 'LIKE', "%{$search}%");
                });
            }

            // Apply status filter
            if ($request->filled('status')) {
                $query->where('users.status', $request->get('status'));
            }

            // Use efficient ordering with indexes
            return $query->orderBy('users.updated_at', 'desc')
                        ->orderBy('users.id', 'desc') // Secondary sort for consistency
                        ->paginate($request->get('per_page', 10));
        });

        // Load relationships only for current page items to avoid N+1
        $drivers->getCollection()->transform(function ($driver) {
            $userModel = User::find($driver->id);
            if ($userModel) {
                $userModel->load([
                    'location:id,user_id,latitude,longitude,updated_at',
                    'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity,status',
                    'driverProfile:user_id,operator_id,is_online,rating',
                    'driverProfile.operator:id,name,email'
                ]);
                return $userModel;
            }
            return $driver;
        });
        
        return view('management.users.drivers.index', compact('drivers'));
    }

    /**
     * Create driver form with optimized data loading
     */
    public function createDriver(Request $request)
    {
        // Cache operators list since it doesn't change frequently
        $operators = Cache::remember('active_operators', 600, function() {
            return User::where('user_type', 'operator')
                ->where('status', 'active')
                ->select(['id', 'name', 'email'])
                ->orderBy('name')
                ->get();
        });
        
        // Get unassigned vehicles with optimized query
        $unassignedVehicles = DriverVehicle::whereNull('driver_id')
            ->select(['id', 'operator_id', 'plate_number', 'vehicle_type', 'model', 'capacity'])
            ->with('operator:id,name')
            ->orderBy('plate_number')
            ->get();
        
        return view('management.users.drivers.create', compact('operators', 'unassignedVehicles'));
    }

    /**
     * Edit driver with optimized loading
     */
    public function editDriver($id)
    {
        // Single query with all needed relationships
        $driver = User::where('id', $id)
            ->where('user_type', 'driver')
            ->select(['id', 'name', 'email', 'phone', 'status', 'profile_image'])
            ->with([
                'driverProfile:user_id,operator_id,is_online,rating',
                'driverProfile.operator:id,name',
                'vehicles:id,driver_id,plate_number,vehicle_type,model,color,capacity,status',
                'location:id,user_id,latitude,longitude'
            ])
            ->firstOrFail();
        
        // Cached operators list
        $operators = Cache::remember('active_operators', 600, function() {
            return User::where('user_type', 'operator')
                ->where('status', 'active')
                ->select(['id', 'name'])
                ->orderBy('name')
                ->get();
        });
        
        return view('management.users.drivers.edit', compact('driver', 'operators'));
    }

    /**
     * Get vehicles by operator with caching
     */
    public function getVehiclesByOperator(Request $request)
    {
        $operatorId = $request->input('operator_id');
        
        if (!$operatorId) {
            return response()->json([]);
        }

        $cacheKey = "operator_vehicles_{$operatorId}";
        
        $vehicles = Cache::remember($cacheKey, 300, function() use ($operatorId) {
            return DriverVehicle::where('operator_id', $operatorId)
                ->select(['id', 'plate_number', 'vehicle_type', 'model', 'capacity', 'driver_id', 'status'])
                ->with('driver:id,name')
                ->orderBy('plate_number')
                ->get();
        });
        
        return response()->json($vehicles);
    }

    /**
     * Get driver statistics with optimized single query using Laravel docs best practices
     */
    public function getDriverStats($operatorId = null)
    {
        $cacheKey = $operatorId ? "driver_stats_{$operatorId}" : 'driver_stats_all';
        
        return Cache::remember($cacheKey, 300, function() use ($operatorId) {
            // Use prepared statements and parameter binding for security
            $baseQuery = DB::table('users')
                ->leftJoin('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
                ->leftJoin('user_locations', 'users.id', '=', 'user_locations.user_id')
                ->where('users.user_type', 'driver');

            if ($operatorId) {
                $baseQuery->where('driver_profiles.operator_id', $operatorId);
            }

            // Use COALESCE for better null handling and more efficient aggregation
            return $baseQuery->selectRaw('
                COUNT(users.id) as total_drivers,
                COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as active_drivers,
                COALESCE(SUM(CASE WHEN users.status = ? THEN 1 ELSE 0 END), 0) as inactive_drivers,
                COALESCE(SUM(CASE WHEN driver_profiles.is_online = 1 THEN 1 ELSE 0 END), 0) as online_drivers,
                COALESCE(SUM(CASE WHEN user_locations.id IS NOT NULL THEN 1 ELSE 0 END), 0) as drivers_with_location,
                COALESCE(AVG(driver_profiles.rating), 0) as average_rating
            ', ['active', 'inactive'])->first();
        });
    }

    /**
     * Bulk operations with optimized queries
     */
    public function bulkUpdateDriverStatus(Request $request)
    {
        $validated = $request->validate([
            'driver_ids' => 'required|array',
            'driver_ids.*' => 'exists:users,id',
            'status' => 'required|in:active,inactive,suspended'
        ]);

        // Use bulk update instead of individual updates
        $affectedRows = User::whereIn('id', $validated['driver_ids'])
            ->where('user_type', 'driver')
            ->update(['status' => $validated['status']]);

        // Clear related caches
        Cache::tags(['drivers', 'driver_stats'])->flush();

        return response()->json([
            'success' => true,
            'message' => "Updated {$affectedRows} drivers successfully"
        ]);
    }

    /**
     * Search drivers with optimized full-text search using QueryOptimizationService
     */
    public function searchDrivers(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Use the optimization service for search
        $results = $this->queryOptimizer->optimizedSearch(
            'users',
            ['name', 'email', 'phone'],
            $query,
            20
        );

        // Filter only drivers and load relationships
        $driverResults = $results->where('user_type', 'driver')
            ->map(function ($driver) {
                $userModel = User::find($driver->id);
                if ($userModel) {
                    $userModel->load([
                        'driverProfile:user_id,operator_id,is_online,rating',
                        'driverProfile.operator:id,name'
                    ]);
                    return $userModel;
                }
                return $driver;
            });

        return response()->json($driverResults->values());
    }

    /**
     * Get dashboard data with optimized queries following Laravel documentation
     */
    public function getDashboardData(Request $request)
    {
        $cacheKey = 'dashboard_data_' . (auth()->id() ?? 'guest');
        
        return Cache::remember($cacheKey, 300, function() {
            // Use more efficient single query with JOINs instead of subqueries
            $stats = DB::table('users as u1')
                ->selectRaw('
                    COUNT(CASE WHEN u1.user_type = "driver" THEN 1 END) as total_drivers,
                    COUNT(CASE WHEN u1.user_type = "driver" AND u1.status = "active" THEN 1 END) as active_drivers,
                    COUNT(CASE WHEN u1.user_type = "passenger" THEN 1 END) as total_passengers
                ')
                ->first();

            // Separate query for reservations to avoid cartesian product
            $reservationStats = DB::table('reservations')
                ->selectRaw('
                    COUNT(CASE WHEN status = "pending" THEN 1 END) as pending_reservations,
                    COUNT(CASE WHEN DATE(created_at) = CURRENT_DATE THEN 1 END) as today_reservations,
                    COUNT(CASE WHEN created_at >= CURRENT_DATE - INTERVAL '7 days' THEN 1 END) as week_reservations
                ')
                ->first();

            // Combine stats objects
            $combinedStats = (object) array_merge((array) $stats, (array) $reservationStats);

            // Recent activity with indexed joins and limited columns
            $recentReservations = DB::table('reservations as r')
                ->join('users as p', 'r.passenger_id', '=', 'p.id')
                ->leftJoin('users as d', 'r.driver_id', '=', 'd.id')
                ->select([
                    'r.id',
                    'r.status',
                    'r.created_at',
                    'r.fare',
                    'p.name as passenger_name',
                    'p.email as passenger_email',
                    'd.name as driver_name'
                ])
                ->where('r.created_at', '>=', now()->subDays(7)) // Only recent data
                ->orderBy('r.created_at', 'desc')
                ->orderBy('r.id', 'desc') // Secondary sort for consistency
                ->limit(10)
                ->get();

            return [
                'stats' => $combinedStats,
                'recent_reservations' => $recentReservations,
                'cache_timestamp' => now()->toISOString()
            ];
        });
    }

    /**
     * Clear specific cache patterns
     */
    public function clearCache(Request $request)
    {
        $pattern = $request->get('pattern', 'all');
        
        switch ($pattern) {
            case 'drivers':
                Cache::flush(); // In production, use more specific cache tags
                break;
            case 'stats':
                Cache::forget('driver_stats_all');
                Cache::forget('dashboard_data_' . auth()->id());
                break;
            default:
                Cache::flush();
        }

        return response()->json(['success' => true, 'message' => 'Cache cleared successfully']);
    }

    /**
     * Get query performance metrics
     */
    public function getQueryMetrics()
    {
        // Enable query logging temporarily
        DB::enableQueryLog();
        
        // Run a sample query
        $this->getDriverStats();
        
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        
        $metrics = [
            'total_queries' => count($queries),
            'total_time' => array_sum(array_column($queries, 'time')),
            'queries' => $queries
        ];
        
        return response()->json($metrics);
    }

    /**
     * Get optimized driver list with cursor-based pagination
     */
    public function getDriversOptimizedPagination(Request $request)
    {
        $query = User::where('user_type', 'driver')
            ->select(['id', 'name', 'email', 'phone', 'status', 'created_at', 'updated_at'])
            ->orderBy('id');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Use optimized pagination
        $result = $this->queryOptimizer->optimizedPagination(
            $query,
            $request->get('per_page', 15),
            $request->get('cursor')
        );

        // Load relationships for current page items
        $result['data']->load([
            'location:id,user_id,latitude,longitude',
            'driverProfile:user_id,operator_id,is_online,rating',
            'driverProfile.operator:id,name'
        ]);

        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'has_more' => $result['has_more'],
            'next_cursor' => $result['next_cursor']
        ]);
    }

    /**
     * Get aggregated statistics using optimization service
     */
    public function getAggregatedStats(Request $request)
    {
        $table = $request->get('table', 'users');
        $conditions = $request->get('conditions', []);
        $groupBy = $request->get('group_by', []);

        $stats = $this->queryOptimizer->getAggregatedStats($table, $conditions, $groupBy);

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Warm up cache for better performance
     */
    public function warmUpCache()
    {
        $warmedUp = $this->queryOptimizer->warmUpCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Cache warmed up successfully',
            'warmed_items' => $warmedUp
        ]);
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats()
    {
        $stats = $this->queryOptimizer->getCacheStats();
        
        return response()->json([
            'success' => true,
            'cache_stats' => $stats
        ]);
    }

    /**
     * Optimize database connection
     */
    public function optimizeConnection()
    {
        $this->queryOptimizer->optimizeConnection();
        
        return response()->json([
            'success' => true,
            'message' => 'Database connection optimized'
        ]);
    }

    /**
     * Get comprehensive performance metrics
     */
    public function getComprehensiveMetrics()
    {
        $queryMetrics = $this->queryOptimizer->getPerformanceMetrics();
        $cacheStats = $this->queryOptimizer->getCacheStats();
        
        return response()->json([
            'success' => true,
            'query_metrics' => $queryMetrics,
            'cache_stats' => $cacheStats,
            'recommendations' => $this->getPerformanceRecommendations($queryMetrics)
        ]);
    }

    /**
     * Get performance recommendations based on metrics
     */
    private function getPerformanceRecommendations(array $metrics): array
    {
        $recommendations = [];
        
        if ($metrics['average_query_time'] > 100) {
            $recommendations[] = 'Consider adding database indexes for frequently queried columns';
        }
        
        if ($metrics['total_queries'] > 50) {
            $recommendations[] = 'High query count detected - consider implementing more aggressive caching';
        }
        
        if ($metrics['slowest_query_time'] > 500) {
            $recommendations[] = 'Slow queries detected - review and optimize query structure';
        }
        
        if (empty($recommendations)) {
            $recommendations[] = 'Query performance looks good!';
        }
        
        return $recommendations;
    }
}
