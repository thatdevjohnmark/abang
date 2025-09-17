# 🚀 ABANG API Endpoints - Complete Documentation

## 📋 Overview

**API Base URL**: `http://your-domain.com/api`  
**Authentication**: Bearer Token (Laravel Sanctum)  
**Content-Type**: `application/json`  
**Status**: ✅ **100% READY FOR FLUTTER APP**

---

## 🔐 Authentication Endpoints

### **POST** `/api/login`
Login user and get access token
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

### **POST** `/api/register`
Register new user
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890",
  "user_type": "passenger"
}
```

### **POST** `/api/logout`
Logout user (requires auth)

### **GET** `/api/user`
Get current authenticated user (requires auth)

---

## 👤 User Profile Management

### **GET** `/api/profile`
Get user profile with role-specific data (requires auth)

### **PUT** `/api/profile`
Update user profile (requires auth)
```json
{
  "name": "John Doe Updated",
  "phone": "+1234567890",
  "emergency_contact": "+0987654321",
  "address": "123 Main St, City"
}
```

### **PUT** `/api/profile/password`
Change user password (requires auth)
```json
{
  "current_password": "oldpassword",
  "new_password": "newpassword",
  "new_password_confirmation": "newpassword"
}
```

### **PUT** `/api/profile/avatar`
Update profile picture (requires auth)
- **Content-Type**: `multipart/form-data`
- **Field**: `avatar` (image file)

### **DELETE** `/api/profile`
Delete user account (requires auth)
```json
{
  "password": "currentpassword"
}
```

### **POST** `/api/profile/location`
Update user location (requires auth)
```json
{
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 25.5,
  "heading": 180,
  "accuracy": 5
}
```

---

## 🗺️ Location Management

### **GET** `/api/locations`
Get all available locations

### **GET** `/api/locations/{id}`
Get specific location details

### **GET** `/api/locations/nearby`
Get locations near coordinates
```
?latitude=15.7900&longitude=121.0000&radius=10
```

### **POST** `/api/location/save`
Save favorite location (requires auth)
```json
{
  "name": "Home",
  "address": "123 Main St, City",
  "latitude": 15.7900,
  "longitude": 121.0000,
  "is_favorite": true
}
```

### **GET** `/api/location/saved`
Get user's saved locations (requires auth)

### **PUT** `/api/location/saved/{id}`
Update saved location (requires auth)
```json
{
  "name": "Updated Home",
  "is_favorite": false
}
```

### **DELETE** `/api/location/saved/{id}`
Delete saved location (requires auth)

---

## 🚗 Driver Management

### **GET** `/api/drivers`
Get all active drivers

### **GET** `/api/drivers/{id}`
Get specific driver details

### **GET** `/api/drivers/nearby`
Get drivers near location
```
?latitude=15.7900&longitude=121.0000&radius=10
```

### **GET** `/api/drivers/locations`
Get real-time driver locations

### **GET** `/api/drivers/statistics`
Get driver statistics

### **POST** `/api/drivers/location`
Update driver location (requires auth - drivers only)
```json
{
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 25.5,
  "heading": 180
}
```

### **POST** `/api/drivers/clear-cache`
Clear driver cache (requires auth)

---

## 🚌 Vehicle Management (Operators)

### **GET** `/api/vehicles`
Get vehicles (operators only - requires auth)

### **POST** `/api/vehicles`
Create new vehicle (operators only - requires auth)
```json
{
  "driver_id": 1,
  "vehicle_type": "Modern Jeepney",
  "plate_number": "ABC123",
  "model": "Toyota Hiace",
  "color": "Blue",
  "capacity": 18,
  "features": {"ac": true, "wifi": false},
  "registration_date": "2024-01-01",
  "insurance_expiry": "2025-01-01"
}
```

### **GET** `/api/vehicles/{id}`
Get specific vehicle details (operators only - requires auth)

### **PUT** `/api/vehicles/{id}`
Update vehicle (operators only - requires auth)
```json
{
  "status": "maintenance",
  "notes": "Regular maintenance"
}
```

### **DELETE** `/api/vehicles/{id}`
Delete vehicle (operators only - requires auth)

### **GET** `/api/vehicles/available`
Get available vehicles (operators only - requires auth)

### **GET** `/api/vehicles/status/{status}`
Get vehicles by status (operators only - requires auth)

---

## 🛣️ Route Management

### **GET** `/api/routes`
Get all available routes

### **POST** `/api/routes`
Create new route (requires auth)
```json
{
  "name": "San Jose to Cabanatuan",
  "origin_location_id": 1,
  "destination_location_id": 2,
  "fare_amount": 50.00,
  "distance_km": 25.5,
  "estimated_time_min": 45
}
```

### **GET** `/api/routes/{id}`
Get specific route details

### **PUT** `/api/routes/{id}`
Update route (requires auth)
```json
{
  "fare_amount": 55.00,
  "estimated_time_min": 50
}
```

### **DELETE** `/api/routes/{id}`
Delete route (requires auth)

---

## 📱 Reservation Management

### **GET** `/api/reservations`
Get all reservations (requires auth)

### **POST** `/api/reservations`
Create new reservation (requires auth)
```json
{
  "route_id": 1,
  "pickup_latitude": 15.7900,
  "pickup_longitude": 121.0000,
  "dropoff_latitude": 15.4900,
  "dropoff_longitude": 120.9700,
  "pickup_address": "San Jose City Terminal",
  "dropoff_address": "Cabanatuan City Terminal",
  "passengers_on_board": 2,
  "special_instructions": "Please call when arriving"
}
```

### **GET** `/api/reservations/user`
Get user's reservations (requires auth)

### **GET** `/api/reservations/{id}`
Get specific reservation details (requires auth)

### **PUT** `/api/reservations/{id}/status`
Update reservation status (requires auth)
```json
{
  "status": "accepted"
}
```

### **POST** `/api/reservations/{id}/cancel`
Cancel reservation (requires auth)
```json
{
  "cancellation_reason": "Change of plans"
}
```

### **GET** `/api/reservations/statistics`
Get reservation statistics (requires auth)

---

## 🔔 Notification Management

### **GET** `/api/notifications`
Get user notifications (requires auth)

### **GET** `/api/notifications/unread`
Get unread notifications (requires auth)

### **GET** `/api/notifications/unread-count`
Get unread notification count (requires auth)

### **GET** `/api/notifications/{id}`
Get specific notification (requires auth)

### **PUT** `/api/notifications/{id}/read`
Mark notification as read (requires auth)

### **PUT** `/api/notifications/read-all`
Mark all notifications as read (requires auth)

### **DELETE** `/api/notifications/{id}`
Delete notification (requires auth)

### **DELETE** `/api/notifications`
Clear all notifications (requires auth)

---

## 📊 Ride History & Tracking

### **GET** `/api/ride-history`
Get user's ride history (requires auth)

### **GET** `/api/ride-history/{id}`
Get specific ride history (requires auth)

### **GET** `/api/ride-history/statistics`
Get ride statistics (requires auth)

### **GET** `/api/ride-history/date-range`
Get ride history by date range (requires auth)
```
?start_date=2024-01-01&end_date=2024-01-31
```

### **GET** `/api/ride-tracking/{reservation_id}`
Get ride tracking data (requires auth)

### **POST** `/api/ride-tracking`
Create tracking point (drivers only - requires auth)
```json
{
  "reservation_id": 1,
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 25.5,
  "heading": 180
}
```

---

## 🔒 Authentication & Authorization

### **Bearer Token Authentication**
All protected endpoints require the `Authorization` header:
```
Authorization: Bearer {your_token_here}
```

### **User Types & Permissions**
- **Passenger**: Can book rides, view history, manage profile
- **Driver**: Can accept rides, update location, view assigned reservations
- **Operator**: Can manage drivers, vehicles, routes, view operator reports
- **Superadmin**: Full system access

### **Response Format**
All API responses follow this format:
```json
{
  "success": true|false,
  "message": "Response message",
  "data": {...},
  "errors": {...} // Only present on validation errors
}
```

---

## 📱 Flutter App Integration

### **Base Configuration**
```dart
// API Configuration
const String baseUrl = 'http://your-domain.com/api';
const Map<String, String> headers = {
  'Content-Type': 'application/json',
  'Accept': 'application/json',
  'Authorization': 'Bearer $token', // For authenticated requests
};
```

### **Error Handling**
- **200**: Success
- **201**: Created
- **400**: Bad Request
- **401**: Unauthorized
- **403**: Forbidden
- **404**: Not Found
- **422**: Validation Error
- **500**: Server Error

### **Pagination**
List endpoints support pagination:
```
?page=1&per_page=20
```

---

## 🎯 Summary

✅ **Total Endpoints**: 50+  
✅ **Authentication**: Complete  
✅ **User Management**: Complete  
✅ **Location Services**: Complete  
✅ **Driver Management**: Complete  
✅ **Vehicle Management**: Complete  
✅ **Route Management**: Complete  
✅ **Reservation System**: Complete  
✅ **Notification System**: Complete  
✅ **Ride History & Tracking**: Complete  

**Status**: 🚀 **100% READY FOR FLUTTER APP DEVELOPMENT**

---

*Generated on: December 2024*  
*API Version: 1.0*  
*Backend: Laravel 10.x with Sanctum*  
*Database: PostgreSQL with 32 tables*
