<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Optimize Supabase/PostgreSQL connection
        if (config('database.default') === 'pgsql') {
            try {
                // Set connection timeouts and optimizations
                DB::statement('SET statement_timeout = 30000'); // 30 seconds
                DB::statement('SET idle_in_transaction_session_timeout = 60000'); // 60 seconds
                DB::statement('SET lock_timeout = 10000'); // 10 seconds
                
                // Optimize for Supabase (using proper PostgreSQL syntax)
                DB::statement("SET work_mem = '256MB'"); // Increase work memory
                DB::statement("SET effective_cache_size = '1GB'"); // Cache size hint
                
                // Enable query optimization
                DB::statement('SET random_page_cost = 1.1'); // SSD optimization
                DB::statement('SET seq_page_cost = 1.0'); // Sequential page cost
                
            } catch (\Exception $e) {
                // Log error but don't break the application
                \Log::warning('Failed to optimize Supabase connection: ' . $e->getMessage());
            }
        }

        // Set default string length for MySQL compatibility
        Schema::defaultStringLength(191);
    }
}
