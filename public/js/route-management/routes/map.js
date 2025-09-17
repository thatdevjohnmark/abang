// Get OpenRouteService API key from Laravel environment
const ORS_API_KEY = '{{ env('OPENROUTE_API_KEY') }}';

document.addEventListener('DOMContentLoaded', function() {
    const originSelect = document.getElementById('origin_location_id');
    const destinationSelect = document.getElementById('destination_location_id');
    const distanceInput = document.getElementById('distance_km');
    const timeInput = document.getElementById('estimated_time_min');
    const calculateBtn = document.getElementById('calculateRouteBtn');
    const routePreview = document.getElementById('routePreview');
    
    // Map variables
    let map = null;
    let originMarker = null;
    let destinationMarker = null;
    let routeLine = null;
    let isSettingOrigin = false;
    let isSettingDestination = false;
    
    // Initialize map
    function initMap() {
        // Center map on Philippines (you can adjust this)
        map = L.map('routeMap').setView([15.5833, 121.0000], 10);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        attribution: '\u00A9 Google'
        }).addTo(map);
        
        // Add click event to map
        map.on('click', function(e) {
            if (isSettingOrigin) {
                setOriginPoint(e.latlng.lat, e.latlng.lng);
            } else if (isSettingDestination) {
                setDestinationPoint(e.latlng.lat, e.latlng.lng);
            }
        });
        
        // Initialize search functionality
        initMapSearch();
        
        // Add test button for debugging (temporary)
        addTestButton();
    }
    
    // Temporary test function to verify map drawing works
    function addTestButton() {
        const container = document.querySelector('#routeMap').parentNode;
        
        // Test Line Button
        const testBtn = document.createElement('button');
        testBtn.textContent = 'Test Line';
        testBtn.className = 'btn btn-warning btn-sm position-absolute';
        testBtn.style.cssText = 'top: 60px; left: 10px; z-index: 1001;';
        testBtn.onclick = function() {
            console.log('Testing line drawing...');
            
            // Clear any existing test lines
            map.eachLayer(function(layer) {
                if (layer.options && layer.options.testLine) {
                    map.removeLayer(layer);
                }
            });
            
            // Draw a test line
            const testLine = L.polyline([
                [15.5833, 121.0000], // Manila area
                [15.6000, 121.0200]  // Nearby point
            ], {
                color: '#00ff00',
                weight: 8,
                opacity: 1.0,
                testLine: true // Mark as test line
            }).addTo(map);
            
            testLine.bringToFront();
            
            // Zoom to test line
            map.fitBounds(testLine.getBounds(), {padding: [10, 10]});
            
            console.log('Test line added:', testLine);
            showNotification('Green test line drawn and zoomed!', 'success');
        };
        
        container.appendChild(testBtn);
        
        // Debug Info Button
        const debugBtn = document.createElement('button');
        debugBtn.textContent = 'Debug';
        debugBtn.className = 'btn btn-info btn-sm position-absolute';
        debugBtn.style.cssText = 'top: 60px; left: 90px; z-index: 1001;';
        debugBtn.onclick = function() {
            console.log('=== MAP DEBUG INFO ===');
            console.log('Map center:', map.getCenter());
            console.log('Map zoom:', map.getZoom());
            console.log('Map bounds:', map.getBounds());
            console.log('Origin marker:', originMarker);
            console.log('Destination marker:', destinationMarker);
            console.log('Route line:', routeLine);
            console.log('API Key length:', ORS_API_KEY ? ORS_API_KEY.length : 'Not set');
            
            let layerCount = 0;
            map.eachLayer(function(layer) {
                layerCount++;
                if (layer instanceof L.Polyline) {
                    console.log('Found polyline layer:', layer);
                }
            });
            console.log('Total map layers:', layerCount);
            console.log('=== END DEBUG ===');
            
            showNotification('Debug info logged to console', 'success');
        };
        
        container.appendChild(debugBtn);
        
        // Clear All Button
        const clearBtn = document.createElement('button');
        clearBtn.textContent = 'Clear';
        clearBtn.className = 'btn btn-danger btn-sm position-absolute';
        clearBtn.style.cssText = 'top: 60px; left: 150px; z-index: 1001;';
        clearBtn.onclick = function() {
            // Clear all markers and lines
            if (originMarker) map.removeLayer(originMarker);
            if (destinationMarker) map.removeLayer(destinationMarker);
            if (routeLine) map.removeLayer(routeLine);
            
            // Clear test lines
            map.eachLayer(function(layer) {
                if (layer.options && layer.options.testLine) {
                    map.removeLayer(layer);
                }
            });
            
            // Reset variables
            originMarker = null;
            destinationMarker = null;
            routeLine = null;
            
            // Clear coordinates
            document.getElementById('origin_lat').value = '';
            document.getElementById('origin_lng').value = '';
            document.getElementById('origin_address').value = '';
            document.getElementById('destination_lat').value = '';
            document.getElementById('destination_lng').value = '';
            document.getElementById('destination_address').value = '';
            document.getElementById('originCoords').textContent = 'Not set';
            document.getElementById('destinationCoords').textContent = 'Not set';
            
            showNotification('Map cleared!', 'success');
        };
        
        container.appendChild(clearBtn);
    }
    
    // Initialize map search functionality
    function initMapSearch() {
        const searchInput = document.getElementById('mapSearchInput');
        const searchBtn = document.getElementById('mapSearchBtn');
        const clearBtn = document.getElementById('clearSearchBtn');
        const searchResults = document.getElementById('searchResults');
        
        let searchTimeout;
        let searchMarkers = [];
        
        // Search input event
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 3) {
                searchResults.style.display = 'none';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                searchLocation(query);
            }, 500);
        });
        
        // Search button click
        searchBtn.addEventListener('click', function() {
            const query = searchInput.value.trim();
            if (query.length >= 3) {
                searchLocation(query);
            }
        });
        
        // Clear search
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            searchResults.style.display = 'none';
            clearSearchMarkers();
        });
        
        // Hide search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#mapSearchInput') && !e.target.closest('#searchResults')) {
                searchResults.style.display = 'none';
            }
        });
        
        // Search for locations using Nominatim (OpenStreetMap)
        async function searchLocation(query) {
            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=ph&limit=5`;
                
                console.log('Searching Nominatim:', url);
                
                const response = await fetch(url);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Nominatim search results:', data);
                
                displaySearchResults(data || []);
            } catch (error) {
                console.error('Nominatim search failed:', error);
                showNotification('Search failed. Please try again.', 'error');
                displaySearchResults([]);
            }
        }
        
        // Display search results from Nominatim
        function displaySearchResults(features) {
            searchResults.innerHTML = '';
            
            if (features.length === 0) {
                searchResults.innerHTML = '<div class="list-group-item text-muted">No results found</div>';
                searchResults.style.display = 'block';
                return;
            }
            
            features.forEach(feature => {
                const item = document.createElement('div');
                item.className = 'list-group-item list-group-item-action';
                item.innerHTML = `
                    <h6 class="mb-1">${feature.display_name.split(',')[0]}</h6>
                    <p class="mb-1 small">${feature.display_name}</p>
                    <small class="text-muted">${parseFloat(feature.lat).toFixed(4)}, ${parseFloat(feature.lon).toFixed(4)}</small>
                `;
                
                item.addEventListener('click', function() {
                    const lat = parseFloat(feature.lat);
                    const lng = parseFloat(feature.lon);
                    
                    map.setView([lat, lng], 15);
                    
                    clearSearchMarkers();
                    const marker = L.marker([lat, lng]).addTo(map);
                    searchMarkers.push(marker);
                    
                    searchInput.value = feature.display_name;
                    searchResults.style.display = 'none';
                    
                    showLocationContextMenu(lat, lng, feature.display_name);
                });
                
                searchResults.appendChild(item);
            });
            
            searchResults.style.display = 'block';
        }
        
        // Clear search markers
        function clearSearchMarkers() {
            searchMarkers.forEach(marker => map.removeLayer(marker));
            searchMarkers = [];
        }
        
        // Show context menu for searched location
        function showLocationContextMenu(lat, lng, address) {
            const contextMenu = document.createElement('div');
            contextMenu.className = 'position-fixed bg-white border rounded shadow p-2';
            contextMenu.style.cssText = 'z-index: 2000; top: 50%; left: 50%; transform: translate(-50%, -50%);';
            contextMenu.innerHTML = `
                <div class="text-center mb-2">
                    <strong>Set as:</strong><br>
                    <small class="text-muted">${address}</small>
                </div>
                <div class="btn-group w-100">
                    <button type="button" class="btn btn-success btn-sm" onclick="setOriginFromSearch(${lat}, ${lng}); removeContextMenu();">
                        <i class="fas fa-map-pin me-1"></i>Origin
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="setDestinationFromSearch(${lat}, ${lng}); removeContextMenu();">
                        <i class="fas fa-flag-checkered me-1"></i>Destination
                    </button>
                </div>
                <button type="button" class="btn btn-outline-secondary btn-sm w-100 mt-1" onclick="removeContextMenu();">
                    Cancel
                </button>
            `;
            
            document.body.appendChild(contextMenu);
            
            // Auto-remove after 10 seconds
            setTimeout(() => {
                if (document.body.contains(contextMenu)) {
                    document.body.removeChild(contextMenu);
                }
            }, 10000);
        }
    }
    
    // Helper functions for context menu
    window.setOriginFromSearch = function(lat, lng) {
        setOriginPoint(lat, lng);
    };
    
    window.setDestinationFromSearch = function(lat, lng) {
        setDestinationPoint(lat, lng);
    };
    
    window.removeContextMenu = function() {
        const contextMenus = document.querySelectorAll('.position-fixed.bg-white.border.rounded.shadow.p-2');
        contextMenus.forEach(menu => {
            if (document.body.contains(menu)) {
                document.body.removeChild(menu);
            }
        });
    };
    
    // Set origin point
    function setOriginPoint(lat, lng) {
        // Remove existing origin marker
        if (originMarker) {
            map.removeLayer(originMarker);
        }
        
        // Add new origin marker
        originMarker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker origin-marker',
                html: '<i class="fas fa-map-pin" style="color: #28a745; font-size: 24px;"></i>',
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            })
        }).addTo(map);
        
        // Update coordinates display
        document.getElementById('originCoords').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        document.getElementById('origin_lat').value = lat;
        document.getElementById('origin_lng').value = lng;
        
        // Reset button state
        isSettingOrigin = false;
        document.getElementById('setOriginBtn').classList.remove('btn-success');
        document.getElementById('setOriginBtn').classList.add('btn-outline-success');
        
        // Get address using reverse geocoding
        reverseGeocode(lat, lng, 'origin');
        
        // Calculate route if both points are set
        if (originMarker && destinationMarker) {
            calculateRoute();
        }
        
        // Auto-calculate basic distance if destination exists but no route calculated yet
        if (destinationMarker && !routeLine) {
            autoEstimateDistanceTime();
        }
    }
    
    // Set destination point
    function setDestinationPoint(lat, lng) {
        // Remove existing destination marker
        if (destinationMarker) {
            map.removeLayer(destinationMarker);
        }
        
        // Add new destination marker
        destinationMarker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'custom-marker destination-marker',
                html: '<i class="fas fa-flag-checkered" style="color: #ffc107; font-size: 24px;"></i>',
                iconSize: [30, 30],
                iconAnchor: [15, 30]
            })
        }).addTo(map);
        
        // Update coordinates display
        document.getElementById('destinationCoords').textContent = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        document.getElementById('destination_lat').value = lat;
        document.getElementById('destination_lng').value = lng;
        
        // Reset button state
        isSettingDestination = false;
        document.getElementById('setDestinationBtn').classList.remove('btn-warning');
        document.getElementById('setDestinationBtn').classList.add('btn-outline-warning');
        
        // Get address using reverse geocoding
        reverseGeocode(lat, lng, 'destination');
        
        // Calculate route if both points are set
        if (originMarker && destinationMarker) {
            calculateRoute();
        }
        
        // Auto-calculate basic distance if origin exists but no route calculated yet
        if (originMarker && !routeLine) {
            autoEstimateDistanceTime();
        }
    }
    
    // Reverse geocoding to get address from coordinates using Nominatim
    async function reverseGeocode(lat, lng, type) {
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;
            console.log(`[Nominatim] Reverse geocoding for ${type}:`, url);

            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();
            
            if (data && data.display_name) {
                const address = data.display_name;
                console.log(`Address found for ${type}:`, address);
                if (type === 'origin') {
                    document.getElementById('originCoords').innerHTML = `${lat.toFixed(6)}, ${lng.toFixed(6)}<br><small class="text-muted">${address}</small>`;
                    document.getElementById('origin_address').value = address;
                } else {
                    document.getElementById('destinationCoords').innerHTML = `${lat.toFixed(6)}, ${lng.toFixed(6)}<br><small class="text-muted">${address}</small>`;
                    document.getElementById('destination_address').value = address;
                }
            } else {
                console.log('No address found for coordinates.');
                const fallbackAddress = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                if (type === 'origin') {
                    document.getElementById('origin_address').value = fallbackAddress;
                } else {
                    document.getElementById('destination_address').value = fallbackAddress;
                }
            }
        } catch (error) {
            console.error('Reverse geocoding failed:', error);
            showNotification('Could not find address.', 'error');
        }
    }
    
    // Calculate route using OpenRouteService (GET method)
    async function calculateRoute() {
        if (!originMarker || !destinationMarker) {
            console.log('Missing markers - Origin:', originMarker, 'Destination:', destinationMarker);
            return;
        }
        
        const originLat = document.getElementById('origin_lat').value;
        const originLng = document.getElementById('origin_lng').value;
        const destLat = document.getElementById('destination_lat').value;
        const destLng = document.getElementById('destination_lng').value;
        
        console.log('Route calculation - Origin:', originLng, originLat, 'Destination:', destLng, destLat);
        
        if (!originLat || !originLng || !destLat || !destLng) {
            console.log('Missing coordinates');
            autoEstimateDistanceTime();
            return;
        }
        
        try {
            // Use GET method with query parameters as you specified
            const url = `https://api.openrouteservice.org/v2/directions/driving-car?api_key=${ORS_API_KEY}&start=${originLng},${originLat}&end=${destLng},${destLat}&format=geojson`;
            
            console.log('API URL:', url);
            showNotification('Calculating route...', 'success');
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });
            
            console.log('API Response status:', response.status);
            
            if (!response.ok) {
                const errorText = await response.text();
                console.log('API Error response:', errorText);
                throw new Error(`HTTP error! status: ${response.status} - ${errorText}`);
            }
            
            const data = await response.json();
            console.log('API Response data:', data);
            
            if (data.features && data.features.length > 0) {
                const route = data.features[0];
                const coordinates = route.geometry.coordinates;
                const properties = route.properties.segments[0];
                
                console.log('Route coordinates count:', coordinates.length);
                console.log('First few coordinates:', coordinates.slice(0, 3));
                
                // Remove existing route line
                if (routeLine) {
                    console.log('Removing existing route line');
                    map.removeLayer(routeLine);
                }
                
                // Draw route using L.geoJSON (same as working passenger.js)
                console.log('Drawing route using L.geoJSON method...');
                console.log('Route geometry:', route.geometry);
                
                routeLine = L.geoJSON(route, {
                    style: {
                        color: '#ff0000',  // Red color for visibility
                        weight: 8,
                        opacity: 1.0
                    }
                }).addTo(map);
                
                console.log('Route line added to map using geoJSON:', routeLine);
                console.log('Route line bounds:', routeLine.getBounds());
                
                // Fit map to show entire route
                map.fitBounds(routeLine.getBounds(), { 
                    padding: [20, 20],
                    maxZoom: 15 
                });
                
                console.log('Map fitted to route bounds');
                
                // Update distance and time fields with precise OpenRouteService data
                const distanceKm = (properties.distance / 1000).toFixed(2);
                const timeMinutes = Math.round(properties.duration / 60);
                
                console.log('Route stats - Distance:', distanceKm, 'km, Time:', timeMinutes, 'min');
                
                distanceInput.value = distanceKm;
                timeInput.value = timeMinutes;
                
                // Update route name if empty
                const routeNameInput = document.getElementById('route_name');
                if (!routeNameInput.value) {
                    routeNameInput.value = `Route ${distanceKm}km - ${timeMinutes}min`;
                }
                
                updatePreview();
                
                // Show detailed success message
                showNotification(`Route calculated: ${distanceKm}km, ${timeMinutes} minutes (via OpenRouteService)`, 'success');
            } else {
                console.log('No route features in response');
                throw new Error('No route found in response');
            }
        } catch (error) {
            console.error('Route calculation failed:', error);
            
            // Fallback to basic estimation if API fails
            console.log('Falling back to basic estimation...');
            autoEstimateDistanceTime();
            
            showNotification(`Route API failed: ${error.message}. Using estimation.`, 'error');
        }
    }
    
    // Auto-estimate distance and time using Haversine formula (fallback/immediate estimation)
    function autoEstimateDistanceTime() {
        let lat1, lng1, lat2, lng2;
        
        const mode = document.querySelector('input[name="location_mode"]:checked').value;
        
        if (mode === 'map') {
            // Get coordinates from map markers
            const originLat = document.getElementById('origin_lat').value;
            const originLng = document.getElementById('origin_lng').value;
            const destLat = document.getElementById('destination_lat').value;
            const destLng = document.getElementById('destination_lng').value;
            
            if (!originLat || !originLng || !destLat || !destLng) return;
            
            lat1 = parseFloat(originLat);
            lng1 = parseFloat(originLng);
            lat2 = parseFloat(destLat);
            lng2 = parseFloat(destLng);
        } else {
            // Get coordinates from dropdown selections
            if (!originSelect.value || !destinationSelect.value) return;
            
            const originOption = originSelect.options[originSelect.selectedIndex];
            const destinationOption = destinationSelect.options[destinationSelect.selectedIndex];
            
            lat1 = parseFloat(originOption.dataset.lat);
            lng1 = parseFloat(originOption.dataset.lng);
            lat2 = parseFloat(destinationOption.dataset.lat);
            lng2 = parseFloat(destinationOption.dataset.lng);
            
            if (!lat1 || !lng1 || !lat2 || !lng2) return;
        }
        
        // Calculate straight-line distance
        const distance = calculateDistance(lat1, lng1, lat2, lng2);
        
        // Estimate road distance (typically 1.2-1.5x straight-line distance)
        const roadDistance = distance * 1.3;
        
        // Estimate travel time (assuming average speed of 40 km/h in Philippines)
        const estimatedTime = Math.round((roadDistance / 40) * 60); // Convert hours to minutes
        
        // Update fields if they're empty or if this is better than current values
        if (!distanceInput.value || parseFloat(distanceInput.value) === 0) {
            distanceInput.value = roadDistance.toFixed(2);
        }
        
        if (!timeInput.value || parseInt(timeInput.value) === 0) {
            timeInput.value = estimatedTime;
        }
        
        // Update route name if empty
        const routeNameInput = document.getElementById('route_name');
        if (!routeNameInput.value) {
            routeNameInput.value = `Route ${roadDistance.toFixed(1)}km - ${estimatedTime}min`;
        }
        
        updatePreview();
        
        // Show info about estimation
        showNotification(`Auto-estimated: ${roadDistance.toFixed(1)}km, ${estimatedTime} minutes`, 'success');
    }
    
    // Show notification
    function showNotification(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const notification = document.createElement('div');
        notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(notification);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }
    
    // Mode switching
    document.getElementById('dropdown_mode').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('dropdown-section').style.display = 'block';
            document.getElementById('map-section').style.display = 'none';
            // Make dropdown fields required
            originSelect.required = true;
            destinationSelect.required = true;
        }
    });
    
    document.getElementById('map_mode').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('dropdown-section').style.display = 'none';
            document.getElementById('map-section').style.display = 'block';
            // Remove required from dropdown fields
            originSelect.required = false;
            destinationSelect.required = false;
            // Initialize map if not already done
            if (!map) {
                setTimeout(initMap, 100); // Small delay to ensure div is visible
            }
        }
    });
    
    // Map control buttons
    document.getElementById('setOriginBtn').addEventListener('click', function() {
        isSettingOrigin = true;
        isSettingDestination = false;
        this.classList.remove('btn-outline-success');
        this.classList.add('btn-success');
        document.getElementById('setDestinationBtn').classList.remove('btn-warning');
        document.getElementById('setDestinationBtn').classList.add('btn-outline-warning');
        showNotification('Click on the map to set origin point', 'success');
    });
    
    document.getElementById('setDestinationBtn').addEventListener('click', function() {
        isSettingDestination = true;
        isSettingOrigin = false;
        this.classList.remove('btn-outline-warning');
        this.classList.add('btn-warning');
        document.getElementById('setOriginBtn').classList.remove('btn-success');
        document.getElementById('setOriginBtn').classList.add('btn-outline-success');
        showNotification('Click on the map to set destination point', 'success');
    });

    // Update preview when form fields change
    function updatePreview() {
        const mode = document.querySelector('input[name="location_mode"]:checked').value;
        let originText = '-', destinationText = '-';
        
        if (mode === 'dropdown') {
            originText = originSelect.options[originSelect.selectedIndex]?.text || '-';
            destinationText = destinationSelect.options[destinationSelect.selectedIndex]?.text || '-';
        } else {
            const originLat = document.getElementById('origin_lat').value;
            const originLng = document.getElementById('origin_lng').value;
            const destLat = document.getElementById('destination_lat').value;
            const destLng = document.getElementById('destination_lng').value;
            
            if (originLat && originLng) {
                originText = `${parseFloat(originLat).toFixed(4)}, ${parseFloat(originLng).toFixed(4)}`;
            }
            if (destLat && destLng) {
                destinationText = `${parseFloat(destLat).toFixed(4)}, ${parseFloat(destLng).toFixed(4)}`;
            }
        }
        
        const distance = distanceInput.value ? distanceInput.value + ' km' : '-';
        const time = timeInput.value ? formatTime(timeInput.value) : '-';
        
        if ((mode === 'dropdown' && originSelect.value && destinationSelect.value) || 
            (mode === 'map' && originMarker && destinationMarker)) {
            document.getElementById('previewRoute').textContent = originText + ' → ' + destinationText;
            document.getElementById('previewDistance').textContent = distance;
            document.getElementById('previewTime').textContent = time;
            routePreview.style.display = 'block';
        } else {
            routePreview.style.display = 'none';
        }
    }
    
    // Format time display
    function formatTime(minutes) {
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        if (hours > 0) {
            return hours + 'h ' + mins + 'm';
        }
        return minutes + ' minutes';
    }
    
    // Calculate distance between two coordinates (Haversine formula)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of Earth in kilometers
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }
    
    // Auto-calculate distance and time (for dropdown mode)
    calculateBtn.addEventListener('click', function() {
        const mode = document.querySelector('input[name="location_mode"]:checked').value;
        
        if (mode === 'dropdown') {
            if (!originSelect.value || !destinationSelect.value) {
                alert('Please select both origin and destination locations first.');
                return;
            }
            
            if (originSelect.value === destinationSelect.value) {
                alert('Origin and destination cannot be the same location.');
                return;
            }
            
            const originOption = originSelect.options[originSelect.selectedIndex];
            const destinationOption = destinationSelect.options[destinationSelect.selectedIndex];
            
            const lat1 = parseFloat(originOption.dataset.lat);
            const lng1 = parseFloat(originOption.dataset.lng);
            const lat2 = parseFloat(destinationOption.dataset.lat);
            const lng2 = parseFloat(destinationOption.dataset.lng);
            
            if (lat1 && lng1 && lat2 && lng2) {
                const distance = calculateDistance(lat1, lng1, lat2, lng2);
                const estimatedTime = Math.round(distance * 1.5); // Rough estimate: 1.5 minutes per km
                
                distanceInput.value = distance.toFixed(2);
                timeInput.value = estimatedTime;
                
                updatePreview();
                
                // Show success message
                const btn = calculateBtn;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check me-1"></i>Calculated!';
                btn.classList.remove('btn-outline-info');
                btn.classList.add('btn-success');
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-info');
                }, 2000);
            } else {
                alert('Location coordinates are missing. Please check the location data.');
            }
        } else {
            alert('Please use the map to set both origin and destination points, or switch to dropdown mode.');
        }
    });
    
    // Prevent same location selection
    function validateLocations() {
        if (originSelect.value && destinationSelect.value && originSelect.value === destinationSelect.value) {
            alert('Origin and destination cannot be the same location. Please select different locations.');
            destinationSelect.value = '';
            updatePreview();
        }
    }
    
    // Event listeners
    originSelect.addEventListener('change', function() {
        validateLocations();
        updatePreview();
        // Auto-estimate if both locations are selected
        if (this.value && destinationSelect.value) {
            setTimeout(() => autoEstimateDistanceTime(), 100);
        }
    });
    
    destinationSelect.addEventListener('change', function() {
        validateLocations();
        updatePreview();
        // Auto-estimate if both locations are selected
        if (this.value && originSelect.value) {
            setTimeout(() => autoEstimateDistanceTime(), 100);
        }
    });
    
    distanceInput.addEventListener('input', updatePreview);
    timeInput.addEventListener('input', updatePreview);
    
    // Form validation before submit
    document.getElementById('createRouteForm').addEventListener('submit', function(e) {
        const mode = document.querySelector('input[name="location_mode"]:checked').value;
        
        if (mode === 'dropdown') {
            if (originSelect.value === destinationSelect.value) {
                e.preventDefault();
                alert('Origin and destination must be different locations.');
                return false;
            }
        } else {
            if (!document.getElementById('origin_lat').value || !document.getElementById('destination_lat').value) {
                e.preventDefault();
                alert('Please set both origin and destination points on the map.');
                return false;
            }
        }
        
        if (!distanceInput.value || parseFloat(distanceInput.value) <= 0) {
            e.preventDefault();
            alert('Distance must be greater than 0.');
            distanceInput.focus();
            return false;
        }
        
        if (!timeInput.value || parseInt(timeInput.value) <= 0) {
            e.preventDefault();
            alert('Estimated time must be greater than 0 minutes.');
            timeInput.focus();
            return false;
        }
    });
});