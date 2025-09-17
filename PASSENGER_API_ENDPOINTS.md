# Passenger API Endpoints

This document describes the available API endpoints for the passenger dashboard functionality.

## Authentication

All endpoints require authentication using the `user` guard. Users must be logged in through the browser-based user login system.

## Endpoints

### 1. Get All Online Drivers

**Endpoint:** `GET /user/online-drivers`  
**Route Name:** `user.online-drivers`  
**Authentication:** Required (user guard)

**Description:** Fetches all drivers who are currently online (is_online = true) with their latest location and active vehicles.

**Response:**
```json
{
  "success": true,
  "count": 3,
  "drivers": [
    {
      "id": 1,
      "name": "John Driver",
      "user_type": "driver",
      "status": "active",
      "is_online": true,
      "location": {
        "latitude": 15.123456,
        "longitude": 120.654321,
        "speed": 25.5
      },
      "vehicles": [
        {
          "id": 1,
          "plate_number": "ABC123",
          "vehicle_type": "bus",
          "status": "active"
        }
      ]
    }
  ]
}
```

**Usage Examples:**

**JavaScript (Browser):**
```javascript
// Using route helper in Blade template
fetch('{{ route('user.online-drivers') }}', {
  headers: { 
    'X-Requested-With': 'XMLHttpRequest' 
  }
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    console.log(`Found ${data.count} online drivers`);
    data.drivers.forEach(driver => {
      // Plot driver on map
      addDriverMarker(driver);
    });
  }
})
.catch(error => console.error('Error fetching drivers:', error));
```

**cURL:**
```bash
curl -H "X-Requested-With: XMLHttpRequest" \
     -b cookie.txt \
     -c cookie.txt \
     http://127.0.0.1:8000/user/online-drivers
```

### 2. Get Nearby Drivers

**Endpoint:** `POST /user/nearby-drivers`  
**Route Name:** `user.nearby-drivers`  
**Authentication:** Required (user guard)

**Description:** Fetches drivers within a specified radius from a given location.

**Request Body:**
```json
{
  "latitude": 15.123456,
  "longitude": 120.654321,
  "radius_km": 5
}
```

**Parameters:**
- `latitude` (required): Latitude coordinate (-90 to 90)
- `longitude` (required): Longitude coordinate (-180 to 180)
- `radius_km` (optional): Search radius in kilometers (default: 5)

**Response:**
```json
{
  "success": true,
  "count": 2,
  "drivers": [
    {
      "id": 1,
      "name": "John Driver",
      "distance_km": 2.5,
      "location": {
        "latitude": 15.123456,
        "longitude": 120.654321,
        "speed": 25.5
      },
      "vehicles": [...]
    }
  ]
}
```

**Usage Examples:**

**JavaScript (Browser):**
```javascript
// Get user's current location first
navigator.geolocation.getCurrentPosition(position => {
  const { latitude, longitude } = position.coords;
  
  fetch('{{ route('user.nearby-drivers') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      latitude: latitude,
      longitude: longitude,
      radius_km: 5
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log(`Found ${data.count} nearby drivers`);
      data.drivers.forEach(driver => {
        console.log(`${driver.name} is ${driver.distance_km}km away`);
      });
    }
  })
  .catch(error => console.error('Error fetching nearby drivers:', error));
});
```

**cURL:**
```bash
curl -X POST \
     -H "Content-Type: application/json" \
     -H "X-Requested-With: XMLHttpRequest" \
     -H "X-CSRF-TOKEN: your-csrf-token" \
     -b cookie.txt \
     -c cookie.txt \
     -d '{"latitude": 15.123456, "longitude": 120.654321, "radius_km": 5}' \
     http://127.0.0.1:8000/user/nearby-drivers
```

## Error Responses

**Unauthorized (401):**
```json
{
  "message": "Unauthenticated."
}
```

**Validation Error (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "latitude": ["The latitude field is required."],
    "longitude": ["The longitude field is required."]
  }
}
```

## Notes

1. **CSRF Protection:** POST requests require a CSRF token. Include it in the `X-CSRF-TOKEN` header.
2. **Session Cookies:** For browser requests, ensure session cookies are included.
3. **Route Helpers:** Use Laravel's `route()` helper in Blade templates to generate correct URLs.
4. **Driver Status:** Only drivers with `is_online = true` will be returned by the online drivers endpoint.
5. **Location Data:** Driver locations are stored in the `user_locations` table and represent their latest known position.

## Implementation Details

- **Controller:** `App\Http\Controllers\UserAuthController`
- **Middleware:** `user` guard middleware
- **Models:** `User`, `UserLocation`, `DriverVehicle`
- **Database Tables:** `users`, `user_locations`, `driver_vehicles`
