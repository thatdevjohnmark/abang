<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    /**
     * Get all routes
     */
    public function index()
    {
        $routes = Route::with(['originLocation', 'destinationLocation'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Routes retrieved successfully',
            'data' => $routes
        ]);
    }

    /**
     * Get specific route
     */
    public function show($id)
    {
        $route = Route::with(['originLocation', 'destinationLocation'])->find($id);

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Route retrieved successfully',
            'data' => $route
        ]);
    }
}
