@extends('shared.layouts.sidebar')

@section('title', 'Create New Route')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    @include('shared.components.layout.page-header', [
        'title' => 'Create New Route',
        'subtitle' => 'Add a new transportation route to the system',
        'actions' => [
            [
                'text' => 'Back to Routes',
                'icon' => 'fa-arrow-left',
                'href' => route('dispatch.routes.index'),
                'class' => 'btn-outline-secondary'
            ]
        ]
    ])

    <!-- Route Creation Form -->
    <div class="row">
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-plus text-primary me-2"></i>
                        <h5 class="mb-0">Route Information</h5>
                    </div>
                </x-slot>
                
                <form method="POST" action="{{ route('dispatch.routes.store') }}" id="createRouteForm">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Route Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="Enter route name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="distance_km" class="form-label">Distance (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('distance_km') is-invalid @enderror" 
                                   id="distance_km" name="distance_km" value="{{ old('distance_km') }}" 
                                   step="0.1" min="0.1" max="999.99" placeholder="0.0" required>
                            @error('distance_km')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="origin_location_id" class="form-label">Origin Location <span class="text-danger">*</span></label>
                            <select class="form-select @error('origin_location_id') is-invalid @enderror" 
                                    id="origin_location_id" name="origin_location_id" required>
                                <option value="">Select origin location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ (old('origin_location_id') == $location->id ? 'selected' : '') }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('origin_location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="destination_location_id" class="form-label">Destination Location <span class="text-danger">*</span></label>
                            <select class="form-select @error('destination_location_id') is-invalid @enderror" 
                                    id="destination_location_id" name="destination_location_id" required>
                                <option value="">Select destination location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ (old('destination_location_id') == $location->id ? 'selected' : '') }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('destination_location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="estimated_time_min" class="form-label">Estimated Time (minutes)</label>
                            <input type="number" class="form-control @error('estimated_time_min') is-invalid @enderror" 
                                   id="estimated_time_min" name="estimated_time_min" value="{{ old('estimated_time_min') }}" 
                                   min="1" placeholder="Enter estimated time">
                            @error('estimated_time_min')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status">
                                <option value="active" {{ (old('status', 'active') == 'active' ? 'selected' : '') }}>Active</option>
                                <option value="inactive" {{ (old('status') == 'inactive' ? 'selected' : '') }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <!-- Hidden fields for coordinates -->
                    <input type="hidden" id="origin_lat" name="origin_lat" value="{{ old('origin_lat') }}">
                    <input type="hidden" id="origin_lng" name="origin_lng" value="{{ old('origin_lng') }}">
                    <input type="hidden" id="destination_lat" name="destination_lat" value="{{ old('destination_lat') }}">
                    <input type="hidden" id="destination_lng" name="destination_lng" value="{{ old('destination_lng') }}">
                    <input type="hidden" id="calculated_distance" name="calculated_distance" value="{{ old('calculated_distance') }}">
                    <input type="hidden" id="calculated_duration" name="calculated_duration" value="{{ old('calculated_duration') }}">
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Create Route
                        </button>
                        <a href="{{ route('dispatch.routes.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </x-ui.card>
        </div>
        
        <!-- Interactive Map Section -->
        <div class="col-lg-6">
            <x-ui.card>
                <x-slot name="header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marked-alt text-primary me-2"></i>
                            <h5 class="mb-0">Route Map</h5>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary" id="clearMapBtn">
                                <i class="fas fa-eraser me-1"></i>Clear
                            </button>
                            <button type="button" class="btn btn-outline-success" id="calculateRouteBtn" disabled>
                                <i class="fas fa-route me-1"></i>Calculate Route
                            </button>
                            <button type="button" class="btn btn-outline-warning" id="testApiBtn" title="Test API Connection">
                                <i class="fas fa-wifi me-1"></i>Test API
                            </button>
                            <button type="button" class="btn btn-outline-info" id="testPolylineBtn" title="Test Polyline Display" disabled>
                                <i class="fas fa-draw-polygon me-1"></i>Test Line
                            </button>
                        </div>
                        
                        <!-- Route Selector (hidden initially) -->
                        <div id="routeSelector" class="btn-group btn-group-sm ms-2" role="group" style="display: none;">
                            <button type="button" class="btn btn-outline-info" id="prevRouteBtn" title="Previous Route">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <span class="btn btn-outline-secondary" id="routeCounter">1 / 1</span>
                            <button type="button" class="btn btn-outline-info" id="nextRouteBtn" title="Next Route">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </x-slot>
                
                <!-- Map Container -->
                <div id="routeMap" style="height: 500px; border-radius: 8px; border: 1px solid #dee2e6;"></div>
                
                <!-- Map Instructions -->
                <div class="mt-3">
                    <div class="alert alert-info mb-0">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle me-2 mt-1"></i>
                            <div>
                                <strong>Instructions:</strong>
                                <ul class="mb-0 mt-1">
                                    <li>Click on the map to set <strong>Origin</strong> (green marker)</li>
                                    <li>Click again to set <strong>Destination</strong> (red marker)</li>
                                    <li>Use "Calculate Route" to get directions and distance</li>
                                    <li>Use arrow buttons to browse alternative routes</li>
                                    <li>Coordinates will be automatically filled in the form</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Route Information Display -->
                <div id="routeInfo" class="mt-3" style="display: none;">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body p-2">
                                    <small class="text-muted">Distance</small>
                                    <div class="fw-bold" id="routeDistance">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body p-2">
                                    <small class="text-muted">Duration</small>
                                    <div class="fw-bold" id="routeDuration">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- OpenRouteService API Key - Replace with your actual API key -->
<script>
const ORS_API_KEY = '{{ config("services.openrouteservice.key", "your-api-key-here") }}';
</script>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Create Route with Interactive Map loaded!');
    
    // Map variables
    let map;
    let originMarker = null;
    let destinationMarker = null;
    let routeLayer = null;
    let clickCount = 0;
    let routes = []; // Store all available routes
    let currentRouteIndex = 0; // Current route being displayed
    
    // Form elements
    const form = document.getElementById('createRouteForm');
    const originSelect = document.getElementById('origin_location_id');
    const destinationSelect = document.getElementById('destination_location_id');
    const distanceInput = document.getElementById('distance_km');
    const durationInput = document.getElementById('estimated_time_min');
    const calculateBtn = document.getElementById('calculateRouteBtn');
    const clearBtn = document.getElementById('clearMapBtn');
    const routeSelector = document.getElementById('routeSelector');
    const prevRouteBtn = document.getElementById('prevRouteBtn');
    const nextRouteBtn = document.getElementById('nextRouteBtn');
    const routeCounter = document.getElementById('routeCounter');
    const testApiBtn = document.getElementById('testApiBtn');
    const testPolylineBtn = document.getElementById('testPolylineBtn');
    
    // Hidden coordinate fields
    const originLatInput = document.getElementById('origin_lat');
    const originLngInput = document.getElementById('origin_lng');
    const destinationLatInput = document.getElementById('destination_lat');
    const destinationLngInput = document.getElementById('destination_lng');
    const calculatedDistanceInput = document.getElementById('calculated_distance');
    const calculatedDurationInput = document.getElementById('calculated_duration');
    
    // Initialize map
    function initMap() {
        // Default center (you can change this to your preferred location)
        const defaultCenter = [14.5995, 120.9842]; // Manila, Philippines
        
        map = L.map('routeMap').setView(defaultCenter, 13);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        // Add click event listener
        map.on('click', onMapClick);
        
        console.log('🗺️ Map initialized');
    }
    
    // Handle map clicks
    function onMapClick(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        
        if (clickCount === 0) {
            // Set origin
            setOrigin(lat, lng);
            clickCount = 1;
        } else if (clickCount === 1) {
            // Set destination
            setDestination(lat, lng);
            clickCount = 2;
            calculateBtn.disabled = false;
            testPolylineBtn.disabled = false;
        }
    }
    
    // Set origin marker
    function setOrigin(lat, lng) {
        // Remove existing origin marker
        if (originMarker) {
            map.removeLayer(originMarker);
        }
        
        // Create new origin marker (green)
        originMarker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker origin-marker',
                html: '<div class="marker-icon origin"><i class="fas fa-map-marker-alt"></i></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            })
        }).addTo(map);
        
        // Update hidden fields
        originLatInput.value = lat;
        originLngInput.value = lng;
        
        // Reverse geocode to get address
        reverseGeocode(lat, lng, 'origin');
        
        console.log('📍 Origin set:', lat, lng);
    }
    
    // Set destination marker
    function setDestination(lat, lng) {
        // Remove existing destination marker
        if (destinationMarker) {
            map.removeLayer(destinationMarker);
        }
        
        // Create new destination marker (red)
        destinationMarker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker destination-marker',
                html: '<div class="marker-icon destination"><i class="fas fa-map-marker-alt"></i></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            })
        }).addTo(map);
        
        // Update hidden fields
        destinationLatInput.value = lat;
        destinationLngInput.value = lng;
        
        // Reverse geocode to get address
        reverseGeocode(lat, lng, 'destination');
        
        console.log('🎯 Destination set:', lat, lng);
    }
    
    // Reverse geocoding using OpenRouteService
    async function reverseGeocode(lat, lng, type) {
        try {
            const response = await fetch(`https://api.openrouteservice.org/geocode/reverse?api_key=${ORS_API_KEY}&point.lon=${lng}&point.lat=${lat}&size=1`);
            const data = await response.json();
            
            if (data.features && data.features.length > 0) {
                const address = data.features[0].properties.label;
                console.log(`${type} address:`, address);
                
                // You can display the address in a tooltip or update form fields
                if (type === 'origin') {
                    originMarker.bindPopup(`<strong>Origin:</strong><br>${address}`).openPopup();
                } else {
                    destinationMarker.bindPopup(`<strong>Destination:</strong><br>${address}`).openPopup();
                }
            }
        } catch (error) {
            console.error('Reverse geocoding error:', error);
        }
    }
    
    // Test polyline display with manual coordinates
    function testPolylineDisplay() {
        if (!originMarker || !destinationMarker) {
            alert('Please set both origin and destination points first.');
            return;
        }
        
        console.log('🧪 Testing polyline display...');
        
        // Remove existing route
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
        
        // Get coordinates from markers
        const originLat = originLatInput.value;
        const originLng = originLngInput.value;
        const destinationLat = destinationLatInput.value;
        const destinationLng = destinationLngInput.value;
        
        // Create a simple straight line between the points
        const coordinates = [
            [parseFloat(originLat), parseFloat(originLng)],
            [parseFloat(destinationLat), parseFloat(destinationLng)]
        ];
        
        console.log('📍 Test coordinates:', coordinates);
        
        // Create polyline
        routeLayer = L.polyline(coordinates, {
            color: '#ff6b35',
            weight: 8,
            opacity: 0.8,
            smoothFactor: 1,
            lineCap: 'round',
            lineJoin: 'round'
        }).addTo(map);
        
        // Add popup
        routeLayer.bindPopup(`
            <div class="text-center">
                <strong>Test Polyline</strong><br>
                Direct line between points<br>
                <small>This tests if polyline rendering works</small>
            </div>
        `);
        
        // Fit map to bounds
        map.fitBounds(routeLayer.getBounds(), { padding: [30, 30] });
        
        console.log('✅ Test polyline created');
        alert('Test polyline created! If you can see an orange line, polyline rendering works.');
    }
    
    // Test API connection
    async function testApiConnection() {
        if (!ORS_API_KEY || ORS_API_KEY === 'your-api-key-here') {
            alert('OpenRouteService API key not configured. Please check your .env file.');
            return;
        }
        
        try {
            testApiBtn.disabled = true;
            testApiBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Testing...';
            
            console.log('🧪 Testing API connection...');
            
            // Simple test with Manila coordinates
            const testCoords = [[120.9842, 14.5995], [120.9842, 14.5995]]; // Same point for quick test
            
            const response = await fetch(`https://api.openrouteservice.org/v2/directions/driving-car?api_key=${ORS_API_KEY}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    coordinates: testCoords,
                    format: 'geojson',
                    preference: 'fastest',
                    units: 'km',
                    geometry: false,
                    instructions: false
                })
            });
            
            console.log('📡 Test API Response:', response.status, response.statusText);
            
            if (response.ok) {
                const data = await response.json();
                console.log('✅ API Test successful:', data);
                alert('✅ API connection successful! Your OpenRouteService key is working.');
            } else {
                const errorText = await response.text();
                console.error('❌ API Test failed:', errorText);
                alert(`❌ API Test failed: ${response.status} - ${response.statusText}`);
            }
        } catch (error) {
            console.error('❌ API Test error:', error);
            alert(`❌ API Test error: ${error.message}`);
        } finally {
            testApiBtn.disabled = false;
            testApiBtn.innerHTML = '<i class="fas fa-wifi me-1"></i>Test API';
        }
    }
    
    // Calculate route using OpenRouteService Directions API
    async function calculateRoute() {
        if (!originMarker || !destinationMarker) {
            alert('Please set both origin and destination points on the map.');
            return;
        }
        
        const originLat = originLatInput.value;
        const originLng = originLngInput.value;
        const destinationLat = destinationLatInput.value;
        const destinationLng = destinationLngInput.value;
        
        // Validate coordinates
        if (!originLat || !originLng || !destinationLat || !destinationLng) {
            alert('Invalid coordinates. Please click on the map to set origin and destination.');
            return;
        }
        
        // Check API key
        if (!ORS_API_KEY || ORS_API_KEY === 'your-api-key-here') {
            alert('OpenRouteService API key not configured. Please check your .env file.');
            return;
        }
        
        try {
            calculateBtn.disabled = true;
            calculateBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Calculating...';
            
            console.log('🚀 Starting route calculation...', {
                origin: [originLat, originLng],
                destination: [destinationLat, destinationLng],
                apiKey: ORS_API_KEY.substring(0, 10) + '...'
            });
            
            // Create AbortController for timeout
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout
            
            // Simple and reliable route calculation
            console.log('🔄 Calculating route with OpenRouteService...');
            console.log('📍 Coordinates:', {
                origin: [originLng, originLat],
                destination: [destinationLng, destinationLat]
            });
            
            const response = await fetch(`https://api.openrouteservice.org/v2/directions/driving-car?api_key=${ORS_API_KEY}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    coordinates: [[originLng, originLat], [destinationLng, destinationLat]],
                    format: 'geojson',
                    preference: 'fastest',
                    units: 'km',
                    geometry: true,
                    instructions: false,
                    elevation: false
                }),
                signal: controller.signal
            });
            
            clearTimeout(timeoutId);
            
            console.log('📡 API Response received:', response.status, response.statusText);
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('API Error Response:', errorText);
                throw new Error(`API Error: ${response.status} - ${response.statusText}`);
            }
            
            const data = await response.json();
            console.log('📊 Route data received:', data);
            
            if (data.features && data.features.length > 0) {
                // Store all routes
                routes = data.features;
                currentRouteIndex = 0;
                
                // Display the first route
                displayRoute(routes[0]);
                
                // Update route selector
                updateRouteSelector();
                
                // Update form fields with first route data
                updateFormWithRoute(routes[0]);
                
                console.log('✅ Routes calculated:', routes.length, 'alternatives found');
            } else {
                throw new Error('No route found in API response');
            }
        } catch (error) {
            console.error('Route calculation error:', error);
            
            let errorMessage = 'Error calculating route. ';
            
            if (error.name === 'AbortError') {
                errorMessage += 'Request timed out. Please try again.';
            } else if (error.message.includes('API Error')) {
                errorMessage += error.message;
            } else if (error.message.includes('Failed to fetch')) {
                errorMessage += 'Network error. Please check your internet connection.';
            } else {
                errorMessage += 'Please try again.';
            }
            
            alert(errorMessage);
        } finally {
            calculateBtn.disabled = false;
            calculateBtn.innerHTML = '<i class="fas fa-route me-1"></i>Calculate Route';
        }
    }
    
    // Display route on map
    function displayRoute(route) {
        console.log('🗺️ Displaying route:', route);
        
        // Remove existing route
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
        
        // Check if route has geometry
        if (!route.geometry || !route.geometry.coordinates) {
            console.error('❌ Route geometry not found:', route);
            alert('Route geometry not found in API response');
            return;
        }
        
        console.log('📍 Route coordinates:', route.geometry.coordinates.length, 'points');
        
        // Convert GeoJSON coordinates to Leaflet format [lat, lng]
        const coordinates = route.geometry.coordinates.map(coord => {
            if (Array.isArray(coord) && coord.length >= 2) {
                return [coord[1], coord[0]]; // Convert [lng, lat] to [lat, lng]
            }
            return null;
        }).filter(coord => coord !== null);
        
        console.log('🔄 Converted coordinates:', coordinates.length, 'valid points');
        
        if (coordinates.length === 0) {
            console.error('❌ No valid coordinates found');
            alert('No valid route coordinates found');
            return;
        }
        
        // Create polyline with custom styling
        routeLayer = L.polyline(coordinates, {
            color: '#007bff',
            weight: 6,
            opacity: 0.9,
            smoothFactor: 1,
            lineCap: 'round',
            lineJoin: 'round'
        }).addTo(map);
        
        console.log('✅ Polyline created and added to map');
        
        // Add popup with route info
        if (route.properties && route.properties.summary) {
            const properties = route.properties;
            const distance = (properties.summary.distance / 1000).toFixed(2);
            const duration = Math.round(properties.summary.duration / 60);
            
            routeLayer.bindPopup(`
                <div class="text-center">
                    <strong>Route ${currentRouteIndex + 1}</strong><br>
                    Distance: ${distance} km<br>
                    Duration: ${duration} min
                </div>
            `);
            
            console.log('📊 Route info:', { distance, duration });
        }
        
        // Fit map to route bounds
        try {
            const bounds = routeLayer.getBounds();
            map.fitBounds(bounds, { padding: [30, 30] });
            console.log('🎯 Map fitted to route bounds');
        } catch (error) {
            console.error('❌ Error fitting map to bounds:', error);
        }
        
        console.log('✅ Route displayed successfully');
    }
    
    // Update form fields with route data
    function updateFormWithRoute(route) {
        const properties = route.properties;
        const distance = (properties.summary.distance / 1000).toFixed(2);
        const duration = Math.round(properties.summary.duration / 60);
        
        // Update form fields
        distanceInput.value = distance;
        durationInput.value = duration;
        calculatedDistanceInput.value = distance;
        calculatedDurationInput.value = duration;
        
        // Show route info
        document.getElementById('routeDistance').textContent = `${distance} km`;
        document.getElementById('routeDuration').textContent = `${duration} min`;
        document.getElementById('routeInfo').style.display = 'block';
    }
    
    // Update route selector UI
    function updateRouteSelector() {
        if (routes.length > 1) {
            routeSelector.style.display = 'block';
            routeCounter.textContent = `${currentRouteIndex + 1} / ${routes.length}`;
            
            // Enable/disable navigation buttons
            prevRouteBtn.disabled = currentRouteIndex === 0;
            nextRouteBtn.disabled = currentRouteIndex === routes.length - 1;
        } else {
            routeSelector.style.display = 'none';
        }
    }
    
    // Navigate to previous route
    function showPreviousRoute() {
        if (currentRouteIndex > 0) {
            currentRouteIndex--;
            displayRoute(routes[currentRouteIndex]);
            updateFormWithRoute(routes[currentRouteIndex]);
            updateRouteSelector();
        }
    }
    
    // Navigate to next route
    function showNextRoute() {
        if (currentRouteIndex < routes.length - 1) {
            currentRouteIndex++;
            displayRoute(routes[currentRouteIndex]);
            updateFormWithRoute(routes[currentRouteIndex]);
            updateRouteSelector();
        }
    }
    
    // Clear map
    function clearMap() {
        if (originMarker) {
            map.removeLayer(originMarker);
            originMarker = null;
        }
        if (destinationMarker) {
            map.removeLayer(destinationMarker);
            destinationMarker = null;
        }
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
        
        // Clear form fields
        originLatInput.value = '';
        originLngInput.value = '';
        destinationLatInput.value = '';
        destinationLngInput.value = '';
        calculatedDistanceInput.value = '';
        calculatedDurationInput.value = '';
        distanceInput.value = '';
        durationInput.value = '';
        
        // Reset UI
        clickCount = 0;
        calculateBtn.disabled = true;
        testPolylineBtn.disabled = true;
        document.getElementById('routeInfo').style.display = 'none';
        routeSelector.style.display = 'none';
        
        // Reset route data
        routes = [];
        currentRouteIndex = 0;
        
        console.log('🗑️ Map cleared');
    }
    
    // Event listeners
    calculateBtn.addEventListener('click', calculateRoute);
    clearBtn.addEventListener('click', clearMap);
    prevRouteBtn.addEventListener('click', showPreviousRoute);
    nextRouteBtn.addEventListener('click', showNextRoute);
    testApiBtn.addEventListener('click', testApiConnection);
    testPolylineBtn.addEventListener('click', testPolylineDisplay);
    
    // Form validation
    if (form && originSelect && destinationSelect) {
        function validateLocations() {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                alert('Origin and destination cannot be the same location.');
                destinationSelect.value = '';
                destinationSelect.focus();
            }
        }
        
        originSelect.addEventListener('change', validateLocations);
        destinationSelect.addEventListener('change', validateLocations);
        
        form.addEventListener('submit', function(e) {
            if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
                e.preventDefault();
                alert('Origin and destination cannot be the same location.');
                destinationSelect.focus();
                return false;
            }
        });
    }
    
    // Initialize map
    initMap();
});
</script>

<!-- Custom marker styles -->
<style>
.custom-marker {
    background: transparent;
    border: none;
}

.marker-icon {
    width: 30px;
    height: 30px;
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.marker-icon i {
    transform: rotate(45deg);
}

.marker-icon.origin {
    background-color: #28a745;
}

.marker-icon.destination {
    background-color: #dc3545;
}

#routeMap {
    border-radius: 8px;
    overflow: hidden;
}
</style>
@endpush