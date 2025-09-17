
// Initialize map
document.addEventListener('DOMContentLoaded', function () {
    window.map = L.map('ors-map', {
        zoomControl: false,
        scrollWheelZoom: true,
        doubleClickZoom: true,
        boxZoom: true,
        keyboard: true,
        dragging: true,
        touchZoom: true,
        bounceAtZoomLimits: true
    }).setView([15.5833, 121.0000], 10);

    // Use Google Street View
    var street = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        attribution: '© Google Street View'
    });

    street.addTo(window.map);

    // Fallback to OpenStreetMap if Google tiles fail
    street.on('tileerror', function() {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(window.map);
    });

    // Custom bus icon
    var busIcon = L.icon({
        iconUrl: '/assets/bus.png',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });

    // Add drivers to map - this will be populated from the backend
    var drivers = window.driversData || [];

    // Add passenger marker when geolocation is available
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            addOrUpdatePassengerMarker(position.coords.latitude, position.coords.longitude);
        });
    }

    drivers.forEach(function(driver) {
        if (driver.location) {
            var vehicle = driver.vehicles && driver.vehicles[0] ? driver.vehicles[0] : null;
            var speed = driver.location.speed ? driver.location.speed + ' km/h' : 'N/A';
            var lastUpdate = driver.location.updated_at ? new Date(driver.location.updated_at).toLocaleTimeString() : 'N/A';
            
            var popupContent = `
                <div style="min-width:170px; max-width:220px; font-family: inherit; padding: 0.4rem;">
                    
                    <!-- Header -->
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.4rem;">
                        <div style="display:flex; align-items:center; gap:0.3rem; min-width:0;">
                            <div style="width:28px; height:28px; border-radius:50%; background:#2563eb; color:white; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:0.75rem;">
                                ${driver.name.charAt(0)}
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div style="font-weight:600; font-size:0.8rem; color:#1e293b; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                    ${driver.name}
                                </div>
                                <div style="font-size:0.7rem; color:#10b981; font-weight:500;">● Active</div>
                            </div>
                        </div>
                        <div style="font-size:0.75rem; color:#f59e0b; font-weight:500;">⭐ ${driver.rating || 0}</div>
                    </div>

                    <!-- Vehicle Info Row -->
                    <div style="display:flex; flex-wrap:wrap; gap:0.25rem; font-size:0.7rem; margin-bottom:0.4rem; text-align:center;">
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                            <i class="fas fa-car" style="font-size:0.7rem;"></i>
                            <span>${vehicle ? vehicle.plate_number : 'N/A'}</span>
                        </div>
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                            <i class="fas fa-tag" style="font-size:0.7rem;"></i>
                            <span>${vehicle ? vehicle.vehicle_model : 'N/A'}</span>
                        </div>
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                            <i class="fas fa-users" style="font-size:0.7rem;"></i>
                            <span>${vehicle ? vehicle.capacity : 'N/A'}</span>
                        </div>
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                            <i class="fas fa-tachometer-alt" style="font-size:0.7rem;"></i>
                            <span>${speed}</span>
                        </div>
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                            <i class="fas fa-clock" style="font-size:0.7rem;"></i>
                            <span>${driver.distance ? Math.round(driver.distance * 2) + ' min' : 'N/A'}</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display:flex; gap:0.25rem;">
                        <button onclick="reserveSeat(${driver.id})" style="flex:1; background:#2563eb; color:white; border:none; padding:0.35rem; border-radius:6px; font-size:0.7rem; font-weight:500; display:flex; align-items:center; justify-content:center; gap:0.2rem; cursor:pointer;" onmouseover="this.style.background='#1e40af'" onmouseout="this.style.background='#2563eb'">
                            <i class="fas fa-car" style="font-size:0.6rem;"></i> Reserve Seat
                        </button>
                        <button onclick="navigateToDriver(${driver.location.latitude}, ${driver.location.longitude}, '${driver.name}')" style="flex:1; background:#10b981; color:white; border:none; padding:0.35rem; border-radius:6px; font-size:0.7rem; font-weight:500; display:flex; align-items:center; justify-content:center; gap:0.2rem; cursor:pointer;" onmouseover="this.style.background='#059669'" onmouseout="this.style.background='#10b981'">
                            <i class="fas fa-route" style="font-size:0.6rem;"></i> Navigate
                        </button>
                    </div>
                </div>
            `;

            L.marker([driver.location.latitude, driver.location.longitude], { icon: busIcon })
                .addTo(window.map)
                .bindPopup(popupContent, { 
                    closeButton: true, 
                    maxWidth: 220,
                    className: 'driver-popup'
                });
        }
    });
});

function reserveSeat(driverId) {
    var url = (window.routes && window.routes.reservationCreate) ? window.routes.reservationCreate : '/user/reservations/create';
    // Pass driver_id as query param
    window.location.href = url + '?driver_id=' + encodeURIComponent(driverId);
}

// Create a custom passenger marker with avatar
let passengerMarker = null;
function getDiceBearAvatar(name) {
    const seed = encodeURIComponent(name || 'User');
    return `https://api.dicebear.com/7.x/initials/svg?seed=${seed}&backgroundColor=b6e3f4,c0aede,d1d4f9&fontWeight=700`;
}
function getPassengerAvatarUrl() {
    return (window.userAvatarUrl && window.userAvatarUrl.length > 0) ? window.userAvatarUrl : getDiceBearAvatar(window.userName);
}
function createPassengerDivIcon(avatarUrl) {
    const url = avatarUrl && avatarUrl.length > 0 ? avatarUrl : getPassengerAvatarUrl();
    const html = `
        <div style="position: relative; display:inline-flex; align-items:center; justify-content:center;">
            <div style="width:38px; height:38px; border-radius:50%; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.2); border:2px solid #2563eb; background:#fff;">
                <img src="${url}" alt="${window.userName || 'You'}" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="position:absolute; bottom:-8px; left:50%; transform:translateX(-50%); width:12px; height:12px; background:#2563eb; clip-path: polygon(50% 100%, 0 0, 100% 0);"></div>
        </div>
    `;
    return L.divIcon({
        className: 'passenger-div-icon',
        html: html,
        iconSize: [38, 46],
        iconAnchor: [19, 46],
        popupAnchor: [0, -46]
    });
}

function addOrUpdatePassengerMarker(lat, lng) {
    const icon = createPassengerDivIcon(getPassengerAvatarUrl());
    if (passengerMarker) {
        passengerMarker.setLatLng([lat, lng]);
    } else {
        passengerMarker = L.marker([lat, lng], { icon }).addTo(window.map).bindPopup(window.userName || 'You');
    }
}

// Map control functions
function centerOnUser() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            if (window.map) {
                window.map.setView([position.coords.latitude, position.coords.longitude], 15);
                addOrUpdatePassengerMarker(position.coords.latitude, position.coords.longitude);
            }
        });
    }
}

// Get user location and show route to destination
function getUserLocationAndShowRoute(destLat, destLng, isNavigation = false) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;
            
            // Show route between user location and destination
            showRoute(userLat, userLng, destLat, destLng, isNavigation);
        }, function(error) {
            console.error('Error getting user location:', error);
            // Fallback: just show destination marker
            showDestinationMarker(destLat, destLng);
        });
    } else {
        console.error('Geolocation not supported');
        showDestinationMarker(destLat, destLng);
    }
}

// Show route between two points using ORS Directions API
async function showRoute(startLat, startLng, endLat, endLng, isNavigation = false) {
    try {
        // Clear existing route
        clearRoute();

        // Show loading state
        showRouteLoading();

        const url = `${ORS_BASE_URL}/v2/directions/driving-car?api_key=${ORS_API_KEY}&start=${startLng},${startLat}&end=${endLng},${endLat}`;

        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (data.features && data.features.length > 0) {
            const route = data.features[0];
            const properties = route.properties;
            const geometry = route.geometry;
            
            // Draw route on map
            const routeLayer = L.geoJSON(route, {
                style: {
                    color: '#2563eb',
                    weight: 6,
                    opacity: 0.8
                }
            }).addTo(window.map);
            
            // Store route layer for later removal
            window.currentRouteLayer = routeLayer;
            
            // Add markers for start and end points
            addRouteMarkers(startLat, startLng, endLat, endLng);
            
            // Fit map to show entire route
            window.map.fitBounds(routeLayer.getBounds(), { padding: [20, 20] });
            
            // Show route information
            showRouteInfo(properties, isNavigation);
            
            // Hide loading
            hideRouteLoading();
            
        } else {
            throw new Error('No route found');
        }

    } catch (error) {
        console.error('Route API error:', error);
        hideRouteLoading();
        showDestinationMarker(endLat, endLng);

        // Show error message
        showRouteError('Unable to calculate route. Please try again.');
    }
}

// Clear existing route
function clearRoute() {
    if (window.currentRouteLayer) {
        window.map.removeLayer(window.currentRouteLayer);
        window.currentRouteLayer = null;
    }

    // Clear route markers
    if (window.routeMarkers) {
        window.routeMarkers.forEach(marker => {
            window.map.removeLayer(marker);
        });
        window.routeMarkers = [];
    }

    // Hide route info
    hideRouteInfo();
}

// Add markers for route start and end points
function addRouteMarkers(startLat, startLng, endLat, endLng) {
    const startIcon = L.icon({
        iconUrl: '/assets/pin.png',
        iconSize: [24, 24],
        iconAnchor: [12, 24],
        popupAnchor: [0, -24]
    });

    const endIcon = L.icon({
        iconUrl: '/assets/pin.png',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });

    const startMarker = L.marker([startLat, startLng], { icon: startIcon })
        .addTo(window.map)
        .bindPopup('Your Location', { 
            closeButton: true, 
            maxWidth: 150,
            className: 'start-marker-popup'
        });

    const endMarker = L.marker([endLat, endLng], { icon: endIcon })
        .addTo(window.map)
        .bindPopup('Destination', { 
            closeButton: true, 
            maxWidth: 150,
            className: 'end-marker-popup'
        });

    // Store markers for later removal
    if (!window.routeMarkers) window.routeMarkers = [];
    window.routeMarkers.push(startMarker, endMarker);
}

// Show destination marker only (fallback)
function showDestinationMarker(lat, lng) {
    const destinationIcon = L.icon({
        iconUrl: '/assets/pin.png',
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });

    L.marker([lat, lng], { icon: destinationIcon })
        .addTo(window.map)
        .bindPopup('Destination', { 
            closeButton: true, 
            maxWidth: 200,
            className: 'destination-popup'
        });

    window.map.setView([lat, lng], 15);
}

function refreshMap() {
    location.reload();
}

// Show route information panel
function showRouteInfo(properties, isNavigation = false) {
    const routeInfo = document.getElementById('route-info');
    if (!routeInfo) return;

    const summary = properties.summary;
    const segments = properties.segments;

    // Calculate total distance and duration
    const totalDistance = (summary.distance / 1000).toFixed(1); // Convert to km
    const totalDuration = Math.round(summary.duration / 60); // Convert to minutes

    // Get turn-by-turn directions
    const directions = segments[0]?.steps?.map(step => step.instruction) || [];

    routeInfo.innerHTML = `
        <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">${isNavigation ? '🚗 Navigation Active' : '📍 Route to Destination'}</h3>
            <button class="p-2 rounded-lg hover:bg-gray-100 transition-colors" onclick="hideRouteInfo()">
                <i class="fas fa-times text-gray-500"></i>
            </button>
        </div>
        <div class="flex gap-6 p-4 border-b border-gray-200">
            <div class="flex items-center gap-2 text-gray-600">
                <i class="fas fa-road text-blue-500"></i>
                <span class="font-semibold text-gray-900">${totalDistance} km</span>
            </div>
            <div class="flex items-center gap-2 text-gray-600">
                <i class="fas fa-clock text-blue-500"></i>
                <span class="font-semibold text-gray-900">${totalDuration} min</span>
            </div>
        </div>
        <div class="p-4">
            <h4 class="text-base font-semibold text-gray-900 mb-3">Turn-by-turn Directions:</h4>
            <div class="space-y-2">
                ${directions.map((direction, index) => `
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg border-l-4 border-blue-500">
                        <span class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-xs font-semibold flex-shrink-0">${index + 1}</span>
                        <span class="text-sm text-gray-700 leading-relaxed">${direction}</span>
                    </div>
                `).join('')}
            </div>
        </div>
        <div class="flex gap-3 p-4 border-t border-gray-200">
            <button class="flex-1 bg-blue-500 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-600 transition-colors flex items-center justify-center gap-2" onclick="startNavigation()">
                <i class="fas fa-play"></i> Start Navigation
            </button>
            <button class="flex-1 bg-gray-100 text-gray-700 py-3 px-4 rounded-lg font-semibold hover:bg-gray-200 transition-colors flex items-center justify-center gap-2" onclick="clearRoute()">
                <i class="fas fa-times"></i> Clear Route
            </button>
        </div>
    `;

    routeInfo.style.display = 'block';
}

// Hide route information
function hideRouteInfo() {
    const routeInfo = document.getElementById('route-info');
    if (routeInfo) {
        routeInfo.style.display = 'none';
    }
}

// Show route loading state
function showRouteLoading() {
    const routeInfo = document.getElementById('route-info');
    if (!routeInfo) return;

    routeInfo.innerHTML = `
        <div class="text-center py-8 text-gray-500">
            <div class="inline-block w-8 h-8 border-4 border-blue-200 border-t-blue-500 rounded-full animate-spin mb-4"></div>
            <p>Calculating route...</p>
        </div>
    `;
    routeInfo.style.display = 'block';
}

// Hide route loading state
function hideRouteLoading() {
    // Loading state will be replaced by route info
}

// Show route error
function showRouteError(message) {
    const routeInfo = document.getElementById('route-info');
    if (!routeInfo) return;

    routeInfo.innerHTML = `
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
            <p class="mb-4">${message}</p>
            <button class="bg-gray-100 text-gray-700 py-2 px-4 rounded-lg font-medium hover:bg-gray-200 transition-colors" onclick="hideRouteInfo()">OK</button>
        </div>
    `;
    routeInfo.style.display = 'block';
}

// Start navigation (placeholder for future implementation)
function startNavigation() {
    alert('Navigation mode will be implemented soon! 🚗');
}

// Navigate to driver location
function navigateToDriver(driverLat, driverLng, driverName) {
    console.log('Navigating to driver:', driverName, 'at', driverLat, driverLng);

    // Get user's current location and show route to driver
    getUserLocationAndShowRoute(driverLat, driverLng, true);

    // Show route info with driver-specific message
    showDriverRouteInfo(driverName);
}

// Show driver-specific route information
function showDriverRouteInfo(driverName) {
    const routeInfo = document.getElementById('route-info');
    if (!routeInfo) return;

    // Update the route header to show it's for driver navigation
    const routeHeader = routeInfo.querySelector('.route-header h3');
    if (routeHeader) {
        routeHeader.innerHTML = `🚗 Navigate to ${driverName}`;
    }

    // Add driver-specific note
    const routeActions = routeInfo.querySelector('.route-actions');
    if (routeActions) {
        const driverNote = document.createElement('div');
        driverNote.className = 'p-4';
        driverNote.innerHTML = `
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4 text-sm text-blue-800">
                <i class="fas fa-info-circle mr-2"></i>
                This route shows the path from your location to ${driverName}'s current position.
            </div>
        `;
        routeActions.parentNode.insertBefore(driverNote, routeActions);
    }
}

// Action functions
function bookRide() {
    alert('Book ride functionality coming soon!');
}

function viewHistory() {
    alert('View history functionality coming soon!');
}

function bookThisDriver(driverId) {
    // Close the popup
    if (window.map) {
        window.map.closePopup();
    }

    // Show booking confirmation
    alert(`Booking request sent to driver ID: ${driverId}\n\nThis feature will be implemented soon!`);

    // You can add AJAX call here to send booking request
    // fetch('/api/book-driver', {
    //     method: 'POST',
    //     headers: {
    //         'Content-Type': 'application/json',
    //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    //     },
    //     body: JSON.stringify({
    //         driver_id: driverId,
    //         user_id: window.userId
    //     })
    // })
}

// ORS API Configuration
const ORS_API_KEY = '5b3ce3597851110001cf6248072ff120eccd4ca0b913538b80c60cec';
const ORS_BASE_URL = 'https://api.openrouteservice.org';

// Search functionality
let currentFilter = 'all';
let searchTimeout;

// Search input event
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchClear = document.getElementById('searchClear');
    const searchResults = document.getElementById('searchResults');
    const resultsContent = document.getElementById('resultsContent');
    const closeResults = document.getElementById('closeResults');
    const filterBtns = document.querySelectorAll('.filter-btn');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();

            // Show/hide clear button
            if (query.length > 0) {
                searchClear.style.display = 'block';
            } else {
                searchClear.style.display = 'none';
                hideSearchResults();
            }

            // Debounce search (faster for autocomplete)
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (query.length >= 1) {
                    performSearch(query);
                } else {
                    hideSearchResults();
                }
            }, 200);
        });
    }

    // Keyboard navigation for search results
    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            const resultItems = document.querySelectorAll('.result-item');
            const activeItem = document.querySelector('.result-item.active');

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!activeItem) {
                    resultItems[0]?.classList.add('active');
                } else {
                    const nextItem = activeItem.nextElementSibling;
                    if (nextItem) {
                        activeItem.classList.remove('active');
                        nextItem.classList.add('active');
                    }
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (activeItem) {
                    const prevItem = activeItem.previousElementSibling;
                    if (prevItem) {
                        activeItem.classList.remove('active');
                        prevItem.classList.add('active');
                    } else {
                        activeItem.classList.remove('active');
                    }
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (activeItem) {
                    activeItem.click();
                }
            } else if (e.key === 'Escape') {
                hideSearchResults();
                this.blur();
            }
        });
    }

    // Clear search
    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            this.style.display = 'none';
            hideSearchResults();
        });
    }

    // Filter buttons
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('bg-blue-500', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            this.classList.remove('bg-gray-100', 'text-gray-700');
            this.classList.add('bg-blue-500', 'text-white');
            currentFilter = this.dataset.filter;

            // Re-search with current filter
            const query = searchInput.value.trim();
            if (query.length >= 1) {
                performSearch(query);
            }
        });
    });

    // Close results
    if (closeResults) {
        closeResults.addEventListener('click', hideSearchResults);
    }

    // Close search results when clicking outside
    document.addEventListener('click', function(e) {
        if (searchResults && !searchResults.contains(e.target) && !searchInput.contains(e.target)) {
            hideSearchResults();
        }
    });

    // Hamburger menu toggle
    const menuButton = document.getElementById('menuButton');
    const menuDropdown = document.getElementById('menuDropdown');
    if (menuButton && menuDropdown) {
        menuButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            menuDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', function(e) {
            if (!menuDropdown.contains(e.target) && !menuButton.contains(e.target)) {
                menuDropdown.classList.add('hidden');
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                menuDropdown.classList.add('hidden');
            }
        });
    }

    // Bottom navigation
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
});

// Perform search
async function performSearch(query) {
    const results = [];
    const lowerQuery = query.toLowerCase();
    const searchInput = document.getElementById('searchInput');
    const resultsContent = document.getElementById('resultsContent');
    const searchResults = document.getElementById('searchResults');

    // Show loading state
    resultsContent.innerHTML = `
        <div class="text-center py-8 text-gray-500">
            <div class="inline-block w-8 h-8 border-4 border-blue-200 border-t-blue-500 rounded-full animate-spin mb-4"></div>
            <p>Searching for locations...</p>
        </div>
    `;
    searchResults.style.display = 'block';

    // Search for locations using ORS API
    if (currentFilter === 'all' || currentFilter === 'location') {
        try {
            const locations = await searchLocations(query);
            results.push(...locations);
        } catch (error) {
            console.error('Location search error:', error);
        }
    }

    // Search for drivers
    if (currentFilter === 'all' || currentFilter === 'driver') {
        const drivers = window.driversData || [];
        drivers.forEach(driver => {
            if (driver.name.toLowerCase().includes(lowerQuery) || 
                (driver.vehicles && driver.vehicles[0] && 
                 driver.vehicles[0].plate_number.toLowerCase().includes(lowerQuery))) {
                results.push(driver);
            }
        });
    }

    displaySearchResults(results);
}

// Search locations using ORS API (with autocomplete)
async function searchLocations(query) {
    const url = `${ORS_BASE_URL}/geocode/autocomplete?api_key=${ORS_API_KEY}&text=${encodeURIComponent(query)}&size=5&layers=venue,street,locality,region`;

    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        return data.features.map(feature => ({
            id: feature.properties.id || `location_${Math.random()}`,
            name: feature.properties.name || 'Unknown Location',
            address: feature.properties.label || feature.properties.name,
            coordinates: feature.geometry.coordinates,
            type: 'location',
            layer: feature.properties.layer,
            icon: getLocationIcon(feature.properties.layer),
            country: feature.properties.country,
            region: feature.properties.region,
            locality: feature.properties.locality,
            accuracy: feature.properties.accuracy,
            confidence: feature.properties.confidence,
            addendum: feature.properties.addendum
        }));
    } catch (error) {
        console.error('ORS API error:', error);
        return [];
    }
}

// Get appropriate icon for location type
function getLocationIcon(layer) {
    const iconMap = {
        'venue': 'fas fa-building',
        'street': 'fas fa-road',
        'locality': 'fas fa-city',
        'region': 'fas fa-map',
        'country': 'fas fa-globe',
        'neighbourhood': 'fas fa-home',
        'address': 'fas fa-map-marker-alt'
    };
    return iconMap[layer] || 'fas fa-map-marker-alt';
}

// Display search results
function displaySearchResults(results) {
    const resultsContent = document.getElementById('resultsContent');
    const searchResults = document.getElementById('searchResults');

    if (results.length === 0) {
        resultsContent.innerHTML = `
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-search text-4xl mb-4 opacity-50"></i>
                <p>No results found</p>
                <p class="text-sm mt-1">Try searching for something else</p>
            </div>
        `;
    } else {
        resultsContent.innerHTML = results.map(item => {
            if (item.type === 'location') {
                return `
                    <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors" onclick="selectLocation('${item.id}', ${item.coordinates[1]}, ${item.coordinates[0]})">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="${item.icon} text-blue-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-gray-900 truncate">${item.name}</div>
                            <div class="text-sm text-gray-500 truncate">${item.address}</div>
                            ${item.locality ? `<div class="text-xs text-gray-400">${item.locality}, ${item.region || item.country}</div>` : ''}
                        </div>
                        <button class="ml-2 px-3 py-1 bg-blue-500 text-white text-xs rounded-full hover:bg-blue-600 transition-colors" onclick="navigateToLocation('${item.id}', ${item.coordinates[1]}, ${item.coordinates[0]}); event.stopPropagation();">
                            Navigate
                        </button>
                    </div>
                `;
            } else {
                return `
                    <div class="flex items-center p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors" onclick="selectDriver(${item.id})">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-green-500"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-gray-900 truncate">${item.name}</div>
                            <div class="text-sm text-gray-500 truncate">${item.vehicles && item.vehicles[0] ? item.vehicles[0].plate_number : 'Driver'}</div>
                        </div>
                        <button class="ml-2 px-3 py-1 bg-green-500 text-white text-xs rounded-full hover:bg-green-600 transition-colors" onclick="bookThisDriver(${item.id}); event.stopPropagation();">
                            Book
                        </button>
                    </div>
                `;
            }
        }).join('');
    }

    searchResults.style.display = 'block';
}

// Hide search results
function hideSearchResults() {
    const searchResults = document.getElementById('searchResults');
    if (searchResults) {
        searchResults.style.display = 'none';
    }
}

// Search result actions
function selectLocation(locationId, lat, lng) {
    console.log('Selected location:', locationId, 'at', lat, lng);
    hideSearchResults();

    // Center map on selected location
    if (window.map) {
        window.map.setView([lat, lng], 15);

        // Add a marker for the selected location
        const locationIcon = L.icon({
            iconUrl: '/assets/pin.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        L.marker([lat, lng], { icon: locationIcon })
            .addTo(window.map)
            .bindPopup('Selected Destination', { 
                closeButton: true, 
                maxWidth: 200,
                className: 'location-popup'
            });
    }

    // Get user's current location and show route
    getUserLocationAndShowRoute(lat, lng);
}

function navigateToLocation(locationId, lat, lng) {
    console.log('Navigate to location:', locationId, 'at', lat, lng);
    hideSearchResults();

    // Get user's current location and show route
    getUserLocationAndShowRoute(lat, lng, true);
}

function selectDriver(driverId) {
    console.log('Selected driver:', driverId);
    hideSearchResults();
    // Add driver selection logic here
}
