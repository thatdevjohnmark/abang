<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Performance Optimization Settings
    |--------------------------------------------------------------------------
    |
    | These settings help optimize Laravel performance for localhost development
    | and production environments.
    |
    */

    'cache' => [
        'config' => env('CACHE_CONFIG', true),
        'routes' => env('CACHE_ROUTES', true),
        'views' => env('CACHE_VIEWS', true),
        'events' => env('CACHE_EVENTS', true),
    ],

    'database' => [
        'query_cache' => env('DB_QUERY_CACHE', 300), // 5 minutes
        'connection_pool' => env('DB_POOL_SIZE', 20),
        'timeout' => env('DB_TIMEOUT', 30),
    ],

    'optimization' => [
        'eager_loading' => env('OPTIMIZE_EAGER_LOADING', true),
        'select_columns' => env('OPTIMIZE_SELECT_COLUMNS', true),
        'pagination' => env('OPTIMIZE_PAGINATION', 15),
    ],

    'debug' => [
        'query_logging' => env('LOG_QUERIES', false),
        'slow_query_threshold' => env('SLOW_QUERY_THRESHOLD', 1000), // milliseconds
    ],
];
