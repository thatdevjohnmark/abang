<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Query Optimization Service
 * Implements Laravel best practices for database query optimization
 */
class QueryOptimizationService
{
    /**
     * Cache tags for organized cache management
     */
    const CACHE_TAGS = [
        'users' => 'users_cache',
        'drivers' => 'drivers_cache',
        'reservations' => 'reservations_cache',
        'vehicles' => 'vehicles_cache',
        'stats' => 'stats_cache'
    ];

    /**
     * Default cache TTL in seconds
     */
    const DEFAULT_CACHE_TTL = 300; // 5 minutes

    /**
     * Execute cached query with optimized caching strategy
     */
    public function cachedQuery(string $cacheKey, callable $query, int $ttl = self::DEFAULT_CACHE_TTL, array $tags = [])
    {
        return Cache::tags($tags)->remember($cacheKey, $ttl, $query);
    }

    /**
     * Optimize pagination queries using cursor-based pagination for better performance
     */
    public function optimizedPagination(Builder $query, int $perPage = 15, string $cursor = null): array
    {
        // Use cursor-based pagination for better performance on large datasets
        if ($cursor) {
            $query->where('id', '>', $cursor);
        }

        $items = $query->limit($perPage + 1)->get();
        
        $hasMore = $items->count() > $perPage;
        if ($hasMore) {
            $items = $items->take($perPage);
        }

        $nextCursor = $hasMore ? $items->last()->id : null;

        return [
            'data' => $items,
            'has_more' => $hasMore,
            'next_cursor' => $nextCursor
        ];
    }

    /**
     * Execute bulk operations with optimized queries
     */
    public function bulkUpdate(string $table, array $updates, string $keyColumn = 'id'): int
    {
        $affectedRows = 0;
        
        // Group updates by value to minimize queries
        $groupedUpdates = [];
        foreach ($updates as $id => $data) {
            $key = md5(serialize($data));
            $groupedUpdates[$key]['data'] = $data;
            $groupedUpdates[$key]['ids'][] = $id;
        }

        DB::transaction(function () use ($table, $groupedUpdates, $keyColumn, &$affectedRows) {
            foreach ($groupedUpdates as $group) {
                $affected = DB::table($table)
                    ->whereIn($keyColumn, $group['ids'])
                    ->update($group['data']);
                $affectedRows += $affected;
            }
        });

        return $affectedRows;
    }

    /**
     * Get optimized statistics with single query
     */
    public function getAggregatedStats(string $table, array $conditions = [], array $groupBy = []): object
    {
        $cacheKey = 'stats_' . $table . '_' . md5(serialize($conditions + $groupBy));
        
        return $this->cachedQuery($cacheKey, function () use ($table, $conditions, $groupBy) {
            $query = DB::table($table);
            
            // Apply conditions
            foreach ($conditions as $column => $value) {
                if (is_array($value)) {
                    $query->whereIn($column, $value);
                } else {
                    $query->where($column, $value);
                }
            }
            
            // Apply grouping
            if (!empty($groupBy)) {
                $query->groupBy($groupBy);
            }
            
            return $query->selectRaw('
                COUNT(*) as total,
                COUNT(DISTINCT id) as unique_count,
                MIN(created_at) as first_created,
                MAX(created_at) as last_created
            ')->first();
        }, 600, [self::CACHE_TAGS['stats']]);
    }

    /**
     * Optimize search queries with full-text search
     */
    public function optimizedSearch(string $table, array $searchColumns, string $searchTerm, int $limit = 20): \Illuminate\Support\Collection
    {
        $cacheKey = 'search_' . $table . '_' . md5($searchTerm . implode(',', $searchColumns));
        
        return $this->cachedQuery($cacheKey, function () use ($table, $searchColumns, $searchTerm, $limit) {
            // Use MATCH AGAINST for full-text search if available, otherwise use LIKE
            $query = DB::table($table);
            
            if ($this->supportsFullTextSearch($table, $searchColumns)) {
                $columns = implode(',', $searchColumns);
                $query->whereRaw("MATCH({$columns}) AGAINST(? IN NATURAL LANGUAGE MODE)", [$searchTerm]);
            } else {
                $query->where(function ($q) use ($searchColumns, $searchTerm) {
                    foreach ($searchColumns as $column) {
                        $q->orWhere($column, 'LIKE', "%{$searchTerm}%");
                    }
                });
            }
            
            return $query->limit($limit)->get();
        }, 180); // Shorter cache for search results
    }

    /**
     * Get related data with optimized eager loading
     */
    public function getWithRelations(string $model, array $relations, array $conditions = []): \Illuminate\Support\Collection
    {
        $modelClass = "App\\Models\\{$model}";
        $cacheKey = 'relations_' . strtolower($model) . '_' . md5(serialize($relations + $conditions));
        
        return $this->cachedQuery($cacheKey, function () use ($modelClass, $relations, $conditions) {
            $query = $modelClass::with($relations);
            
            foreach ($conditions as $column => $value) {
                $query->where($column, $value);
            }
            
            return $query->get();
        });
    }

    /**
     * Execute raw query with parameter binding and caching
     */
    public function cachedRawQuery(string $sql, array $bindings = [], int $ttl = self::DEFAULT_CACHE_TTL): \Illuminate\Support\Collection
    {
        $cacheKey = 'raw_query_' . md5($sql . serialize($bindings));
        
        return $this->cachedQuery($cacheKey, function () use ($sql, $bindings) {
            return collect(DB::select($sql, $bindings));
        }, $ttl);
    }

    /**
     * Clear cache by tags or patterns
     */
    public function clearCache(array $tags = [], string $pattern = null): bool
    {
        try {
            if (!empty($tags)) {
                Cache::tags($tags)->flush();
            } elseif ($pattern) {
                // For Redis cache driver
                if (config('cache.default') === 'redis') {
                    $redis = Cache::getRedis();
                    $keys = $redis->keys("*{$pattern}*");
                    if (!empty($keys)) {
                        $redis->del($keys);
                    }
                } else {
                    // Fallback to flush all
                    Cache::flush();
                }
            } else {
                Cache::flush();
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error('Cache clear failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get query performance metrics
     */
    public function getPerformanceMetrics(): array
    {
        DB::enableQueryLog();
        
        // Run sample queries to measure performance
        $startTime = microtime(true);
        
        // Sample query 1: Users count
        DB::table('users')->count();
        
        // Sample query 2: Join query
        DB::table('users')
            ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
            ->count();
        
        $endTime = microtime(true);
        $executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds
        
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        
        return [
            'total_queries' => count($queries),
            'execution_time_ms' => round($executionTime, 2),
            'average_query_time' => count($queries) > 0 ? round(array_sum(array_column($queries, 'time')) / count($queries), 2) : 0,
            'slowest_query_time' => count($queries) > 0 ? max(array_column($queries, 'time')) : 0,
            'queries' => $queries
        ];
    }

    /**
     * Optimize database connection settings
     */
    public function optimizeConnection(): void
    {
        try {
            // Set optimal connection settings based on Laravel docs
            DB::statement('SET SESSION query_cache_type = ON');
            DB::statement('SET SESSION query_cache_size = 67108864'); // 64MB
            DB::statement('SET SESSION sort_buffer_size = 2097152'); // 2MB
            DB::statement('SET SESSION read_buffer_size = 262144'); // 256KB
            DB::statement('SET SESSION max_heap_table_size = 16777216'); // 16MB
            DB::statement('SET SESSION tmp_table_size = 16777216'); // 16MB
            
            Log::info('Database connection optimized');
        } catch (\Exception $e) {
            Log::warning('Failed to optimize database connection: ' . $e->getMessage());
        }
    }

    /**
     * Check if table supports full-text search
     */
    private function supportsFullTextSearch(string $table, array $columns): bool
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Index_type = 'FULLTEXT'");
            return !empty($indexes);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats(): array
    {
        $driver = config('cache.default');
        $stats = ['driver' => $driver];
        
        try {
            switch ($driver) {
                case 'redis':
                    $redis = Cache::getRedis();
                    $info = $redis->info('memory');
                    $stats['memory_usage'] = $info['used_memory_human'] ?? 'N/A';
                    $stats['keys'] = $redis->dbSize();
                    break;
                    
                case 'memcached':
                    // Memcached stats would go here
                    break;
                    
                default:
                    $stats['info'] = 'File-based cache - limited statistics available';
            }
        } catch (\Exception $e) {
            $stats['error'] = $e->getMessage();
        }
        
        return $stats;
    }

    /**
     * Warm up cache with frequently accessed data
     */
    public function warmUpCache(): array
    {
        $warmedUp = [];
        
        try {
            // Warm up user statistics
            $this->cachedQuery('warm_user_stats', function () {
                return DB::table('users')->selectRaw('
                    COUNT(*) as total,
                    COUNT(CASE WHEN user_type = "driver" THEN 1 END) as drivers,
                    COUNT(CASE WHEN user_type = "passenger" THEN 1 END) as passengers
                ')->first();
            }, 3600, [self::CACHE_TAGS['stats']]);
            $warmedUp[] = 'user_stats';
            
            // Warm up active drivers
            $this->cachedQuery('warm_active_drivers', function () {
                return DB::table('users')
                    ->join('driver_profiles', 'users.id', '=', 'driver_profiles.user_id')
                    ->where('users.status', 'active')
                    ->where('driver_profiles.is_online', true)
                    ->count();
            }, 1800, [self::CACHE_TAGS['drivers']]);
            $warmedUp[] = 'active_drivers';
            
            // Add more cache warming as needed
            
        } catch (\Exception $e) {
            Log::error('Cache warm-up failed: ' . $e->getMessage());
        }
        
        return $warmedUp;
    }
}
