{{-- filepath: resources/views/partials/map.blade.php --}}
<div class="row">
  <div class="col-md-12">
    <div class="card mb-3 shadow-lg border-0">
      <div class="card-header bg-primary text-white d-flex align-items-center">
        <i class="bi bi-geo-alt-fill me-2"></i>
        <span>Map</span>
      </div>
      <div class="card-body p-0" style="background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 100%); border-radius: 0 0 0.5rem 0.5rem;"></div>
        <div id="ors-map" style="height: 60vh; width: 100%; border-radius: 0 0 0.5rem 0.5rem; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.08);"></div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Icons for map header icon -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<style>
  /* Enhance map controls and routing panel */
  .leaflet-control, .leaflet-routing-container {
    font-family: 'Segoe UI', Arial, sans-serif;
    font-size: 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    background: #fff;
  }
  .leaflet-routing-container {
    border: none;
    background: rgba(255,255,255,0.95);
  }
  .leaflet-bar a, .leaflet-bar a:hover {
    background: #1976d2;
    color: #fff;
    border-radius: 0.25rem;
    border: none;
  }
  .leaflet-routing-alt {
    border-radius: 0.5rem;
    margin-top: 0.5rem;
    background: #e3f2fd;
  }
</style>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
<script src="https://unpkg.com/@gegeweb/leaflet-routing-openrouteservice/dist/leaflet-routing-openrouteservice.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var map = L.map('ors-map').setView([15.5833, 121.0000], 10);

    // Use only Google Street View
    var street = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
      attribution: '© Google Street View'
    });

    // Add Google Street View as the only base layer
    street.addTo(map);

    // Custom bus icon
    var busIcon = L.icon({
      iconUrl: '{{ asset("assets/bus.png") }}',
      iconSize: [38, 38],
      iconAnchor: [19, 38],
      popupAnchor: [0, -38]
    });

    // Fetch drivers from backend (user_type = driver)
    var drivers = @json($drivers);

    drivers.forEach(function(driver, idx) {
      var name = driver.name;
      var plate = driver.vehicles && driver.vehicles[0] ? driver.vehicles[0].plate_number : 'N/A';
      var status = driver.status === 'active' ? "Active" : "Inactive";
      var occupiedSeat = "20 / 40";
      var speed = driver.location && driver.location.speed ? driver.location.speed + " km/h" : "N/A";
      var statusBadge = '<span class="badge bg-success ms-1">Active</span>';

      var popupContent = `
        <div style="min-width:180px; font-family: 'Segoe UI', Arial, sans-serif;">
          <div class="d-flex align-items-center mb-2">
            <i class="bi bi-bus-front-fill text-primary me-2" style="font-size:1.3rem"></i>
            <strong>${name}</strong>
          </div>
          <div class="mb-1">
            <span class="text-muted">Plate:</span> <b>${plate}</b>
          </div>
          <div class="mb-1">
            <span class="text-muted">Status:</span> ${statusBadge}
          </div>
          <div class="mb-1">
            <span class="text-muted">Occupied Seat:</span> <b>${occupiedSeat}</b>
          </div>
          <div>
            <span class="text-muted">Speed:</span> <b>${speed}</b>
          </div>
        </div>
      `;

      if (driver.location) {
        L.marker([driver.location.latitude, driver.location.longitude], { icon: busIcon })
          .addTo(map)
          .bindPopup(popupContent, { closeButton: false, autoPan: true });
      }
    });

    // Polyline and routing (optional, only if you want to connect drivers)
    // if (drivers.length > 1) {
    //   var polylinePoints = drivers.map(function(driver) {
    //     return [driver.latitude, driver.longitude];
    //   });

    //   L.polyline(polylinePoints, {
    //     color: '#1976d2',
    //     weight: 5,
    //     opacity: 0.7,
    //     smoothFactor: 1
    //   }).addTo(map);

    //   var waypoints = drivers.map(function(driver) {
    //     return L.latLng(driver.latitude, driver.longitude);
    //   });

    //   L.Routing.control({
    //     waypoints: waypoints,
    //     routeWhileDragging: false,
    //     addWaypoints: false,
    //     draggableWaypoints: false,
    //     fitSelectedRoutes: true,
    //     show: false,
    //     router: new L.Routing.openrouteservice('ORS_KEY'), // Replace with your OpenRouteService API key
    //     lineOptions: {
    //       styles: [{color: '#1976d2', weight: 6, opacity: 0.8}]
    //     },
    //     createMarker: function() { return null; }
    //   }).addTo(map);
    // }
  });
</script>