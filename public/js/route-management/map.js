(function () {
    // Leaflet map + optional Google Street View
    let lMap;
    let lRouteLayer;
    let lOriginMarker;
    let lDestinationMarker;
    let isLeafletInitialized = false;
    let gStreet; // optional Street View panorama
    let settingMode = null; // 'origin' | 'destination' | null
    let routeLayer = null; // To hold the route GeoJSON layer
    let alternativeRoutes = []; // To store all calculated routes
    let currentRouteIndex = 0; // To track the currently displayed route
    let activeSearchInput = null; // 'origin' or 'destination'
    let searchPopover = null;

    function initMap() {
        const mapEl = document.getElementById('routeMap');
        if (!mapEl) return;
        
        // --- EDIT MODE CHECK ---
        console.log("Initializing map for Edit Mode...");
        const originLat = parseFloat(mapEl.getAttribute('data-origin-lat'));
        const originLng = parseFloat(mapEl.getAttribute('data-origin-lng'));
        const destLat = parseFloat(mapEl.getAttribute('data-destination-lat'));
        const destLng = parseFloat(mapEl.getAttribute('data-destination-lng'));
        
        console.log({originLat, originLng, destLat, destLng});

        const isEditMode = !isNaN(originLat) && !isNaN(originLng) && !isNaN(destLat) && !isNaN(destLng);
        console.log("Is Edit Mode?", isEditMode);

        if (isLeafletInitialized) {
            setTimeout(() => lMap.invalidateSize(), 50);
            return;
        }

        const center = [15.4872, 120.9667]; // Coordinates centered between Cabanatuan and San Jose City
        lMap = L.map(mapEl).setView(center, 9);
        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            attribution: '\u00A9 Google'
        }).addTo(lMap);
    

        lMap.on('click', onLeafletClick);
        isLeafletInitialized = true;

        // Optional Street View init (only if Google API is loaded and SV div exists)
        if (svEl && typeof google !== 'undefined' && google.maps) {
            gStreet = new google.maps.StreetViewPanorama(svEl, {
                position: { lat: center[0], lng: center[1] },
                pov: { heading: 34, pitch: 10 },
                visible: false,
            });
        } else {
            gStreet = null;
        }

        // If in edit mode, place the initial markers and calculate the route
        if (isEditMode) {
            updateOrigin(originLat, originLng);
            updateDestination(destLat, destLng);
            
            // Set the markers on the map
            lOriginMarker = L.marker([originLat, originLng], { draggable: true }).addTo(lMap);
            lDestinationMarker = L.marker([destLat, destLng], { draggable: true }).addTo(lMap);

            // Add dragend event listeners
            lOriginMarker.on('dragend', () => {
                const pos = lOriginMarker.getLatLng();
                updateOrigin(Number(pos.lat.toFixed(6)), Number(pos.lng.toFixed(6)));
            });
            lDestinationMarker.on('dragend', () => {
                const pos = lDestinationMarker.getLatLng();
                updateDestination(Number(pos.lat.toFixed(6)), Number(pos.lng.toFixed(6)));
            });
            
            // Initial route calculation
            setTimeout(() => computeRoute(), 500); // Small delay for map to settle
        }
    }

    function getOrsConfig() {
        const el = document.getElementById('routeMap') || document.getElementById('map');
        return {
            key: el?.getAttribute('data-ors-key') || '',
            base: (el?.getAttribute('data-ors-base') || 'https://api.openrouteservice.org').replace(/\/$/, ''),
        };
    }

    async function reverseGeocodeLabel(lat, lng) {
        try {
            const resp = await fetch('/routes/reverse-geocode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ lat: lat, lng: lng })
            });
            if (!resp.ok) return null;
            const json = await resp.json();
            return json.success ? json.data.label : null;
        } catch (e) {
            console.error('Reverse geocode fetch failed:', e);
            return null;
        }
    }

    function onLeafletClick(e) {
        if (!settingMode) return;
        const lat = Number(e.latlng.lat.toFixed(6));
        const lng = Number(e.latlng.lng.toFixed(6));

        if (settingMode === 'origin') {
            if (lOriginMarker) lMap.removeLayer(lOriginMarker);
            lOriginMarker = L.marker([lat, lng], { draggable: true }).addTo(lMap);
            updateOrigin(lat, lng);
            lOriginMarker.on('dragend', () => {
                const pos = lOriginMarker.getLatLng();
                updateOrigin(Number(pos.lat.toFixed(6)), Number(pos.lng.toFixed(6)));
                computeRoute();
            });
        } else if (settingMode === 'destination') {
            if (lDestinationMarker) lMap.removeLayer(lDestinationMarker);
            lDestinationMarker = L.marker([lat, lng], { draggable: true }).addTo(lMap);
            updateDestination(lat, lng);
            lDestinationMarker.on('dragend', () => {
                const pos = lDestinationMarker.getLatLng();
                updateDestination(Number(pos.lat.toFixed(6)), Number(pos.lng.toFixed(6)));
                computeRoute();
            });
        }

        computeRoute();
    }

    function updateOrigin(lat, lng) {
        console.log('=== UPDATE ORIGIN ===', lat, lng);
        const latEl = document.getElementById('origin_lat');
        const lngEl = document.getElementById('origin_lng');
        const originText = document.getElementById('origin_search');
        const originAddrHidden = document.getElementById('origin_address');
        if (latEl) latEl.value = lat.toFixed(6);
        if (lngEl) lngEl.value = lng.toFixed(6);
        // Default display to coords immediately
        if (originText) originText.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        // Try to reverse geocode to a nice label
        reverseGeocodeLabel(lat.toFixed(6), lng.toFixed(6)).then((label) => {
            if (label && originText) originText.value = label;
            if (originAddrHidden) originAddrHidden.value = label || '';
        });
        
        // Auto-compute route if both markers exist
        if (lOriginMarker && lDestinationMarker) {
            console.log('Both markers exist, computing route...');
            computeRoute();
        }
    }

    function updateDestination(lat, lng) {
        console.log('=== UPDATE DESTINATION ===', lat, lng);
        const latEl = document.getElementById('destination_lat');
        const lngEl = document.getElementById('destination_lng');
        const destinationText = document.getElementById('destination_search');
        const destinationAddrHidden = document.getElementById('destination_address');
        if (latEl) latEl.value = lat.toFixed(6);
        if (lngEl) lngEl.value = lng.toFixed(6);
        if (destinationText) destinationText.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        reverseGeocodeLabel(lat.toFixed(6), lng.toFixed(6)).then((label) => {
            if (label && destinationText) destinationText.value = label;
            if (destinationAddrHidden) destinationAddrHidden.value = label || '';
        });
        
        // Auto-compute route if both markers exist
        if (lOriginMarker && lDestinationMarker) {
            console.log('Both markers exist, computing route...');
            computeRoute();
        }
    }

    async function computeRoute() {
        console.log('=== COMPUTE ROUTE DEBUG ===');
        const oText = document.getElementById('origin');
        const dText = document.getElementById('destination');
        const distEl = document.getElementById('distance');
        const durEl = document.getElementById('duration');

        const hiddenOriginLat = document.getElementById('origin_lat');
        const hiddenOriginLng = document.getElementById('origin_lng');
        const hiddenDestLat = document.getElementById('destination_lat');
        const hiddenDestLng = document.getElementById('destination_lng');
        const hiddenDistance = document.getElementById('distance_km');

        console.log('Origin marker:', lOriginMarker ? 'exists' : 'missing');
        console.log('Destination marker:', lDestinationMarker ? 'exists' : 'missing');
        console.log('Distance element:', distEl ? 'found' : 'missing');
        console.log('Duration element:', durEl ? 'found' : 'missing');

        if (!lOriginMarker || !lDestinationMarker) {
            console.log('Cannot compute route: missing markers');
            // Clear fields if markers are missing
            if (distEl) distEl.value = '';
            if (hiddenDistance) hiddenDistance.value = '';
            clearRoute(); // Clear route if markers are missing
            return;
        }

        // Show loading state and change button text
        const calcButton = document.getElementById('previewRouteBtn');
        const originalButtonText = calcButton.innerHTML;
        calcButton.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Calculating...`;
        calcButton.disabled = true;

        try {
            const origin = lOriginMarker.getLatLng();
            const destination = lDestinationMarker.getLatLng();

            const originLat = lOriginMarker.getLatLng().lat;
            const originLng = lOriginMarker.getLatLng().lng;
            const destinationLat = lDestinationMarker.getLatLng().lat;
            const destinationLng = lDestinationMarker.getLatLng().lng;

            // Get route preference
            const preference = document.getElementById('routePreference')?.value || 'fastest';

            console.log('Origin coordinates:', { lat: originLat, lng: originLng });
            console.log('Destination coordinates:', { lat: destinationLat, lng: destinationLng });
            console.log('Route preference:', preference);

            const payload = {
                origin_lat: originLat,
                origin_lng: originLng,
                destination_lat: destinationLat,
                destination_lng: destinationLng,
                preference: preference // Add preference to payload
            };
            
            console.log('Sending payload:', payload);
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }
            
            console.log('Making fetch request to /routes/compute-between');
            console.log('Request payload:', payload);
            console.log('CSRF Token:', csrfToken.getAttribute('content'));
            
            const resp = await fetch('/routes/compute-between', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            
            console.log('Response received:');
            console.log('- Status:', resp.status);
            console.log('- Status Text:', resp.statusText);
            console.log('- Headers:', [...resp.headers.entries()]);
            console.log('- URL:', resp.url);
            console.log('- Type:', resp.type);
            console.log('- Redirected:', resp.redirected);
            
            const responseText = await resp.text();
            console.log('Raw response body:', responseText);
            
            if (!resp.ok) {
                let errorData;
                try {
                    errorData = JSON.parse(responseText);
                } catch (e) {
                    errorData = { raw: responseText };
                }
                console.error('Backend compute request failed:', resp.status, errorData);
                throw new Error(`Backend compute failed: ${resp.status}`);
            }
            
            const data = JSON.parse(responseText);
            console.log('Parsed response data:', data);

            if (data.success && data.data && data.data.routes && data.data.routes.length > 0) {
                alternativeRoutes = data.data.routes;
                currentRouteIndex = 0;
                displayRoute(currentRouteIndex);
                updateCyclerUI();
                console.log(`Successfully fetched ${alternativeRoutes.length} alternative routes.`);
            } else {
                console.error('Backend returned unsuccessful response or no routes:', data);
                alert(data.message || 'Could not find a route. Try adjusting the points.');
                clearAllRouteData();
            }
        } catch (error) {
            console.error('Error in computeRoute:', error);
            // Clear loading state on error
            if (distEl) distEl.value = 'Error';
            clearAllRouteData(); // Clear route on error
        } finally {
            // Restore button
            calcButton.innerHTML = originalButtonText;
            calcButton.disabled = false;
        }
    }

    /**
     * Wipes all route data from state and UI.
     */
    function clearAllRouteData() {
        clearRoute();
        alternativeRoutes = [];
        currentRouteIndex = 0;
        updateCyclerUI();
    }

    /**
     * Clears the existing route line and instructions.
     */
    function clearRoute() {
        if (lRouteLayer && lMap.hasLayer(lRouteLayer)) {
            lMap.removeLayer(lRouteLayer);
        }
        lRouteLayer = null;
        
        const instructionsCard = document.getElementById('routeInstructionsCard');
        const instructionsList = document.getElementById('routeInstructionsList');
        if (instructionsList) instructionsList.innerHTML = '';
        if (instructionsCard) instructionsCard.classList.add('d-none');
    }

    /**
     * Displays a specific route from the alternatives array.
     * @param {number} index - The index of the route to display.
     */
    function displayRoute(index) {
        if (!alternativeRoutes[index]) {
            console.error(`Route at index ${index} not found.`);
            return;
        }

        const route = alternativeRoutes[index];
        
        // Update UI fields (with null checks for robustness)
        const distanceEl = document.getElementById('distance');
        
        if (distanceEl) distanceEl.value = route.distance_km ?? 'N/A';
        
        // Update hidden fields for form submission
        const hiddenDistanceEl = document.getElementById('distance_km');

        if (hiddenDistanceEl) hiddenDistanceEl.value = route.distance_km || '';

        if (route.geometry) {
            drawRoute(route.geometry);
        }
        if (route.instructions) {
            displayInstructions(route.instructions);
        }
        
        // Show save button
        document.getElementById('saveRouteBtn').classList.remove('d-none');
    }

    /**
     * Updates the cycler button UI based on current state.
     */
    function updateCyclerUI() {
        const cycler = document.getElementById('routeCycler');
        const indicator = document.getElementById('routeCyclerIndicator');
        const prevBtn = document.getElementById('prevRouteBtn');
        const nextBtn = document.getElementById('nextRouteBtn');
        
        if (!cycler || !indicator || !prevBtn || !nextBtn) return;

        if (alternativeRoutes.length > 0) {
            cycler.classList.remove('d-none');
            indicator.textContent = `${currentRouteIndex + 1} / ${alternativeRoutes.length}`;
            prevBtn.disabled = currentRouteIndex === 0;
            nextBtn.disabled = currentRouteIndex >= alternativeRoutes.length - 1;
        } else {
            cycler.classList.add('d-none');
        }
    }

    /**
     * Draws the route geometry on the map.
     * @param {object} geometry - The GeoJSON geometry object.
     */
    function drawRoute(geometry) {
        clearRoute(); // Clear previous route first

        lRouteLayer = L.geoJSON(geometry, {
            style: {
                color: '#2563eb', // A nice blue color
                weight: 6,
                opacity: 0.85
            }
        }).addTo(lMap);

        // Fit map to the route bounds
        lMap.fitBounds(lRouteLayer.getBounds());
    }

    /**
     * Displays turn-by-turn instructions in the UI.
     * @param {string[]} instructions - An array of instruction strings.
     */
    function displayInstructions(instructions) {
        const instructionsCard = document.getElementById('routeInstructionsCard');
        const instructionsList = document.getElementById('routeInstructionsList');

        if (!instructionsList || !instructionsCard) return;

        instructionsList.innerHTML = ''; // Clear previous instructions

        if (instructions.length > 0) {
            instructions.forEach(instr => {
                const li = document.createElement('li');
                li.className = 'list-group-item py-2 px-3 small';
                li.textContent = instr;
                instructionsList.appendChild(li);
            });
            instructionsCard.classList.remove('d-none');
        } else {
            instructionsCard.classList.add('d-none');
        }
    }

    function toggleMode(isMapMode) {
        const dropdownSection = document.getElementById('dropdown-section');
        const mapSection = document.getElementById('map-section');
        if (!dropdownSection || !mapSection) return;

        if (isMapMode) {
            dropdownSection.style.display = 'none';
            mapSection.style.display = '';
            initMap();
        } else {
            mapSection.style.display = 'none';
            dropdownSection.style.display = '';
        }
    }

    function setupEventHandlers() {
        const setOriginBtn = document.getElementById('setOrigin') || document.getElementById('setOriginBtn');
        const setDestinationBtn = document.getElementById('setDestination') || document.getElementById('setDestinationBtn');
        const toggleStreetViewBtn = document.getElementById('toggleStreetView');
        const previewBtn = document.getElementById('previewRouteBtn');
        const saveBtn = document.getElementById('saveRouteBtn');
        const createRouteModal = document.getElementById('createRouteModal');
        const preferenceSelect = document.getElementById('routePreference');
        const prevRouteBtn = document.getElementById('prevRouteBtn');
        const nextRouteBtn = document.getElementById('nextRouteBtn');
        const recalculateBtn = document.getElementById('recalculateBtn');

        // Street View toggle (uses Google only if loaded)
        if (toggleStreetViewBtn) {
            toggleStreetViewBtn.addEventListener('click', function () {
                const mapEl = document.getElementById('routeMap') || document.getElementById('map');
                const svEl = document.getElementById('routeStreetView') || document.getElementById('streetview');
                if (!mapEl || !svEl) return;
                if (typeof google === 'undefined' || !google.maps) {
                    // No Google key, ignore toggle
                    return;
                }
                const showingSV = svEl.style.display !== 'none';
                if (showingSV) {
                    svEl.style.display = 'none';
                    mapEl.style.display = '';
                    if (gStreet) gStreet.setVisible(false);
                } else {
                    svEl.style.display = '';
                    mapEl.style.display = 'none';
                    if (gStreet) {
                        // Prefer origin marker position if available
                        const pos = lOriginMarker ? lOriginMarker.getLatLng() : lMap.getCenter();
                        gStreet.setPosition({ lat: pos.lat, lng: pos.lng });
                        gStreet.setVisible(true);
                    }
                }
            });
        }

        if (setOriginBtn) {
            setOriginBtn.addEventListener('click', function () {
                initMap();
                settingMode = 'origin';
                setOriginBtn.classList.add('active');
                if (setDestinationBtn) setDestinationBtn.classList.remove('active');
            });
        }

        if (setDestinationBtn) {
            setDestinationBtn.addEventListener('click', function () {
                initMap();
                settingMode = 'destination';
                setDestinationBtn.classList.add('active');
                if (setOriginBtn) setOriginBtn.classList.remove('active');
            });
        }

        if (createRouteModal) {
            // Always initialize when modal is shown to ensure rendering
            createRouteModal.addEventListener('shown.bs.modal', function () {
                initMap();
                setTimeout(() => lMap && lMap.invalidateSize(), 50);
            });
        }

        if (preferenceSelect) {
            preferenceSelect.addEventListener('change', () => {
                console.log('Route preference changed, re-computing route...');
                computeRoute();
            });
        }

        if(previewBtn) {
            previewBtn.addEventListener('click', function () {
                const nameInput = document.getElementById('route_name');
                const originText = document.getElementById('origin');
                const destText = document.getElementById('destination');
                const distEl = document.getElementById('distance');
                const durEl = document.getElementById('duration');

                const hiddenDistance = document.getElementById('distance_km');
                const hiddenMinutes = document.getElementById('estimated_time_min');

                const errors = [];
                if (!nameInput || !nameInput.value.trim()) errors.push('Route name is required.');
                if (!lOriginMarker) errors.push('Please set the origin on the map.');
                if (!lDestinationMarker) errors.push('Please set the destination on the map.');
                if (!hiddenDistance || !hiddenDistance.value) errors.push('Distance not computed yet.');
                if (!hiddenMinutes || !hiddenMinutes.value) errors.push('Estimated time not computed yet.');

                if (errors.length) {
                    alert(errors.join('\n'));
                    return;
                }

                const previewCard = document.getElementById('routePreview');
                const confirmSection = document.getElementById('confirmSection');
                const previewRouteName = document.getElementById('previewRouteName');
                const previewOrigin = document.getElementById('previewOrigin');
                const previewDestination = document.getElementById('previewDestination');
                const previewDistance = document.getElementById('previewDistance');
                const previewDuration = document.getElementById('previewDuration');

                if (previewRouteName) previewRouteName.textContent = nameInput.value.trim();
                if (previewOrigin) previewOrigin.textContent = originText?.value || '';
                if (previewDestination) previewDestination.textContent = destText?.value || '';
                if (previewDistance) previewDistance.textContent = (hiddenDistance?.value || distEl?.value || '-');
                if (previewDuration) previewDuration.textContent = (hiddenMinutes?.value || durEl?.value || '-');

                if (previewCard) previewCard.classList.remove('d-none');
                if (confirmSection) confirmSection.classList.remove('d-none');

                // Toggle buttons
                if (saveBtn) saveBtn.classList.remove('d-none');
                previewBtn.classList.add('d-none');

                // Optionally stop further map clicks from changing markers unintentionally
                settingMode = null;

                // Scroll preview into view
                previewCard?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }

        if (prevRouteBtn) {
            prevRouteBtn.addEventListener('click', () => {
                if (currentRouteIndex > 0) {
                    currentRouteIndex--;
                    displayRoute(currentRouteIndex);
                    updateCyclerUI();
                }
            });
        }

        if (nextRouteBtn) {
            nextRouteBtn.addEventListener('click', () => {
                if (currentRouteIndex < alternativeRoutes.length - 1) {
                    currentRouteIndex++;
                    displayRoute(currentRouteIndex);
                    updateCyclerUI();
                }
            });
        }

        // --- ULTRA MODE GEOCODING ---
        const originSearchInput = document.getElementById('origin_search');
        const destinationSearchInput = document.getElementById('destination_search');

        const setupSearchInput = (input) => {
            input.addEventListener('focus', () => {
                activeSearchInput = input.id.includes('origin') ? 'origin' : 'destination';
                createSearchPopover(input);
            });
            input.addEventListener('keyup', () => {
                performSearch(input.value);
            });
        };

        if (originSearchInput) setupSearchInput(originSearchInput);
        if (destinationSearchInput) setupSearchInput(destinationSearchInput);

        // Logic for Recalculate button on Edit page
        if (recalculateBtn) {
            recalculateBtn.addEventListener('click', computeRoute);
        }
    }
    
    async function performSearch(query) {
        if (query.length < 3) {
            updatePopoverContent('<div class="p-2 text-muted">Enter at least 3 characters...</div>');
            return;
        }
        updatePopoverContent('<div class="p-2"><span class="spinner-border spinner-border-sm"></span> Searching...</div>');

        try {
            const response = await fetch(`/routes/geocode-search?text=${encodeURIComponent(query)}`);
            const data = await response.json();
            displayGeocodeResults(data.data || []);
        } catch (error) {
            console.error('Geocode search error:', error);
            updatePopoverContent('<div class="p-2 text-danger">Search failed.</div>');
        }
    }

    function createSearchPopover(targetElement) {
        if (searchPopover) {
            searchPopover.destroy();
        }
        searchPopover = new bootstrap.Popover(targetElement, {
            content: '<div class="p-2 text-muted">Start typing to search...</div>',
            html: true,
            placement: 'bottom',
            trigger: 'manual',
        });
        searchPopover.show();
    }
    
    function updatePopoverContent(htmlContent) {
        if (searchPopover) {
            searchPopover.setContent({
                '.popover-body': htmlContent
            });
        }
    }

    function displayGeocodeResults(features) {
        if (!searchPopover) return;
        
        const resultsContainer = document.createElement('div');
        resultsContainer.className = 'list-group list-group-flush';

        if (features.length === 0) {
            resultsContainer.innerHTML = `<div class="list-group-item">No results found.</div>`;
            updatePopoverContent(resultsContainer.outerHTML);
            return;
        }

        features.forEach(feature => {
            const props = feature.properties;
            
            // ULTRA MODE: Intelligent address formatting
            const barangay = props.neighbourhood;
            const city = props.locality || (props.layer === 'locality' ? props.name : null);
            const province = props.county || (props.layer === 'county' ? props.name : null);
            const country = props.country;

            // Build the address string, gracefully handling missing parts
            let mainLabel = props.name;
            let subLabelParts = [];

            if (barangay && barangay.toLowerCase() !== city?.toLowerCase()) {
                subLabelParts.push(barangay);
            }
            if (city) {
                mainLabel = city; // The main label should be the city name
                if (barangay && barangay.toLowerCase() !== city.toLowerCase()) {
                    mainLabel = `${barangay}, ${city}`;
                }
            }
            subLabelParts.push(province, country);
            
            const finalMainLabel = mainLabel;
            const finalSubLabel = subLabelParts.filter(Boolean).join(', ');

            const a = document.createElement('a');
            a.href = '#';
            a.className = 'list-group-item list-group-item-action list-group-item-sm py-2';
            a.innerHTML = `<strong class="d-block">${finalMainLabel}</strong><small class="text-muted">${finalSubLabel}</small>`;
            a.onclick = (e) => {
                e.preventDefault();
                const [lng, lat] = feature.geometry.coordinates;
                // Use the most complete text available for the input field
                const fullAddressForInput = [barangay, city, province, country].filter(Boolean).join(', ');

                if (activeSearchInput === 'origin') {
                    document.getElementById('origin_search').value = fullAddressForInput;
                    updateOrigin(lat, lng);
                } else {
                    document.getElementById('destination_search').value = fullAddressForInput;
                    updateDestination(lat, lng);
                }
                searchPopover.destroy();
                searchPopover = null;
            };
            resultsContainer.appendChild(a);
        });
        
        updatePopoverContent(resultsContainer.outerHTML);
    }

    // Add form submission debugging
    document.addEventListener('DOMContentLoaded', function() {
        setupEventHandlers();
        
        const form = document.getElementById('createRouteForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('=== FORM SUBMISSION DEBUG ===');
                console.log('Form action:', form.action);
                console.log('Form method:', form.method);
                
                const formData = new FormData(form);
                console.log('Form data:');
                for (let [key, value] of formData.entries()) {
                    console.log(`  ${key}: ${value}`);
                }
                
                // Check if all required fields are filled
                const requiredFields = ['name', 'origin_lat', 'origin_lng', 'destination_lat', 'destination_lng', 'distance_km'];
                const missingFields = [];
                
                requiredFields.forEach(field => {
                    const value = formData.get(field);
                    if (!value || value.trim() === '') {
                        missingFields.push(field);
                    }
                });
                
                if (missingFields.length > 0) {
                    console.error('Missing required fields:', missingFields);
                    e.preventDefault();
                    alert('Please fill in all required fields: ' + missingFields.join(', '));
                    return false;
                }
                
                console.log('Form validation passed, submitting...');
                console.log('=== END FORM SUBMISSION DEBUG ===');
            });
        }
    });
})();


