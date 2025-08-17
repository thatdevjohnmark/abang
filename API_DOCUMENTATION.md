# 🚀 ABANG Transportation API Documentation

## 📋 **Overview**

**API Base URL**: `https://your-domain.com/api/v1`  
**Version**: 1.0.0  
**Authentication**: Bearer Token (Laravel Sanctum)  
**Content-Type**: `application/json`

---

## 🔐 **Authentication**

### **Bearer Token Authentication**
Most endpoints require authentication using Bearer tokens. Include the token in the Authorization header:

```
Authorization: Bearer {your_token_here}
```

### **Token Management**
- Tokens are generated upon successful login/registration
- Tokens do not expire by default (configurable)
- Use the logout endpoint to invalidate tokens

---

## 📱 **API Endpoints**

### 🔑 **Authentication Endpoints**

#### **POST** `/api/v1/register`
Register a new user account.

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "+639123456789",
    "user_type": "driver"
}
```

**Response (201 Created):**
```json
{
    "success": true,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+639123456789",
            "user_type": "driver",
            "status": "active",
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-01-15T10:30:00.000000Z"
        },
        "token": "1|abc123def456...",
        "token_type": "Bearer"
    }
}
```

**Validation Errors (422 Unprocessable Entity):**
```json
{
    "success": false,
    "message": "Validation errors",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password confirmation does not match."]
    }
}
```

---

#### **POST** `/api/v1/login`
Authenticate user and receive access token.

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+639123456789",
            "user_type": "driver",
            "status": "active",
            "rating": 4.5,
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-01-15T10:30:00.000000Z"
        },
        "token": "1|abc123def456...",
        "token_type": "Bearer"
    }
}
```

**Authentication Errors (401 Unauthorized):**
```json
{
    "success": false,
    "message": "User not found"
}
```

---

#### **POST** `/api/v1/logout`
Logout user and invalidate current token.

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Logged out successfully"
}
```

---

### 🚗 **Driver Endpoints**

#### **GET** `/api/v1/drivers`
Get all active drivers with optional filtering.

**Query Parameters:**
- `status` (optional): Filter by status (`active`, `inactive`, `banned`)
- `available` (optional): Filter by availability (`true`, `false`)
- `vehicle_type` (optional): Filter by vehicle type (`modern_jeepney`, `traditional_jeepney`)
- `with_location` (optional): Only return drivers with location data (`true`, `false`)

**Example Request:**
```
GET /api/v1/drivers?available=true&vehicle_type=modern_jeepney
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Drivers retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+639123456789",
            "user_type": "driver",
            "status": "active",
            "rating": 4.5,
            "vehicles": [
                {
                    "id": 1,
                    "vehicle_type": "modern_jeepney",
                    "plate_number": "ABC123",
                    "model": "Toyota Hiace",
                    "capacity": 18,
                    "status": "active"
                }
            ],
            "location": {
                "id": 1,
                "latitude": 15.8700,
                "longitude": 121.0000,
                "speed": 25.5,
                "updated_at": "2025-01-15T10:30:00.000000Z"
            }
        }
    ],
    "debug": {
        "total_drivers": 10,
        "active_drivers": 8,
        "drivers_with_location": 6,
        "drivers_with_vehicles": 8,
        "returned_count": 5,
        "filters_applied": {
            "status": "active",
            "available": true,
            "vehicle_type": "modern_jeepney",
            "with_location": false
        }
    }
}
```

---

#### **GET** `/api/v1/drivers/{id}`
Get specific driver details by ID.

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Driver retrieved successfully",
    "data": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "phone": "+639123456789",
        "user_type": "driver",
        "status": "active",
        "rating": 4.5,
        "vehicles": [...],
        "location": {...}
    }
}
```

**Not Found (404):**
```json
{
    "success": false,
    "message": "Driver not found"
}
```

---

#### **GET** `/api/v1/drivers/nearby`
Find drivers near a specific location.

**Query Parameters:**
- `latitude` (required): Latitude coordinate (-90 to 90)
- `longitude` (required): Longitude coordinate (-180 to 180)
- `radius` (optional): Search radius in kilometers (default: 5, max: 50)

**Example Request:**
```
GET /api/v1/drivers/nearby?latitude=15.8700&longitude=121.0000&radius=3
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Nearby drivers retrieved successfully",
    "data": {
        "drivers": [
            {
                "id": 1,
                "name": "John Doe",
                "distance_km": 2.3,
                "vehicles": [...],
                "location": {...}
            }
        ],
        "search_location": {
            "latitude": 15.8700,
            "longitude": 121.0000,
            "radius_km": 3
        }
    }
}
```

**Validation Errors (422 Unprocessable Entity):**
```json
{
    "success": false,
    "message": "Validation errors",
    "errors": {
        "latitude": ["The latitude field is required."],
        "longitude": ["The longitude must be between -180 and 180."]
    }
}
```

---

#### **GET** `/api/v1/drivers/locations`
Get real-time locations of all active drivers.

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Driver locations retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "phone": "+639123456789",
            "rating": 4.5,
            "status": "active",
            "location": {
                "latitude": 15.8700,
                "longitude": 121.0000,
                "speed": 25.5,
                "updated_at": "2025-01-15T10:30:00.000000Z"
            },
            "vehicles": [...],
            "has_location": true,
            "has_vehicles": true
        }
    ],
    "summary": {
        "total_drivers": 8,
        "drivers_with_location": 6,
        "drivers_with_vehicles": 8,
        "drivers_online": 6
    }
}
```

---

#### **POST** `/api/v1/driver/location`
Update driver's current location (requires authentication).

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "latitude": 15.8700,
    "longitude": 121.0000,
    "speed": 25.5
}
```

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Location updated successfully",
    "data": {
        "location": {
            "id": 1,
            "user_id": 1,
            "latitude": 15.8700,
            "longitude": 121.0000,
            "speed": 25.5,
            "updated_at": "2025-01-15T10:30:00.000000Z"
        }
    }
}
```

**Authorization Error (403 Forbidden):**
```json
{
    "success": false,
    "message": "Only drivers can update location"
}
```

---

#### **GET** `/api/v1/drivers/all`
Get all drivers including inactive ones (debug endpoint).

**Query Parameters:**
- `status` (optional): Filter by status

**Response (200 OK):**
```json
{
    "success": true,
    "message": "All drivers retrieved successfully",
    "data": [...],
    "debug": {
        "total_drivers": 10,
        "active_drivers": 8,
        "inactive_drivers": 1,
        "banned_drivers": 1,
        "drivers_with_location": 6,
        "drivers_with_vehicles": 8,
        "returned_count": 10,
        "status_breakdown": {
            "active": 8,
            "inactive": 1,
            "banned": 1
        }
    }
}
```

---

### 🛣️ **Route Endpoints**

#### **GET** `/api/v1/routes`
Get all available transportation routes.

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Routes retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "San Jose City to Cabanatuan",
            "description": "Main route between San Jose City and Cabanatuan",
            "distance_km": 45.5,
            "estimated_duration_minutes": 60,
            "fare_amount": 50.00,
            "status": "active",
            "origin_location": {
                "id": 1,
                "name": "San Jose City Terminal",
                "address": "San Jose City, Nueva Ecija",
                "latitude": 15.8700,
                "longitude": 121.0000
            },
            "destination_location": {
                "id": 2,
                "name": "Cabanatuan Terminal",
                "address": "Cabanatuan City, Nueva Ecija",
                "latitude": 15.4900,
                "longitude": 120.9700
            },
            "created_at": "2025-01-15T10:30:00.000000Z",
            "updated_at": "2025-01-15T10:30:00.000000Z"
        }
    ]
}
```

---

#### **GET** `/api/v1/routes/{id}`
Get specific route details by ID.

**Response (200 OK):**
```json
{
    "success": true,
    "message": "Route retrieved successfully",
    "data": {
        "id": 1,
        "name": "San Jose City to Cabanatuan",
        "description": "Main route between San Jose City and Cabanatuan",
        "distance_km": 45.5,
        "estimated_duration_minutes": 60,
        "fare_amount": 50.00,
        "status": "active",
        "origin_location": {...},
        "destination_location": {...}
    }
}
```

**Not Found (404):**
```json
{
    "success": false,
    "message": "Route not found"
}
```

---

### 🧪 **Testing Endpoints**

#### **GET** `/api/v1/test`
Test API connectivity and get system statistics.

**Response (200 OK):**
```json
{
    "message": "API is working!",
    "users_count": 25,
    "passengers_count": 15,
    "drivers_count": 10
}
```

---

## 📊 **Data Models**

### **User Model**
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+639123456789",
    "user_type": "driver|passenger",
    "status": "active|inactive|banned",
    "rating": 4.5,
    "profile_picture": "path/to/image.jpg",
    "created_at": "2025-01-15T10:30:00.000000Z",
    "updated_at": "2025-01-15T10:30:00.000000Z"
}
```

### **Driver Vehicle Model**
```json
{
    "id": 1,
    "user_id": 1,
    "vehicle_type": "modern_jeepney|traditional_jeepney",
    "plate_number": "ABC123",
    "model": "Toyota Hiace",
    "year": 2020,
    "capacity": 18,
    "status": "active|inactive|maintenance",
    "created_at": "2025-01-15T10:30:00.000000Z",
    "updated_at": "2025-01-15T10:30:00.000000Z"
}
```

### **User Location Model**
```json
{
    "id": 1,
    "user_id": 1,
    "latitude": 15.8700,
    "longitude": 121.0000,
    "speed": 25.5,
    "created_at": "2025-01-15T10:30:00.000000Z",
    "updated_at": "2025-01-15T10:30:00.000000Z"
}
```

### **Route Model**
```json
{
    "id": 1,
    "name": "San Jose City to Cabanatuan",
    "description": "Main route description",
    "origin_location_id": 1,
    "destination_location_id": 2,
    "distance_km": 45.5,
    "estimated_duration_minutes": 60,
    "fare_amount": 50.00,
    "status": "active|inactive",
    "created_at": "2025-01-15T10:30:00.000000Z",
    "updated_at": "2025-01-15T10:30:00.000000Z"
}
```

---

## ⚠️ **Error Handling**

### **Standard Error Response Format**
```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

### **HTTP Status Codes**
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `500` - Server Error

---

## 🔧 **Rate Limiting**

- **Public endpoints**: 60 requests per minute
- **Authenticated endpoints**: 120 requests per minute
- **Location updates**: 30 requests per minute per driver

---

## 📱 **Mobile App Integration**

### **Recommended Implementation Flow**

1. **User Registration/Login**
   ```javascript
   // Register new user
   const response = await fetch('/api/v1/register', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' },
       body: JSON.stringify(userData)
   });
   
   // Store token for future requests
   const { token } = await response.json();
   localStorage.setItem('auth_token', token);
   ```

2. **Driver Location Updates**
   ```javascript
   // Update driver location every 30 seconds
   setInterval(async () => {
       const location = await getCurrentLocation();
       await fetch('/api/v1/driver/location', {
           method: 'POST',
           headers: {
               'Content-Type': 'application/json',
               'Authorization': `Bearer ${token}`
           },
           body: JSON.stringify(location)
       });
   }, 30000);
   ```

3. **Find Nearby Drivers**
   ```javascript
   // Get user's current location
   const userLocation = await getCurrentLocation();
   
   // Find nearby drivers
   const response = await fetch(
       `/api/v1/drivers/nearby?latitude=${userLocation.latitude}&longitude=${userLocation.longitude}&radius=3`
   );
   const nearbyDrivers = await response.json();
   ```

---

## 🚀 **Future Endpoints (Planned)**

### **Reservation System**
- `POST /api/v1/reservations` - Create booking
- `GET /api/v1/reservations` - Get user reservations
- `PUT /api/v1/reservations/{id}` - Update reservation
- `DELETE /api/v1/reservations/{id}` - Cancel reservation

### **Payment Integration**
- `POST /api/v1/payments` - Process payment
- `GET /api/v1/payments/{id}` - Get payment status
- `POST /api/v1/payments/verify` - Verify payment

### **Notifications**
- `GET /api/v1/notifications` - Get user notifications
- `PUT /api/v1/notifications/{id}/read` - Mark as read
- `POST /api/v1/notifications/send` - Send notification

### **Reviews & Ratings**
- `POST /api/v1/reviews` - Submit review
- `GET /api/v1/reviews` - Get reviews
- `PUT /api/v1/reviews/{id}` - Update review

---

## 📞 **Support**

For API support and questions:
- **Email**: api-support@abang.com
- **Documentation**: https://docs.abang.com
- **Status Page**: https://status.abang.com

---

*Last Updated: January 15, 2025*  
*API Version: 1.0.0*
