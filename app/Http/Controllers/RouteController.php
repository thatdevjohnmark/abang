<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Traits\AuditLogging;

class RouteController extends Controller
{
    use AuditLogging;
    /**
     * Display a listing of routes
     */
    public function index(Request $request)
    {
        $query = Route::with(['originLocation', 'destinationLocation']);

        // Add search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('originLocation', function($subQ) use ($search) {
                      $subQ->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('destinationLocation', function($subQ) use ($search) {
                      $subQ->where('name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Add distance filter
        if ($request->has('min_distance') && $request->min_distance) {
            $query->where('distance_km', '>=', $request->min_distance);
        }
        if ($request->has('max_distance') && $request->max_distance) {
            $query->where('distance_km', '<=', $request->max_distance);
        }

        $routes = $query->orderBy('name')
                       ->orderBy('created_at', 'desc')
                       ->paginate(10);
        
        return view('management.dispatch_routes.index', compact('routes'));
    }

    /**
     * Show the form for creating a new route
     */
    public function create()
    {
        $locations = Location::orderBy('name')->get();
        return view('management.dispatch_routes.create', compact('locations'));
    }

    /**
     * Store a newly created route
     */
    public function store(Request $request)
    {
        // Unified validation for both map and manual modes
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:routes,name',
            'distance_km' => 'required|numeric|min:0.1|max:999.99',

            // Map-based fields (optional if manual address is provided)
            'origin_lat' => 'nullable|numeric|between:-90,90|required_with:origin_lng',
            'origin_lng' => 'nullable|numeric|between:-180,180|required_with:origin_lat',
            'destination_lat' => 'nullable|numeric|between:-90,90|required_with:destination_lng',
            'destination_lng' => 'nullable|numeric|between:-180,180|required_with:destination_lat',

            // Manual address fields (optional if map-based is provided)
            'origin_address' => 'nullable|string|max:255|required_without:origin_lat',
            'destination_address' => 'nullable|string|max:255|required_without:destination_lat',
        ], [
            'name.unique' => 'A route with this name already exists.',
            'distance_km.min' => 'Distance must be at least 0.1 km.',
            'distance_km.max' => 'Distance cannot exceed 999.99 km.',
            'origin_address.required_without' => 'An origin is required. Please type an address or set a point on the map.',
            'destination_address.required_without' => 'A destination is required. Please type an address or set a point on the map.',
        ]);
        
        $isMapMode = !empty($validated['origin_lat']);

        try {
            DB::beginTransaction();

            if ($isMapMode) {
                // Logic for when coordinates are provided (from map/search)
                $originLabel = $this->reverseGeocode((float) $validated['origin_lat'], (float) $validated['origin_lng'])
                    ?: $validated['origin_address']
                    ?: ('Location ' . $validated['origin_lat'] . ', ' . $validated['origin_lng']);
                
                $destinationLabel = $this->reverseGeocode((float) $validated['destination_lat'], (float) $validated['destination_lng'])
                    ?: $validated['destination_address']
                    ?: ('Location ' . $validated['destination_lat'] . ', ' . $validated['destination_lng']);

                $originLocation = Location::firstOrCreate(
                    ['latitude' => $validated['origin_lat'], 'longitude' => $validated['origin_lng']],
                    ['name' => $originLabel]
                );

                $destinationLocation = Location::firstOrCreate(
                    ['latitude' => $validated['destination_lat'], 'longitude' => $validated['destination_lng']],
                    ['name' => $destinationLabel]
                );
            } else {
                // Logic for when addresses are typed manually
                $originLocation = Location::firstOrCreate(
                    ['name' => $validated['origin_address']]
                );
                $destinationLocation = Location::firstOrCreate(
                    ['name' => $validated['destination_address']]
                );
            }

            // Create the route
            $route = Route::create([
                'name' => $validated['name'],
                'origin_location_id' => $originLocation->id,
                'destination_location_id' => $destinationLocation->id,
                'distance_km' => $validated['distance_km'],
            ]);

            // Log the route creation
            $this->logModelChanges($route, 'created', null, [
                'origin_location' => $originLocation->name,
                'destination_location' => $destinationLocation->name,
                'distance_km' => $validated['distance_km']
            ]);

            DB::commit();

            return redirect()->route('routes.index')
                           ->with('success', 'Route "' . $route->name . '" created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Route creation failed: ' . $e->getMessage());
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to create route. Please check your inputs and try again.');
        }
    }

    /**
     * Display the specified route
     */
    public function show($id)
    {
        $route = Route::with(['originLocation', 'destinationLocation', 'reservations.passenger', 'reservations.driver'])
                     ->findOrFail($id);
        
        // Get route statistics
        $stats = [
            'total_reservations' => $route->reservations()->count(),
            'completed_trips' => $route->reservations()->where('status', 'completed')->count(),
            'active_reservations' => $route->reservations()->whereIn('status', ['pending', 'accepted'])->count(),
            'total_passengers' => $route->reservations()->where('status', 'completed')->sum('passengers_on_board') ?? 0,
        ];

        return view('management.dispatch_routes.show', compact('route', 'stats'));
    }

    /**
     * Show the form for editing the specified route
     */
    public function edit($id)
    {
        $route = Route::with(['originLocation', 'destinationLocation'])->findOrFail($id);
        $locations = Location::orderBy('name')->get();
        
        return view('management.dispatch_routes.edit', compact('route', 'locations'));
    }

    /**
     * Update the specified route
     */
    public function update(Request $request, $id)
    {
        $route = Route::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('routes')->ignore($id)
            ],
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => [
                'required',
                'exists:locations,id',
                'different:origin_location_id'
            ],
            'distance_km' => 'required|numeric|min:0.1|max:999.99',
        ], [
            'destination_location_id.different' => 'Origin and destination locations must be different.',
            'name.unique' => 'A route with this name already exists.',
            'distance_km.min' => 'Distance must be at least 0.1 km.',
            'distance_km.max' => 'Distance cannot exceed 999.99 km.',
        ]);

        try {
            DB::beginTransaction();

            // Store original data for audit trail
            $originalData = $route->toArray();
            
            $route->update($validated);

            // Log the route update
            $this->logModelChanges($route, 'updated', $originalData, $validated);

            DB::commit();

            return redirect()->route('routes.show', $route->id)
                           ->with('success', 'Route "' . $route->name . '" updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to update route. Please try again.');
        }
    }

    /**
     * Remove the specified route
     */
    public function destroy($id)
    {
        $route = Route::findOrFail($id);

        // Check if route has active reservations
        $activeReservations = $route->reservations()
                                   ->whereIn('status', ['pending', 'accepted'])
                                   ->count();

        if ($activeReservations > 0) {
            return redirect()->back()
                           ->with('error', 'Cannot delete route "' . $route->name . '" because it has ' . $activeReservations . ' active reservation(s).');
        }

        try {
            DB::beginTransaction();

            // Store route data for audit trail before deletion
            $routeData = $route->toArray();
            $routeName = $route->name;

            // Log the route deletion
            $this->logModelChanges($route, 'deleted', $routeData, [
                'deleted_at' => now()
            ]);

            $route->delete();

            DB::commit();

            return redirect()->route('routes.index')
                           ->with('dialog', [
                               'type' => 'danger',
                               'title' => 'Route Deleted',
                               'message' => 'Route "' . $routeName . '" has been permanently removed from the system.',
                               'autoClose' => true,
                               'autoCloseDelay' => 4000
                           ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to delete route. Please try again.');
        }
    }

    /**
     * Get route data for AJAX requests
     */
    public function getRouteData($id)
    {
        $route = Route::with(['originLocation', 'destinationLocation'])
                     ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $route->id,
                'name' => $route->name,
                'origin' => $route->originLocation->name,
                'destination' => $route->destinationLocation->name,
                'distance_km' => $route->distance_km,
                'formatted_distance' => $route->formatted_distance,
                'formatted_time' => $route->formatted_time,
                'route_description' => $route->route_description,
            ]
        ]);
    }

    /**
     * Compute route distance/time using OpenRouteService and return optional geometry.
     */
    public function computeBetween(Request $request)
    {
        Log::info('=== COMPUTE BETWEEN DEBUG START ===');
        Log::info('Request received:', $request->all());
        
        $validated = $request->validate([
            'origin_lat' => 'required|numeric|between:-90,90',
            'origin_lng' => 'required|numeric|between:-180,180',
            'destination_lat' => 'required|numeric|between:-90,90',
            'destination_lng' => 'required|numeric|between:-180,180',
            'preference' => 'sometimes|string|in:fastest,shortest,recommended',
        ]);

        Log::info('Validation passed:', $validated);

        $apiKey = config('services.openrouteservice.key');
        $baseUrl = rtrim(config('services.openrouteservice.base_url', 'https://api.openrouteservice.org'), '/');

        Log::info('API Configuration:', [
            'api_key' => $apiKey ? 'SET (length: ' . strlen($apiKey) . ')' : 'NOT SET',
            'base_url' => $baseUrl,
        ]);

        if (!$apiKey) {
            Log::warning('No API key found, using haversine fallback');
            // Fallback to haversine if no key present
            $distanceKm = $this->haversineKm(
                (float)$validated['origin_lat'],
                (float)$validated['origin_lng'],
                (float)$validated['destination_lat'],
                (float)$validated['destination_lng']
            );
            $avgSpeedKmh = 40.0;
            $estimatedMinutes = (int) round(($distanceKm / $avgSpeedKmh) * 60);
            $estimatedMinutes = max(1, min(600, $estimatedMinutes));

            Log::info('Haversine calculation result:', [
                'distance_km' => round($distanceKm, 2),
                'estimated_time_min' => $estimatedMinutes,
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'distance_km' => round($distanceKm, 2),
                    'estimated_time_min' => $estimatedMinutes,
                    'geometry' => null,
                ],
            ]);
        }

        $payload = [
            'coordinates' => [
                [ (float)$validated['origin_lng'], (float)$validated['origin_lat'] ],
                [ (float)$validated['destination_lng'], (float)$validated['destination_lat'] ],
            ],
            'alternative_routes' => [
                'target_count' => 3,
                'share_factor' => 0.8,
                'weight_factor' => 2
            ],
            'instructions' => true,
            'preference' => $validated['preference'] ?? 'fastest',
        ];

        $url = $baseUrl . '/v2/directions/driving-car/geojson';
        
        Log::info('Making ORS API request:', [
            'url' => $url,
            'payload' => $payload,
            'headers' => [
                'Authorization' => $apiKey,
                'Accept' => 'application/json',
            ],
        ]);

        try {
            $response = Http::timeout(10)->withHeaders([
                'Authorization' => $apiKey,
                'Accept' => 'application/json, application/geo+json, application/gpx+xml, img/png; charset=utf-8',
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            Log::info('ORS API Response received:', [
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body_length' => strlen($response->body()),
                'body_preview' => substr($response->body(), 0, 500),
            ]);

            if (!$response->successful()) {
                Log::error('ORS directions request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'headers' => $response->headers(),
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to compute route',
                    'debug' => [
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ],
                ], 502);
            }

            $data = $response->json();
            $features = $data['features'] ?? [];
            $routes = [];

            if (empty($features)) {
                Log::warning('ORS returned a successful response but with no route features.');
                return response()->json(['success' => false, 'message' => 'Could not find a route between these points.'], 404);
            }

            foreach ($features as $feature) {
                $summary = $feature['properties']['summary'] ?? null;
                $segments = $feature['properties']['segments'] ?? [];
                $instructions = [];
                foreach ($segments as $segment) {
                    foreach ($segment['steps'] as $step) {
                        $instructions[] = $step['instruction'];
                    }
                }

                $distanceMeters = $summary['distance'] ?? null;
                $durationSeconds = $summary['duration'] ?? null;

                $distanceKm = $distanceMeters ? ($distanceMeters / 1000.0) : null;

                $routes[] = [
                    'distance_km' => $distanceKm !== null ? round($distanceKm, 2) : null,
                    'geometry' => $feature['geometry'] ?? null,
                    'instructions' => $instructions,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'routes' => $routes
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('ORS directions exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'payload' => $validated ?? null,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error computing route: ' . $e->getMessage(),
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ] : null,
            ], 500);
        } finally {
            Log::info('=== COMPUTE BETWEEN DEBUG END ===');
        }
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadiusKm * $c;
    }

    /**
     * Toggle route status (if needed in future)
     */
    public function toggleStatus($id)
    {
        $route = Route::findOrFail($id);
        
        // This could be implemented if routes have status field in future
        // For now, just return success
        
        return response()->json([
            'success' => true,
            'message' => 'Route status updated successfully',
            'route' => $route
        ]);
    }

    /**
     * Reverse geocode latitude/longitude to a human-readable label using OpenRouteService.
     * Returns null if lookup fails.
     */
    private function reverseGeocode(float $latitude, float $longitude): ?string
    {
        $apiKey = config('services.openrouteservice.key');
        $baseUrl = rtrim(config('services.openrouteservice.base_url', 'https://api.openrouteservice.org'), '/');

        if (!$apiKey) {
            return null;
        }

        try {
            $response = Http::timeout(8)
                ->get($baseUrl . '/geocode/reverse', [
                    'api_key' => $apiKey,
                    'point.lat' => $latitude,
                    'point.lon' => $longitude,
                    'size' => 1,
                    'lang' => 'en',
                ]);

            if (!$response->successful()) {
                Log::warning('OpenRouteService reverse geocode request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            $data = $response->json();
            if (!is_array($data) || empty($data['features'][0])) {
                Log::warning('OpenRouteService reverse geocode returned unexpected structure', [
                    'data' => $data,
                ]);
                return null;
            }

            $props = $data['features'][0]['properties'] ?? [];
            $label = $props['label'] ?? null;
            if ($label) {
                return $label;
            }

            // Build a simple fallback label from parts if available
            $name = $props['name'] ?? null;
            $locality = $props['locality'] ?? $props['region'] ?? null;
            $country = $props['country'] ?? null;
            $parts = array_filter([$name, $locality, $country]);
            if (!empty($parts)) {
                return implode(', ', $parts);
            }

            return null;
        } catch (\Throwable $e) {
            Log::error('OpenRouteService reverse geocode exception', [
                'message' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Public-facing reverse geocode method for AJAX calls.
     */
    public function reverseGeocodePublic(Request $request)
    {
        $validated = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
        ]);

        $label = $this->reverseGeocode((float)$validated['lat'], (float)$validated['lng']);

        if ($label) {
            return response()->json([
                'success' => true,
                'data' => ['label' => $label],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Could not reverse geocode location',
        ], 404);
    }

    /**
     * Forward geocoding search requests to OpenRouteService.
     */
    public function searchGeocode(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:255',
        ]);

        $apiKey = config('services.openrouteservice.key');
        $baseUrl = rtrim(config('services.openrouteservice.base_url', 'https://api.openrouteservice.org'), '/');

        if (!$apiKey) {
            return response()->json(['error' => 'API key not configured'], 500);
        }

        try {
            $response = Http::timeout(8)->get($baseUrl . '/geocode/search', [
                'api_key' => $apiKey,
                'text' => $validated['text'],
                'size' => 5, // Limit to 5 results for a clean UI
                'boundary.country' => 'PHL', // Restrict search to Philippines
                'layers' => 'neighbourhood,locality,county', // Prioritize results
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            Log::error('OpenRouteService geocode search exception', [
                'message' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Geocoding service unavailable'], 503);
        }
    }

    /**
     * Geocode a search term using OpenRouteService.
     */
    public function geocodeSearch(Request $request)
    {
        Log::info('Geocode search endpoint hit.');

        $validated = $request->validate([
            'text' => 'required|string|min:3',
        ]);

        Log::info('Search term validated:', ['text' => $validated['text']]);

        $apiKey = config('services.openrouteservice.key');
        $baseUrl = rtrim(config('services.openrouteservice.base_url', 'https://api.openrouteservice.org'), '/');

        if (!$apiKey) {
            Log::error('OpenRouteService API key is not configured.');
            return response()->json(['success' => false, 'message' => 'API key not configured'], 503);
        }

        try {
            $response = Http::timeout(8)
                ->get($baseUrl . '/geocode/search', [
                    'api_key' => $apiKey,
                    'text' => $validated['text'],
                    'size' => 5, // Limit to 5 results
                    'boundary.country' => 'PHL', // Restrict search to Philippines
                    'layers' => 'neighbourhood,locality,county', // Prioritize results
                ]);

            Log::info('ORS API response status:', ['status' => $response->status()]);

            if (!$response->successful()) {
                Log::error('ORS geocode search failed.', ['status' => $response->status(), 'body' => $response->body()]);
                return response()->json(['success' => false, 'message' => 'Geocoding service failed'], 502);
            }

            $features = $response->json()['features'] ?? [];
            Log::info('ORS search successful, found features:', ['count' => count($features)]);

            return response()->json([
                'success' => true,
                'data' => $features,
            ]);
        } catch (\Throwable $e) {
            Log::error('ORS geocode search exception', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Error during geocode search'], 500);
        }
    }
}
