# 🚀 ABANG React Native API Endpoints Reference

## 📋 Base Configuration

**Base URL**: `http://10.3.25.7:8000/api`  
**Authentication**: Bearer Token (Sanctum)  
**Content-Type**: `application/json`  

---

## 🔧 Health Check Endpoints (Public)

### **Health Check**
```typescript
GET /api/health
```
**Response:**
```json
{
  "success": true,
  "message": "API is healthy",
  "data": {
    "status": "healthy",
    "timestamp": "2024-12-19T10:30:00.000000Z",
    "database": "connected",
    "cache": "connected",
    "version": "1.0.0",
    "environment": "local"
  }
}
```

### **Status Check**
```typescript
GET /api/status
```
**Response:**
```json
{
  "success": true,
  "message": "API is running",
  "data": {
    "status": "online",
    "timestamp": "2024-12-19T10:30:00.000000Z",
    "version": "1.0.0",
    "environment": "local"
  }
}
```

### **Ping**
```typescript
GET /api/ping
```
**Response:**
```json
{
  "success": true,
  "message": "pong",
  "data": {
    "timestamp": "2024-12-19T10:30:00.000000Z"
  }
}
```

### **API Info**
```typescript
GET /api/info
```
**Response:**
```json
{
  "success": true,
  "message": "ABANG API Information",
  "data": {
    "name": "ABANG Transportation API",
    "version": "1.0.0",
    "description": "API for ABANG transportation service between San Jose City and Cabanatuan",
    "environment": "local",
    "timestamp": "2024-12-19T10:30:00.000000Z",
    "endpoints": {
      "authentication": "/api/login, /api/register",
      "drivers": "/api/drivers",
      "reservations": "/api/reservations",
      "routes": "/api/routes",
      "vehicles": "/api/vehicles",
      "locations": "/api/locations",
      "notifications": "/api/notifications",
      "ride_history": "/api/ride-history"
    }
  }
}
```

---

## 🔐 Authentication Endpoints (Public)

### **User Registration**
```typescript
POST /api/register
```
**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+639123456789",
  "user_type": "passenger"
}
```

### **User Login**
```typescript
POST /api/login
```
**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

---

## 🔐 Authentication Endpoints (Protected)

### **User Logout**
```typescript
POST /api/logout
Headers: { Authorization: "Bearer {token}" }
```

### **Get Current User**
```typescript
GET /api/user
Headers: { Authorization: "Bearer {token}" }
```

---

## 👤 User Profile Management (Protected)

### **Get User Profile**
```typescript
GET /api/profile
Headers: { Authorization: "Bearer {token}" }
```

### **Update User Profile**
```typescript
PUT /api/profile
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "name": "John Doe Updated",
  "email": "john.updated@example.com",
  "phone": "+639123456789",
  "emergency_contact": "+639987654321",
  "address": "123 Main St, San Jose City"
}
```

### **Update Password**
```typescript
PUT /api/profile/password
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "current_password": "oldpassword123",
  "new_password": "newpassword123",
  "new_password_confirmation": "newpassword123"
}
```

### **Update Profile Picture**
```typescript
PUT /api/profile/avatar
Headers: { Authorization: "Bearer {token}" }
Content-Type: multipart/form-data
```
**Request Body:**
```json
{
  "profile_image": "file"
}
```

### **Update User Location**
```typescript
POST /api/profile/location
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 0,
  "heading": 0,
  "accuracy": 10
}
```

### **Delete Account**
```typescript
DELETE /api/profile
Headers: { Authorization: "Bearer {token}" }
```

---

## 🚗 Driver Management (Protected)

### **Get All Drivers**
```typescript
GET /api/drivers
Headers: { Authorization: "Bearer {token}" }
```

### **Get Driver by ID**
```typescript
GET /api/drivers/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Get Nearby Drivers**
```typescript
GET /api/drivers/nearby?latitude=15.7900&longitude=121.0000&radius=10
Headers: { Authorization: "Bearer {token}" }
```

### **Get Driver Locations**
```typescript
GET /api/drivers/locations
Headers: { Authorization: "Bearer {token}" }
```

### **Update Driver Location**
```typescript
POST /api/drivers/location
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 25,
  "heading": 90,
  "accuracy": 5
}
```

### **Get Driver Statistics**
```typescript
GET /api/drivers/statistics
Headers: { Authorization: "Bearer {token}" }
```

### **Clear Driver Cache**
```typescript
POST /api/drivers/clear-cache
Headers: { Authorization: "Bearer {token}" }
```

---

## 🚌 Vehicle Management (Protected)

### **Get All Vehicles**
```typescript
GET /api/vehicles
Headers: { Authorization: "Bearer {token}" }
```

### **Create Vehicle**
```typescript
POST /api/vehicles
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "driver_id": 1,
  "vehicle_type": "Modern Jeepney",
  "plate_number": "ABC-1234",
  "model": "Toyota Hiace",
  "color": "Blue",
  "capacity": 20,
  "status": "active",
  "features": {"aircon": true, "wifi": false},
  "registration_date": "2024-01-01",
  "insurance_expiry": "2024-12-31",
  "notes": "Regular maintenance",
  "body_number": "B001"
}
```

### **Get Vehicle by ID**
```typescript
GET /api/vehicles/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Update Vehicle**
```typescript
PUT /api/vehicles/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Delete Vehicle**
```typescript
DELETE /api/vehicles/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Get Available Vehicles**
```typescript
GET /api/vehicles/available
Headers: { Authorization: "Bearer {token}" }
```

### **Get Vehicles by Status**
```typescript
GET /api/vehicles/status/{status}
Headers: { Authorization: "Bearer {token}" }
```
**Status Options:** `active`, `inactive`, `maintenance`, `available`, `in_use`

---

## 🛣️ Route Management (Protected)

### **Get All Routes**
```typescript
GET /api/routes
Headers: { Authorization: "Bearer {token}" }
```

### **Create Route**
```typescript
POST /api/routes
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "name": "San Jose to Cabanatuan",
  "origin_location_id": 1,
  "destination_location_id": 2,
  "fare_amount": 25.00,
  "estimated_duration": 45,
  "distance_km": 35.5,
  "is_active": true,
  "description": "Regular route between cities"
}
```

### **Get Route by ID**
```typescript
GET /api/routes/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Update Route**
```typescript
PUT /api/routes/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Delete Route**
```typescript
DELETE /api/routes/{id}
Headers: { Authorization: "Bearer {token}" }
```

---

## 📍 Location Management (Protected)

### **Get All Locations**
```typescript
GET /api/locations
Headers: { Authorization: "Bearer {token}" }
```

### **Get Location by ID**
```typescript
GET /api/locations/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Get Nearby Locations**
```typescript
GET /api/locations/nearby?latitude=15.7900&longitude=121.0000&radius_km=10
Headers: { Authorization: "Bearer {token}" }
```

### **Save User Location**
```typescript
POST /api/location/save
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "name": "Home",
  "address": "123 Main St, San Jose City",
  "latitude": 15.7900,
  "longitude": 121.0000,
  "is_favorite": true
}
```

### **Get Saved Locations**
```typescript
GET /api/location/saved
Headers: { Authorization: "Bearer {token}" }
```

### **Update Saved Location**
```typescript
PUT /api/location/saved/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Delete Saved Location**
```typescript
DELETE /api/location/saved/{id}
Headers: { Authorization: "Bearer {token}" }
```

---

## 🎫 Reservation Management (Protected)

### **Get All Reservations**
```typescript
GET /api/reservations
Headers: { Authorization: "Bearer {token}" }
```

### **Create Reservation**
```typescript
POST /api/reservations
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "route_id": 1,
  "pickup_latitude": 15.7900,
  "pickup_longitude": 121.0000,
  "dropoff_latitude": 15.8000,
  "dropoff_longitude": 121.0100,
  "pickup_address": "San Jose City Terminal",
  "dropoff_address": "Cabanatuan City Terminal",
  "passengers_on_board": 1,
  "special_instructions": "Please call when arriving"
}
```

### **Get User Reservations**
```typescript
GET /api/reservations/user
Headers: { Authorization: "Bearer {token}" }
```

### **Get Reservation by ID**
```typescript
GET /api/reservations/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Update Reservation Status**
```typescript
PUT /api/reservations/{id}/status
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "status": "accepted"
}
```
**Status Options:** `pending`, `accepted`, `in_progress`, `completed`, `cancelled`, `no_show`

### **Cancel Reservation**
```typescript
POST /api/reservations/{id}/cancel
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "cancellation_reason": "Change of plans"
}
```

### **Get Reservation Statistics**
```typescript
GET /api/reservations/statistics
Headers: { Authorization: "Bearer {token}" }
```

---

## 🔔 Notification Management (Protected)

### **Get All Notifications**
```typescript
GET /api/notifications
Headers: { Authorization: "Bearer {token}" }
```

### **Get Unread Notifications**
```typescript
GET /api/notifications/unread
Headers: { Authorization: "Bearer {token}" }
```

### **Get Unread Count**
```typescript
GET /api/notifications/unread-count
Headers: { Authorization: "Bearer {token}" }
```

### **Get Notification by ID**
```typescript
GET /api/notifications/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Mark Notification as Read**
```typescript
PUT /api/notifications/{id}/read
Headers: { Authorization: "Bearer {token}" }
```

### **Mark All Notifications as Read**
```typescript
PUT /api/notifications/read-all
Headers: { Authorization: "Bearer {token}" }
```

### **Delete Notification**
```typescript
DELETE /api/notifications/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Clear All Notifications**
```typescript
DELETE /api/notifications
Headers: { Authorization: "Bearer {token}" }
```

---

## 📊 Ride History & Tracking (Protected)

### **Get Ride History**
```typescript
GET /api/ride-history
Headers: { Authorization: "Bearer {token}" }
```

### **Get Ride History Statistics**
```typescript
GET /api/ride-history/statistics
Headers: { Authorization: "Bearer {token}" }
```

### **Get Ride History by Date Range**
```typescript
GET /api/ride-history/date-range?start_date=2024-01-01&end_date=2024-12-31
Headers: { Authorization: "Bearer {token}" }
```

### **Get Ride History by ID**
```typescript
GET /api/ride-history/{id}
Headers: { Authorization: "Bearer {token}" }
```

### **Get Ride Tracking Points**
```typescript
GET /api/ride-tracking/{reservation_id}
Headers: { Authorization: "Bearer {token}" }
```

### **Create Tracking Point**
```typescript
POST /api/ride-tracking
Headers: { Authorization: "Bearer {token}" }
```
**Request Body:**
```json
{
  "reservation_id": 1,
  "latitude": 15.7900,
  "longitude": 121.0000,
  "speed": 25,
  "heading": 90,
  "recorded_at": "2024-12-19T10:30:00.000000Z"
}
```

---

## 🔄 Legacy API Endpoints (Protected)

### **Legacy Driver Endpoints**
```typescript
GET /api/v1/drivers
POST /api/v1/drivers
GET /api/v1/drivers/{id}
PUT /api/v1/drivers/{id}
DELETE /api/v1/drivers/{id}
```

### **Legacy Reservation Endpoints**
```typescript
GET /api/v1/reservations
POST /api/v1/reservations
GET /api/v1/reservations/{id}
PUT /api/v1/reservations/{id}
DELETE /api/v1/reservations/{id}
```

---

## 🛠️ React Native Implementation Example

### **API Client Setup**
```typescript
// apiClient.ts
import axios from 'axios';

const API_BASE_URL = 'http://10.3.25.7:8000/api';

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
  },
});

// Request interceptor for auth token
apiClient.interceptors.request.use(
  async (config) => {
    const token = await AsyncStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

export default apiClient;
```

### **Health Check Service**
```typescript
// healthService.ts
import apiClient from './apiClient';

export const healthService = {
  checkHealth: () => apiClient.get('/health'),
  checkStatus: () => apiClient.get('/status'),
  ping: () => apiClient.get('/ping'),
  getInfo: () => apiClient.get('/info'),
};
```

### **Authentication Service**
```typescript
// authService.ts
import apiClient from './apiClient';

export const authService = {
  login: (email: string, password: string) => 
    apiClient.post('/login', { email, password }),
  
  register: (userData: any) => 
    apiClient.post('/register', userData),
  
  logout: () => 
    apiClient.post('/logout'),
  
  getCurrentUser: () => 
    apiClient.get('/user'),
};
```

### **Driver Service**
```typescript
// driverService.ts
import apiClient from './apiClient';

export const driverService = {
  getDrivers: () => apiClient.get('/drivers'),
  getDriver: (id: number) => apiClient.get(`/drivers/${id}`),
  getNearbyDrivers: (latitude: number, longitude: number, radius: number = 10) =>
    apiClient.get(`/drivers/nearby?latitude=${latitude}&longitude=${longitude}&radius=${radius}`),
  updateLocation: (locationData: any) => 
    apiClient.post('/drivers/location', locationData),
  getStatistics: () => apiClient.get('/drivers/statistics'),
};
```

### **Reservation Service**
```typescript
// reservationService.ts
import apiClient from './apiClient';

export const reservationService = {
  getReservations: () => apiClient.get('/reservations'),
  createReservation: (reservationData: any) => 
    apiClient.post('/reservations', reservationData),
  getUserReservations: () => apiClient.get('/reservations/user'),
  getReservation: (id: number) => apiClient.get(`/reservations/${id}`),
  updateStatus: (id: number, status: string) => 
    apiClient.put(`/reservations/${id}/status`, { status }),
  cancelReservation: (id: number, reason: string) => 
    apiClient.post(`/reservations/${id}/cancel`, { cancellation_reason: reason }),
};
```

---

## 📱 Usage in React Native Components

### **Health Check Component**
```typescript
import React, { useEffect, useState } from 'react';
import { View, Text } from 'react-native';
import { healthService } from '../services/healthService';

const HealthCheck = () => {
  const [health, setHealth] = useState(null);

  useEffect(() => {
    const checkHealth = async () => {
      try {
        const response = await healthService.checkHealth();
        setHealth(response.data);
      } catch (error) {
        console.error('Health check failed:', error);
      }
    };

    checkHealth();
  }, []);

  return (
    <View>
      <Text>API Status: {health?.data?.status}</Text>
      <Text>Database: {health?.data?.database}</Text>
      <Text>Cache: {health?.data?.cache}</Text>
    </View>
  );
};
```

### **Login Component**
```typescript
import React, { useState } from 'react';
import { View, TextInput, Button, Alert } from 'react-native';
import { authService } from '../services/authService';

const LoginScreen = () => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  const handleLogin = async () => {
    try {
      const response = await authService.login(email, password);
      const { token, user } = response.data.data;
      
      // Store token
      await AsyncStorage.setItem('auth_token', token);
      
      // Navigate to main app
      // navigation.navigate('Main');
      
    } catch (error) {
      Alert.alert('Login Failed', error.response?.data?.message || 'An error occurred');
    }
  };

  return (
    <View>
      <TextInput
        placeholder="Email"
        value={email}
        onChangeText={setEmail}
        keyboardType="email-address"
      />
      <TextInput
        placeholder="Password"
        value={password}
        onChangeText={setPassword}
        secureTextEntry
      />
      <Button title="Login" onPress={handleLogin} />
    </View>
  );
};
```

---

## 🎯 Summary

Your ABANG API now includes:

✅ **Health Check Endpoints** - Fixed the 404 errors  
✅ **Complete Authentication System** - Login, register, logout  
✅ **User Profile Management** - Full CRUD operations  
✅ **Driver Management** - Location tracking, statistics  
✅ **Vehicle Management** - Fleet management for operators  
✅ **Route Management** - Route CRUD operations  
✅ **Location Services** - Saved locations, nearby search  
✅ **Reservation System** - Complete booking workflow  
✅ **Notification System** - Real-time notifications  
✅ **Ride History & Tracking** - Complete ride tracking  

All endpoints are now ready for your React Native app integration!

---

*Base URL: `http://10.3.25.7:8000/api`*  
*Last Updated: December 2024*
