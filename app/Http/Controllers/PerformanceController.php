<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PerformanceController extends Controller
{
    /**
     * Display the performance dashboard
     */
    public function index()
    {
        $user = auth('web')->user();
        
        // Check if user is superadmin
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        // Get basic system metrics
        $metrics = $this->getSystemMetrics();
        
        return view('superadmin.performance.index', compact('metrics'));
    }

    /**
     * Display database performance metrics
     */
    public function database()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        $dbMetrics = $this->getDatabaseMetrics();
        
        return view('superadmin.performance.database', compact('dbMetrics'));
    }

    /**
     * Display server performance metrics
     */
    public function server()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        $serverMetrics = $this->getServerMetrics();
        
        return view('superadmin.performance.server', compact('serverMetrics'));
    }

    /**
     * Display cache performance metrics
     */
    public function cache()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        $cacheMetrics = $this->getCacheMetrics();
        
        return view('superadmin.performance.cache', compact('cacheMetrics'));
    }

    /**
     * Display system logs
     */
    public function logs()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        $logs = $this->getSystemLogs();
        
        return view('superadmin.performance.logs', compact('logs'));
    }

    /**
     * Optimize system performance
     */
    public function optimize(Request $request)
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            abort(403, 'Access denied. Superadmin privileges required.');
        }

        $optimizationType = $request->input('type', 'all');
        $results = [];

        try {
            switch ($optimizationType) {
                case 'cache':
                    $results = $this->optimizeCache();
                    break;
                case 'database':
                    $results = $this->optimizeDatabase();
                    break;
                case 'logs':
                    $results = $this->optimizeLogs();
                    break;
                case 'all':
                default:
                    $results = array_merge(
                        $this->optimizeCache(),
                        $this->optimizeDatabase(),
                        $this->optimizeLogs()
                    );
                    break;
            }

            return response()->json([
                'success' => true,
                'message' => 'System optimization completed successfully.',
                'results' => $results
            ]);

        } catch (\Exception $e) {
            Log::error('System optimization failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'System optimization failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get basic system metrics
     */
    private function getSystemMetrics()
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_time' => now()->format('Y-m-d H:i:s'),
            'timezone' => config('app.timezone'),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
            'memory_usage' => $this->formatBytes(memory_get_usage(true)),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];
    }

    /**
     * Get database performance metrics
     */
    private function getDatabaseMetrics()
    {
        try {
            $connection = DB::connection();
            $driver = $connection->getDriverName();
            
            $metrics = [
                'driver' => $driver,
                'host' => config('database.connections.' . config('database.default') . '.host'),
                'database' => config('database.connections.' . config('database.default') . '.database'),
                'connection_count' => 0,
                'slow_queries' => 0,
                'table_count' => 0,
                'total_size' => '0 MB',
            ];

            // Get table count
            if ($driver === 'pgsql') {
                $metrics['table_count'] = DB::select("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = 'public'")[0]->count ?? 0;
                
                // Get database size
                $sizeResult = DB::select("SELECT pg_size_pretty(pg_database_size(current_database())) as size")[0] ?? null;
                $metrics['total_size'] = $sizeResult->size ?? 'Unknown';
            }

            return $metrics;

        } catch (\Exception $e) {
            Log::error('Database metrics error: ' . $e->getMessage());
            return [
                'error' => 'Unable to retrieve database metrics: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get server performance metrics
     */
    private function getServerMetrics()
    {
        $diskFree = disk_free_space('/');
        $diskTotal = disk_total_space('/');
        
        return [
            'os' => PHP_OS,
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'cpu_cores' => $this->getCPUCount(),
            'load_average' => function_exists('sys_getloadavg') ? sys_getloadavg() : null,
            'disk_free_space' => $this->formatBytes($diskFree),
            'disk_total_space' => $this->formatBytes($diskTotal),
            'disk_used_space' => $this->formatBytes($diskTotal - $diskFree),
            'uptime' => $this->getSystemUptime(),
            'processes' => $this->getProcessCount(),
            'memory_usage' => $this->getMemoryUsage(),
            'cpu_usage' => $this->getCPUUsage(),
        ];
    }

    /**
     * Get cache performance metrics
     */
    private function getCacheMetrics()
    {
        $driver = config('cache.default');
        
        $metrics = [
            'driver' => $driver,
            'store' => config("cache.stores.{$driver}.driver", 'Unknown'),
            'hit_rate' => 'Unknown',
            'memory_usage' => 'Unknown',
        ];

        try {
            // Test cache functionality
            $testKey = 'performance_test_' . time();
            $testValue = 'test_value';
            
            Cache::put($testKey, $testValue, 60);
            $retrieved = Cache::get($testKey);
            Cache::forget($testKey);
            
            $metrics['status'] = ($retrieved === $testValue) ? 'Working' : 'Error';
            
        } catch (\Exception $e) {
            $metrics['status'] = 'Error: ' . $e->getMessage();
        }

        return $metrics;
    }

    /**
     * Get system logs
     */
    private function getSystemLogs()
    {
        $logs = [];
        
        try {
            $logPath = storage_path('logs/laravel.log');
            
            if (file_exists($logPath)) {
                $logContent = file_get_contents($logPath);
                $logLines = explode("\n", $logContent);
                
                // Get last 100 lines
                $logs = array_slice(array_filter($logLines), -100);
            }
        } catch (\Exception $e) {
            $logs = ['Error reading log file: ' . $e->getMessage()];
        }

        return $logs;
    }

    /**
     * Optimize cache
     */
    private function optimizeCache()
    {
        $results = [];
        
        try {
            Artisan::call('cache:clear');
            $results[] = 'Application cache cleared';
            
            Artisan::call('config:clear');
            $results[] = 'Configuration cache cleared';
            
            Artisan::call('route:clear');
            $results[] = 'Route cache cleared';
            
            Artisan::call('view:clear');
            $results[] = 'View cache cleared';
            
        } catch (\Exception $e) {
            $results[] = 'Cache optimization failed: ' . $e->getMessage();
        }

        return $results;
    }

    /**
     * Optimize database
     */
    private function optimizeDatabase()
    {
        $results = [];
        
        try {
            // Run database optimization commands
            Artisan::call('migrate:status');
            $results[] = 'Database migration status checked';
            
            // You can add more database optimization commands here
            
        } catch (\Exception $e) {
            $results[] = 'Database optimization failed: ' . $e->getMessage();
        }

        return $results;
    }

    /**
     * Optimize logs
     */
    private function optimizeLogs()
    {
        $results = [];
        
        try {
            $logPath = storage_path('logs/laravel.log');
            
            if (file_exists($logPath) && filesize($logPath) > 10 * 1024 * 1024) { // 10MB
                // Archive old log
                $archivePath = storage_path('logs/laravel-' . date('Y-m-d-H-i-s') . '.log');
                rename($logPath, $archivePath);
                
                // Create new log file
                touch($logPath);
                chmod($logPath, 0644);
                
                $results[] = 'Log file archived and recreated';
            } else {
                $results[] = 'Log file size is acceptable';
            }
            
        } catch (\Exception $e) {
            $results[] = 'Log optimization failed: ' . $e->getMessage();
        }

        return $results;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Get system uptime
     */
    private function getSystemUptime()
    {
        try {
            if (PHP_OS_FAMILY === 'Linux') {
                $uptime = shell_exec('uptime -p');
                return trim($uptime) ?: 'Unknown';
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }

    /**
     * Get process count
     */
    private function getProcessCount()
    {
        try {
            if (PHP_OS_FAMILY === 'Linux') {
                $processes = shell_exec('ps aux | wc -l');
                return (int)trim($processes) - 1; // Subtract header line
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }

    /**
     * Get CPU count
     */
    private function getCPUCount()
    {
        try {
            if (PHP_OS_FAMILY === 'Linux') {
                $cores = shell_exec('nproc');
                return (int)trim($cores) ?: 'Unknown';
            } elseif (PHP_OS_FAMILY === 'Windows') {
                return (int)getenv('NUMBER_OF_PROCESSORS') ?: 'Unknown';
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }

    /**
     * Get memory usage percentage
     */
    private function getMemoryUsage()
    {
        try {
            if (PHP_OS_FAMILY === 'Linux') {
                $meminfo = file_get_contents('/proc/meminfo');
                preg_match('/MemTotal:\s+(\d+)/', $meminfo, $total);
                preg_match('/MemAvailable:\s+(\d+)/', $meminfo, $available);
                
                if (isset($total[1]) && isset($available[1])) {
                    $used = $total[1] - $available[1];
                    return round(($used / $total[1]) * 100, 1);
                }
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }

    /**
     * Get CPU usage percentage
     */
    private function getCPUUsage()
    {
        try {
            if (PHP_OS_FAMILY === 'Linux') {
                $stat1 = file_get_contents('/proc/stat');
                sleep(1);
                $stat2 = file_get_contents('/proc/stat');
                
                $info1 = explode(' ', preg_replace('!cpu +!', '', $stat1));
                $info2 = explode(' ', preg_replace('!cpu +!', '', $stat2));
                
                $dif = [];
                $dif['user'] = $info2[0] - $info1[0];
                $dif['nice'] = $info2[1] - $info1[1];
                $dif['sys'] = $info2[2] - $info1[2];
                $dif['idle'] = $info2[3] - $info1[3];
                $total = array_sum($dif);
                
                return round(100 - (($dif['idle'] / $total) * 100), 1);
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }

    /**
     * Get real-time metrics via API
     */
    public function getMetrics()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            return response()->json(['error' => 'Access denied'], 403);
        }

        return response()->json([
            'system' => $this->getSystemMetrics(),
            'database' => $this->getDatabaseMetrics(),
            'server' => $this->getServerMetrics(),
            'cache' => $this->getCacheMetrics(),
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Get real-time server metrics
     */
    public function getServerRealtime()
    {
        $user = auth('web')->user();
        
        if ($user->user_type !== 'superadmin') {
            return response()->json(['error' => 'Access denied'], 403);
        }

        return response()->json([
            'cpu_usage' => $this->getCPUUsage(),
            'memory_usage' => $this->getMemoryUsage(),
            'disk_usage' => $this->getDiskUsage(),
            'load_average' => function_exists('sys_getloadavg') ? sys_getloadavg() : null,
            'uptime' => $this->getSystemUptime(),
            'processes' => $this->getProcessCount(),
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Get disk usage percentage
     */
    private function getDiskUsage()
    {
        try {
            $diskFree = disk_free_space('/');
            $diskTotal = disk_total_space('/');
            
            if ($diskTotal > 0) {
                return round((($diskTotal - $diskFree) / $diskTotal) * 100, 1);
            }
        } catch (\Exception $e) {
            // Ignore errors
        }
        
        return 'Unknown';
    }
}
