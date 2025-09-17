<div class="row">
  <div class="col-md-12">
    <div class="card mb-3 shadow-lg border-0 rounded-3 overflow-hidden">
      <!-- Map Header with Controls -->
      <div class="card-header map-header py-3 px-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
          <!-- Title Section -->
          <div class="map-title d-flex align-items-center">
            <div class="me-3 d-flex align-items-center justify-content-center rounded-3  bg-primary bg-opacity-20" style="width:40px; height:40px;">
            <i class="bi bi-geo-alt me-1 text-white fs-4"></i>
            </div>
          <div>
              <div class="h5 mb-0 fw-bold text-white">Live Driver Map</div>
              <small class="text-white-75">
                @if(auth()->check() && auth()->user()->user_type === 'operator')
                  Your assigned drivers
                @else
                  All active drivers
                @endif
              </small>
            </div>
          </div>

          <!-- Map Controls -->
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Driver Count Badge -->
            <div class="badge  bg-opacity-20 text-white px-3 py-2">
              <i class="bi bi-bus-front me-1"></i>
              <span id="driver-count">{{ count($drivers ?? []) }}</span> drivers
            </div>
            
            <!-- Refresh Button -->
            <button class="btn btn-outline-light btn-sm" id="refresh-map" title="Refresh Map">
              <i class="bi bi-arrow-clockwise"></i>
            </button>
          </div>
        </div>


      </div>

      <!-- Map Container -->
      <div class="card-body p-0" style="background: #f9fbfd; position: relative; overflow: visible;">
        <!-- Unified Search & Filter Container - Top Center -->
        <div class="map-controls-overlay">
          <div class="map-controls-container">
            <!-- Search Bar -->
            <div class="search-section">
              <div class="input-group">
                <span class="input-group-text bg-white border-0">
                  <i class="bi bi-search text-primary"></i>
                </span>
                <input type="text" id="map-search-input" class="form-control border-0 shadow-sm" placeholder="Search drivers, operators...">
                <button class="btn btn-outline-secondary border-0" id="map-clear" style="display:none;">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <div id="map-search-results" class="list-group position-absolute w-100 shadow-lg mt-1" style="z-index: 1000; max-height: 250px; overflow-y: auto; display: none; border-radius: 8px;"></div>
            </div>

            <!-- Filter Toggle Button -->
            <div class="filter-section">
              <button class="filter-toggle-btn" id="filter-toggle" title="Toggle Filters" onclick="console.log('🔥 FILTER BUTTON CLICKED'); toggleFilters();">
                <i class="bi bi-funnel" id="filter-toggle-icon"></i>
              </button>
              <!-- MAX DEBUG TEST BUTTON -->
           
            </div>

            <!-- Hidden Filter Content -->
            <div class="filter-content" id="filter-content">
              <!-- Quick Filter Buttons -->
              <div class="quick-filters mb-2">
                <button class="btn btn-sm btn-outline-primary quick-filter-btn" data-filter="status" data-value="active">
                  <i class="bi bi-check-circle me-1"></i>Active
                </button>
                <button class="btn btn-sm btn-outline-success quick-filter-btn" data-filter="online" data-value="online">
                  <i class="bi bi-wifi me-1"></i>Online
                </button>
                @if(auth()->check() && auth()->user()->user_type === 'superadmin')
                <button class="btn btn-sm btn-outline-info quick-filter-btn" data-filter="operator" data-value="">
                  <i class="bi bi-building me-1"></i>All Operators
                </button>
                @endif
              </div>

              <!-- Advanced Filters -->
              <div class="advanced-filters">
                <div class="filter-row">
                  <select id="status-filter" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="banned">Banned</option>
                  </select>

                  <select id="online-filter" class="form-select form-select-sm">
                    <option value="">All Online</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                  </select>

                  <select id="operator-filter" class="form-select form-select-sm">
                    <option value="">All Operators</option>
                    @if(isset($operators))
                      @foreach($operators as $operator)
                        <option value="{{ $operator->id }}">{{ $operator->name }}</option>
                      @endforeach
                    @endif
                  </select>

                  <button class="btn btn-outline-danger btn-sm" id="clear-filters" title="Clear All Filters">
                    <i class="bi bi-x-circle me-1"></i>Clear
                  </button>
                </div>
              </div>
          </div>
        </div>
      </div>

        <div id="ors-map" style="height: 65vh; width: 100%;"></div>
        
        <!-- Map Legend -->
        <div class="map-legend">
          <div class="legend-item">
            <div class="legend-color bg-success"></div>
            <span>Active</span>
          </div>
          <div class="legend-item">
            <div class="legend-color bg-warning"></div>
            <span>Inactive</span>
          </div>
          <div class="legend-item">
            <div class="legend-color bg-danger"></div>
            <span>Banned</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Leaflet + MarkerCluster libraries -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

<style>
  .map-header {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    border-bottom: none;
  }

  .map-title .h5 { 
    line-height: 1.2; 
  }

  .text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
  }

  .map-controls-overlay {
    position: absolute;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1000;
    max-width: 600px;
    width: 90%;
  }

  .map-controls-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    gap: 12px;
    overflow: visible;
    position: relative;
  }

  .search-section {
    flex: 1;
    position: relative;
  }

  .filter-section {
    flex-shrink: 0;
    position: relative;
  }

  .filter-toggle-btn {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid var(--bs-primary);
    background: var(--bs-primary);
    color: white;
    transition: all 0.2s ease;
    min-width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    pointer-events: auto;
    z-index: 1002;
    position: relative;
  }
  
  .filter-toggle-btn * {
    pointer-events: none;
  }

  .filter-toggle-btn:hover {
    background: #0056b3;
    border-color: #0056b3;
    transform: translateY(-1px);
    color: white;
  }

  .filter-toggle-btn.active {
    background: #0056b3;
    border-color: #0056b3;
    color: white;
  }

  .filter-content {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: rgba(255, 255, 255, 0.98);
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    z-index: 9999;
    max-height: 0;
    overflow: hidden;
    min-width: 300px;
    width: max-content;
  }

  .filter-content.expanded {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translateY(0) !important;
    max-height: 500px !important;
    padding: 16px !important;
    display: block !important;
    z-index: 9999 !important;
  }

  .filter-toggle-icon {
    transition: transform 0.3s ease;
  }

  .filter-toggle-icon.rotated {
    transform: rotate(180deg);
  }

  .quick-filters {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }

  .quick-filter-btn {
    border-radius: 20px;
    font-size: 11px;
    padding: 4px 8px;
    border-width: 1px;
    transition: all 0.2s ease;
  }

  .quick-filter-btn:hover {
    transform: translateY(-1px);
  }

  .quick-filter-btn.active {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
  }

  .advanced-filters {
    border-top: 1px solid rgba(0, 0, 0, 0.1);
    padding-top: 8px;
  }

  .filter-row {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    align-items: center;
  }

  .filter-row .form-select {
    min-width: 120px;
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 6px;
    border: 1px solid #dee2e6;
  }

  .filter-row .btn {
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 6px;
  }

  .map-search-container .input-group {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  .map-search-container .form-control {
    background: white !important;
    border: none !important;
    box-shadow: none !important;
    padding: 12px 16px;
    font-size: 14px;
  }

  .map-search-container .input-group-text {
    background: white !important;
    border: none !important;
    padding: 12px 16px;
  }

  .map-search-container .btn {
    background: white !important;
    border: none !important;
    padding: 12px 16px;
  }

  .filter-group {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .filter-group .form-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
  }

  .filter-group .form-select {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    font-size: 13px;
    padding: 6px 12px;
    backdrop-filter: blur(10px);
  }

  .filter-group .form-select:focus {
    background: white;
    border-color: rgba(255, 255, 255, 0.5);
    box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
  }

  .filter-group .btn {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 13px;
    backdrop-filter: blur(10px);
    transition: all 0.2s ease;
  }

  .filter-group .btn:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
    color: white;
  }

  .map-legend {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(255, 255, 255, 0.95);
    padding: 12px 16px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    z-index: 1000;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
    font-size: 12px;
    font-weight: 500;
  }

  .legend-item:last-child {
    margin-bottom: 0;
  }

  .legend-color {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
  }

  #map-search-results {
    border: none;
    border-radius: 8px;
    overflow: hidden;
  }

  #map-search-results .list-group-item {
    border: none;
    border-bottom: 1px solid #f1f3f4;
    padding: 12px 16px;
    font-size: 14px;
    transition: all 0.2s ease;
  }

  #map-search-results .list-group-item:hover {
    background-color: #f8f9fa;
    transform: translateX(2px);
  }

  #map-search-results .list-group-item:last-child {
    border-bottom: none;
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .map-controls-overlay {
      top: 15px;
      max-width: 500px;
      width: 95%;
    }
    
    .map-controls-container {
      padding: 10px;
      gap: 10px;
    }
    
    .filter-toggle-btn {
      min-width: 40px;
      height: 40px;
      padding: 6px 10px;
      background: var(--bs-primary);
      border-color: var(--bs-primary);
      color: white;
    }
    
    .filter-content {
      padding: 12px;
    }
    
    .filter-row .form-select {
      min-width: 100px;
    }
    
    .map-legend {
      bottom: 10px;
      left: 10px;
      padding: 8px 12px;
    }
    
    .legend-item {
      font-size: 11px;
    }
    
    .legend-color {
      width: 10px;
      height: 10px;
    }
  }

  @media (max-width: 576px) {
    .map-header {
      padding: 16px !important;
    }
    
    .map-title .h5 {
      font-size: 1.1rem;
    }
    
    .map-controls-overlay {
      top: 10px;
      max-width: none;
      width: 95%;
    }
    
    .map-controls-container {
      padding: 8px;
      gap: 8px;
      flex-direction: column;
      align-items: stretch;
    }
    
    .search-section {
      order: 1;
    }
    
    .filter-section {
      order: 2;
      align-self: flex-end;
    }
    
    .filter-toggle-btn {
      min-width: 36px;
      height: 36px;
      padding: 4px 8px;
      background: var(--bs-primary);
      border-color: var(--bs-primary);
      color: white;
    }
    
    .filter-content {
      padding: 10px;
      margin-top: 6px;
    }
    
    .quick-filters {
      gap: 4px;
    }
    
    .quick-filter-btn {
      font-size: 10px;
      padding: 3px 6px;
    }
    
    .filter-row {
      gap: 4px;
    }
    
    .filter-row .form-select {
      min-width: 80px;
      font-size: 11px;
    }
    
    .filter-row .btn {
      font-size: 11px;
    }
    
    .search-section .form-control {
      font-size: 14px;
      padding: 10px 14px;
    }
    
    .search-section .input-group-text {
      padding: 10px 14px;
    }
    
    .search-section .btn {
      padding: 10px 14px;
    }
  }
</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<script>
// Global function for driver details - must be defined before DOMContentLoaded
window.viewDriverDetails = function(driverId) {
    // Check if the loadDriverDetails function exists (from the modal)
    if (typeof window.loadDriverDetails === 'function') {
        window.loadDriverDetails(driverId);
    } else {
        // Fallback: redirect to driver details page based on user type
        const userType = '{{ auth()->check() ? auth()->user()->user_type : "superadmin" }}';
        let driverUrl;
        
        if (userType === 'operator') {
            driverUrl = `/operator/drivers/${driverId}`;
        } else {
            driverUrl = `/drivers/${driverId}`;
        }
        
        // Open in new tab/window
        window.open(driverUrl, '_blank');
    }
};

// Global function for filter toggle - MAX DEBUG MODE
window.toggleFilters = function() {
    console.log('🔥 MAX DEBUG: toggleFilters function called');
    console.log('🔥 MAX DEBUG: Document ready state:', document.readyState);
    
    const filterContent = document.getElementById('filter-content');
    const toggleIcon = document.getElementById('filter-toggle-icon');
    const toggleBtn = document.getElementById('filter-toggle');
    
    console.log('🔥 MAX DEBUG: filterContent element:', filterContent);
    console.log('🔥 MAX DEBUG: toggleIcon element:', toggleIcon);
    console.log('🔥 MAX DEBUG: toggleBtn element:', toggleBtn);
    
    if (filterContent) {
        console.log('🔥 MAX DEBUG: Filter content found!');
        console.log('🔥 MAX DEBUG: Current classes:', filterContent.className);
        console.log('🔥 MAX DEBUG: Current style display:', filterContent.style.display);
        console.log('🔥 MAX DEBUG: Current style opacity:', filterContent.style.opacity);
        console.log('🔥 MAX DEBUG: Current style visibility:', filterContent.style.visibility);
        console.log('🔥 MAX DEBUG: Computed style:', window.getComputedStyle(filterContent));
        
        if (filterContent.classList.contains('expanded')) {
            console.log('🔥 MAX DEBUG: COLLAPSING filters');
            filterContent.classList.remove('expanded');
            if (toggleIcon) toggleIcon.classList.remove('rotated');
            if (toggleBtn) toggleBtn.classList.remove('active');
        } else {
            console.log('🔥 MAX DEBUG: EXPANDING filters');
            filterContent.classList.add('expanded');
            if (toggleIcon) toggleIcon.classList.add('rotated');
            if (toggleBtn) toggleBtn.classList.add('active');
            
            // FORCE VISIBILITY - MAX DEBUG MODE
            console.log('🔥 MAX DEBUG: FORCING VISIBILITY');
            filterContent.style.display = 'block !important';
            filterContent.style.opacity = '1 !important';
            filterContent.style.visibility = 'visible !important';
            filterContent.style.maxHeight = '500px !important';
            filterContent.style.transform = 'translateY(0) !important';
            filterContent.style.zIndex = '9999 !important';
            filterContent.style.position = 'absolute !important';
            filterContent.style.top = 'calc(100% + 8px) !important';
            filterContent.style.right = '0 !important';
            filterContent.style.background = 'rgba(255, 255, 255, 0.98) !important';
            filterContent.style.borderRadius = '12px !important';
            filterContent.style.padding = '16px !important';
            filterContent.style.boxShadow = '0 8px 24px rgba(0, 0, 0, 0.15) !important';
            filterContent.style.border = '1px solid rgba(0, 0, 0, 0.1) !important';
            filterContent.style.minWidth = '300px !important';
            filterContent.style.width = 'max-content !important';
            
            console.log('🔥 MAX DEBUG: FORCED STYLES APPLIED');
            console.log('🔥 MAX DEBUG: Final computed style:', window.getComputedStyle(filterContent));
        }
    } else {
        console.log('🔥 MAX DEBUG: filterContent NOT FOUND!');
        console.log('🔥 MAX DEBUG: All elements with id filter-content:', document.querySelectorAll('#filter-content'));
        console.log('🔥 MAX DEBUG: All elements with class filter-content:', document.querySelectorAll('.filter-content'));
    }
    
    if (!toggleIcon) {
        console.log('🔥 MAX DEBUG: toggleIcon NOT FOUND!');
        console.log('🔥 MAX DEBUG: All elements with id filter-toggle-icon:', document.querySelectorAll('#filter-toggle-icon'));
    }
    
    if (!toggleBtn) {
        console.log('🔥 MAX DEBUG: toggleBtn NOT FOUND!');
        console.log('🔥 MAX DEBUG: All elements with id filter-toggle:', document.querySelectorAll('#filter-toggle'));
    }
};

document.addEventListener('DOMContentLoaded', function () {
    console.log('🔥 MAX DEBUG: DOMContentLoaded fired!');
    console.log('🔥 MAX DEBUG: Document ready state:', document.readyState);
    
    // Check if filter elements exist immediately
    const filterContent = document.getElementById('filter-content');
    const toggleIcon = document.getElementById('filter-toggle-icon');
    const toggleBtn = document.getElementById('filter-toggle');
    
    console.log('🔥 MAX DEBUG: On DOMContentLoaded - filterContent:', filterContent);
    console.log('🔥 MAX DEBUG: On DOMContentLoaded - toggleIcon:', toggleIcon);
    console.log('🔥 MAX DEBUG: On DOMContentLoaded - toggleBtn:', toggleBtn);
    
    if (filterContent) {
        console.log('🔥 MAX DEBUG: Filter content classes on load:', filterContent.className);
        console.log('🔥 MAX DEBUG: Filter content computed style on load:', window.getComputedStyle(filterContent));
    }
    
    // Wait for Leaflet to be available
    if (typeof L === 'undefined') {
        console.error('Leaflet not loaded');
        return;
    }
    
    console.log('Leaflet version:', L.version);
    var map = L.map('ors-map').setView([15.5833, 121.0000], 10);

    L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        attribution: '\u00A9 Google'
    }).addTo(map);

    // Initialize marker cluster group with fallback
    var driversCluster;
    if (typeof L.markerClusterGroup === 'function') {
        driversCluster = L.markerClusterGroup();
        map.addLayer(driversCluster);
        console.log('Marker cluster group initialized');
    } else {
        console.error('MarkerCluster plugin not loaded, using regular markers');
        driversCluster = L.layerGroup();
        map.addLayer(driversCluster);
    }

    var busIcon = L.icon({
        iconUrl: '{{ asset("assets/bus.png") }}',
        iconSize: [38, 38],
        iconAnchor: [19, 38],
        popupAnchor: [0, -38]
    });

    var drivers = @json($drivers ?? []);
    var filteredDrivers = [...drivers]; // Copy for filtering
    var allMarkers = []; // Store all markers for filtering
    console.log('Map received drivers:', drivers);

    function addDriverMarker(driver) {
        if(!driver.location) return;

        // Extract driver information
        var name = driver.name || 'Unknown Driver';
        var phone = driver.phone || 'N/A';
        var email = driver.email || 'N/A';
        var status = driver.status || 'unknown';
        var statusColor = status === 'active' ? 'success' : status === 'inactive' ? 'danger' : 'warning';
        var statusText = status.charAt(0).toUpperCase() + status.slice(1);
        
        // Vehicle information
        var vehicle = driver.vehicles && driver.vehicles[0] ? driver.vehicles[0] : null;
        var plate = vehicle ? vehicle.plate_number : 'N/A';
        var vehicleType = vehicle ? vehicle.vehicle_type : 'N/A';
        var capacity = vehicle ? vehicle.capacity : 'N/A';
        var model = vehicle ? vehicle.model : 'N/A';
        var color = vehicle ? vehicle.color : 'N/A';
        
        // Location information
        var speed = driver.location.speed ? driver.location.speed.toFixed(1) + " km/h" : "N/A";
        var lastUpdate = driver.location.updated_at ? new Date(driver.location.updated_at).toLocaleTimeString() : 'N/A';
        
        // Driver profile information
        var isOnline = driver.driver_profile ? driver.driver_profile.is_online : false;
        var rating = driver.driver_profile ? driver.driver_profile.rating : 0;
        var onlineStatus = isOnline ? 'Online' : 'Offline';
        var onlineColor = isOnline ? 'success' : 'secondary';
        
        // Format rating
        var ratingStars = '';
        for (var i = 1; i <= 5; i++) {
            if (i <= rating) {
                ratingStars += '<i class="bi bi-star-fill text-warning"></i>';
            } else {
                ratingStars += '<i class="bi bi-star text-muted"></i>';
            }
        }

        var popup = `
        <div style="min-width: 220px; font-family: 'Inter', Arial, sans-serif; font-size: 12px;">
            <!-- Header -->
            <div class="d-flex align-items-center mb-2 pb-1 border-bottom">
                <i class="bi bi-bus-front-fill text-primary me-2 fs-5"></i>
                <div class="flex-grow-1">
                    <strong class="fs-6">${name}</strong>
                    <div class="d-flex align-items-center gap-1 mt-1">
                        <span class="badge bg-${statusColor}" style="font-size: 10px;">${statusText}</span>
                        <span class="badge bg-${onlineColor}" style="font-size: 10px;">${onlineStatus}</span>
                    </div>
                </div>
            </div>
            
            <!-- Compact Info Grid -->
            <div class="row g-1 mb-2">
                <div class="col-6">
                    <small class="text-muted d-block">📞 ${phone}</small>
                    <small class="text-muted d-block">🚌 ${plate}</small>
                </div>
                <div class="col-6">
                    <small class="text-muted d-block">⚡ ${speed}</small>
                    <small class="text-muted d-block">👥 ${capacity} seats</small>
                </div>
            </div>
            
            <!-- Vehicle & Rating -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <small class="text-muted">${vehicleType} • ${model} • ${color}</small>
                </div>
                <div class="d-flex align-items-center">
                    ${ratingStars}
                    <small class="text-muted ms-1">(${rating.toFixed(1)})</small>
                </div>
            </div>

            <!-- Action Button -->
            <div class="d-flex gap-1 pt-1 border-top">
                <button class="btn btn-sm btn-outline-primary flex-fill" onclick="viewDriverDetails(${driver.id})" style="font-size: 11px; padding: 2px 6px;">
                    <i class="bi bi-eye me-1"></i>View Details
                </button>
            </div>
        </div>
        `;

        var marker = L.marker([driver.location.latitude, driver.location.longitude], { icon: busIcon, title: name })
            .bindPopup(popup, { closeButton: true, autoPan: true, maxWidth: 300 })
            .bindTooltip(`${name} - ${plate}`, { direction: 'top', offset: [0, -10], permanent: false });

        // Store marker with driver data for filtering
        marker.driverData = driver;
        allMarkers.push(marker);

        driversCluster.addLayer(marker);
    }

    // Add all drivers initially
    console.log('Adding drivers to map:', drivers.length);
    drivers.forEach(addDriverMarker);

    if(drivers.length > 0) {
        console.log('Fitting map bounds to drivers');
        // Check if we have MarkerCluster or need to use layerGroup bounds
        if (typeof L.markerClusterGroup === 'function') {
        map.fitBounds(driversCluster.getBounds().pad(0.2));
        } else {
            // For layerGroup, we need to get bounds from all markers
            const group = new L.featureGroup();
            drivers.forEach(function(driver) {
                if (driver.latitude && driver.longitude) {
                    const marker = L.marker([driver.latitude, driver.longitude]);
                    group.addLayer(marker);
                }
            });
            if (group.getLayers().length > 0) {
                map.fitBounds(group.getBounds().pad(0.2));
            }
        }
    } else {
        console.log('No drivers to display on map');
    }


    // --- Location Search Logic ---
    const searchInput = document.getElementById('map-search-input');
    const clearButton = document.getElementById('map-clear');
    const resultsContainer = document.getElementById('map-search-results');
    let searchTimeout;
    let tempSearchMarker;

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        const query = searchInput.value.trim().toLowerCase();
        clearButton.style.display = query.length > 0 ? 'block' : 'none';

        if (query.length < 2) {
            resultsContainer.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            resultsContainer.innerHTML = '';
            
            // Search through drivers data
            const searchResults = [];
            
            drivers.forEach(driver => {
                let matchFound = false;
                let matchType = '';
                let matchText = '';
                
                // Search driver name
                if (driver.name && driver.name.toLowerCase().includes(query)) {
                    matchFound = true;
                    matchType = 'Driver';
                    matchText = driver.name;
                }
                
                // Search driver email
                if (!matchFound && driver.email && driver.email.toLowerCase().includes(query)) {
                    matchFound = true;
                    matchType = 'Driver';
                    matchText = driver.email;
                }
                
                // Search driver phone
                if (!matchFound && driver.phone && driver.phone.toLowerCase().includes(query)) {
                    matchFound = true;
                    matchType = 'Driver';
                    matchText = driver.phone;
                }
                
                // Search vehicle information
                if (!matchFound && driver.vehicles && driver.vehicles.length > 0) {
                    driver.vehicles.forEach(vehicle => {
                        if (vehicle.plate_number && vehicle.plate_number.toLowerCase().includes(query)) {
                            matchFound = true;
                            matchType = 'Vehicle';
                            matchText = vehicle.plate_number;
                        }
                        if (!matchFound && vehicle.model && vehicle.model.toLowerCase().includes(query)) {
                            matchFound = true;
                            matchType = 'Vehicle';
                            matchText = vehicle.model;
                        }
                    });
                }
                
                // Search operator information (if available)
                if (!matchFound && driver.driver_profile && driver.driver_profile.operator) {
                    if (driver.driver_profile.operator.name && driver.driver_profile.operator.name.toLowerCase().includes(query)) {
                        matchFound = true;
                        matchType = 'Operator';
                        matchText = driver.driver_profile.operator.name;
                    }
                }
                
                if (matchFound) {
                    searchResults.push({
                        driver: driver,
                        type: matchType,
                        text: matchText
                    });
                }
            });
            
            if (searchResults.length > 0) {
                    resultsContainer.style.display = 'block';
                searchResults.slice(0, 10).forEach(result => { // Limit to 10 results
                        const item = document.createElement('a');
                        item.href = '#';
                        item.className = 'list-group-item list-group-item-action py-2 px-3';
                    
                    const driver = result.driver;
                    const vehicle = driver.vehicles && driver.vehicles[0] ? driver.vehicles[0] : null;
                    const plate = vehicle ? vehicle.plate_number : 'N/A';
                    
                    item.innerHTML = `
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <i class="bi bi-bus-front-fill text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">${driver.name}</div>
                                <small class="text-muted">${result.type}: ${result.text} • ${plate}</small>
                            </div>
                            <div class="ms-2">
                                <span class="badge bg-${driver.status === 'active' ? 'success' : driver.status === 'inactive' ? 'warning' : 'danger'}">${driver.status}</span>
                            </div>
                        </div>
                    `;
                    
                        item.onclick = (e) => {
                            e.preventDefault();
                        
                        if (driver.location && driver.location.latitude && driver.location.longitude) {
                            const latLng = [driver.location.latitude, driver.location.longitude];
                            map.flyTo(latLng, 16);
                            
                            // Find and open the marker popup
                            allMarkers.forEach(marker => {
                                if (marker.driverData && marker.driverData.id === driver.id) {
                                    marker.openPopup();
                                }
                            });
                        }
                        
                        searchInput.value = driver.name;
                            resultsContainer.style.display = 'none';
                        };
                    
                        resultsContainer.appendChild(item);
                    });
                } else {
                    resultsContainer.style.display = 'none';
                }
        }, 200);
    });

    clearButton.addEventListener('click', () => {
        searchInput.value = '';
        clearButton.style.display = 'none';
        resultsContainer.style.display = 'none';
    });

    // Hide results if clicked outside
    document.addEventListener('click', function(event) {
        if (!searchInput.contains(event.target)) {
            resultsContainer.style.display = 'none';
        }
    });

    // --- Filtering Functionality ---
    function applyFilters() {
        const statusFilter = document.getElementById('status-filter').value;
        const onlineFilter = document.getElementById('online-filter').value;
        const operatorFilter = document.getElementById('operator-filter')?.value || '';

        // Clear all markers from cluster
        driversCluster.clearLayers();
        allMarkers = [];

        // Filter drivers based on criteria
        const filtered = drivers.filter(driver => {
            // Status filter
            if (statusFilter && driver.status !== statusFilter) {
                return false;
            }

            // Online status filter
            if (onlineFilter) {
                const isOnline = driver.driver_profile ? driver.driver_profile.is_online : false;
                if (onlineFilter === 'online' && !isOnline) return false;
                if (onlineFilter === 'offline' && isOnline) return false;
            }

            // Operator filter - show drivers that belong to the selected operator
            if (operatorFilter && driver.driver_profile && driver.driver_profile.operator_id != operatorFilter) {
                return false;
            }

            return true;
        });

        // Add filtered markers
        filtered.forEach(addDriverMarker);
        
        // Update driver count
        document.getElementById('driver-count').textContent = filtered.length;

        // Fit bounds to filtered markers
        if (filtered.length > 0) {
            if (typeof L.markerClusterGroup === 'function') {
                map.fitBounds(driversCluster.getBounds().pad(0.2));
            } else {
                const group = new L.featureGroup();
                filtered.forEach(function(driver) {
                    if (driver.location && driver.location.latitude && driver.location.longitude) {
                        const marker = L.marker([driver.location.latitude, driver.location.longitude]);
                        group.addLayer(marker);
                    }
                });
                if (group.getLayers().length > 0) {
                    map.fitBounds(group.getBounds().pad(0.2));
                }
            }
        }

        console.log(`Filtered ${filtered.length} drivers from ${drivers.length} total`);
    }

    // Add event listeners for filters
    const statusFilter = document.getElementById('status-filter');
    const onlineFilter = document.getElementById('online-filter');
    
    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }
    if (onlineFilter) {
        onlineFilter.addEventListener('change', applyFilters);
    }
    
    // Add operator filter listener if it exists (superadmin only)
    const operatorFilter = document.getElementById('operator-filter');
    if (operatorFilter) {
        operatorFilter.addEventListener('change', applyFilters);
    }

    // Clear filters functionality
    const clearFiltersBtn = document.getElementById('clear-filters');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            if (statusFilter) statusFilter.value = '';
            if (onlineFilter) onlineFilter.value = '';
            if (operatorFilter) operatorFilter.value = '';
            
            // Clear quick filter buttons
            document.querySelectorAll('.quick-filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            applyFilters();
        });
    }

    // Filter toggle functionality - using onclick attribute instead of addEventListener
    console.log('🔥 MAX DEBUG: Skipping addEventListener approach, using onclick attribute');


    // Close filters when clicking outside
    document.addEventListener('click', function(event) {
        const filterContent = document.getElementById('filter-content');
        const filterToggle = document.getElementById('filter-toggle');
        const filterSection = document.querySelector('.filter-section');
        const mapControlsContainer = document.querySelector('.map-controls-container');
        
        if (filterContent && filterContent.classList.contains('expanded') && 
            !mapControlsContainer.contains(event.target)) {
            filterContent.classList.remove('expanded');
            const toggleIcon = document.getElementById('filter-toggle-icon');
            if (toggleIcon) toggleIcon.classList.remove('rotated');
            if (filterToggle) filterToggle.classList.remove('active');
        }
    });

    // Quick filter buttons functionality
    document.querySelectorAll('.quick-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filterType = this.dataset.filter;
            const filterValue = this.dataset.value;
            
            // Toggle active state
            this.classList.toggle('active');
            
            // Clear other quick filters of the same type
            document.querySelectorAll(`.quick-filter-btn[data-filter="${filterType}"]`).forEach(otherBtn => {
                if (otherBtn !== this) {
                    otherBtn.classList.remove('active');
                }
            });
            
            // Apply the filter
            if (this.classList.contains('active')) {
                // Set the corresponding dropdown
                if (filterType === 'status') {
                    document.getElementById('status-filter').value = filterValue;
                } else if (filterType === 'online') {
                    document.getElementById('online-filter').value = filterValue;
                } else if (filterType === 'operator') {
                    document.getElementById('operator-filter').value = filterValue;
                }
            } else {
                // Clear the corresponding dropdown
                if (filterType === 'status') {
                    document.getElementById('status-filter').value = '';
                } else if (filterType === 'online') {
                    document.getElementById('online-filter').value = '';
                } else if (filterType === 'operator') {
                    document.getElementById('operator-filter').value = '';
                }
            }
            
            applyFilters();
        });
    });

    // Refresh map functionality
    const refreshMapBtn = document.getElementById('refresh-map');
    if (refreshMapBtn) {
        refreshMapBtn.addEventListener('click', function() {
        const btn = this;
        const icon = btn.querySelector('i');
        
        // Add spinning animation
        icon.style.animation = 'spin 1s linear infinite';
        
        // Simulate refresh (in real app, this would fetch new data)
        setTimeout(() => {
            icon.style.animation = '';
            applyFilters();
            
            // Show success feedback
            btn.classList.add('btn-success');
            btn.classList.remove('btn-outline-light');
            setTimeout(() => {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-light');
            }, 1000);
        }, 1000);
        });
    }

    // Add CSS for spin animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
});
</script>
