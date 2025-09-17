<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class HealthController extends Controller
{
    /**
     * Health check endpoint
     */
    public function health()
    {
        try {
            // Check database connection
            DB::connection()->getPdo();
            
            // Check cache connection
            Cache::put('health_check', 'ok', 60);
            $cacheStatus = Cache::get('health_check') === 'ok';
            
            return response()->json([
                'success' => true,
                'message' => 'API is healthy',
                'data' => [
                    'status' => 'healthy',
                    'timestamp' => now()->toISOString(),
                    'database' => 'connected',
                    'cache' => $cacheStatus ? 'connected' : 'disconnected',
                    'version' => '1.0.0',
                    'environment' => app()->environment(),
                ]
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'API health check failed',
                'data' => [
                    'status' => 'unhealthy',
                    'timestamp' => now()->toISOString(),
                    'error' => $e->getMessage(),
                ]
            ], 503);
        }
    }

    /**
     * Status endpoint
     */
    public function status()
    {
        return response()->json([
            'success' => true,
            'message' => 'API is running',
            'data' => [
                'status' => 'online',
                'timestamp' => now()->toISOString(),
                'version' => '1.0.0',
                'environment' => app()->environment(),
            ]
        ], 200);
    }

    /**
     * Ping endpoint
     */
    public function ping()
    {
        return response()->json([
            'success' => true,
            'message' => 'pong',
            'data' => [
                'timestamp' => now()->toISOString(),
            ]
        ], 200);
    }

    /**
     * API info endpoint
     */
    public function info()
    {
        return response()->json([
            'success' => true,
            'message' => 'ABANG API Information',
            'data' => [
                'name' => 'ABANG Transportation API',
                'version' => '1.0.0',
                'description' => 'API for ABANG transportation service between San Jose City and Cabanatuan',
                'environment' => app()->environment(),
                'timestamp' => now()->toISOString(),
                'endpoints' => [
                    'authentication' => '/api/login, /api/register',
                    'drivers' => '/api/drivers',
                    'reservations' => '/api/reservations',
                    'routes' => '/api/routes',
                    'vehicles' => '/api/vehicles',
                    'locations' => '/api/locations',
                    'notifications' => '/api/notifications',
                    'ride_history' => '/api/ride-history',
                ]
            ]
        ], 200);
    }
}
