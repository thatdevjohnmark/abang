# Operator Dashboard with Map Feature

## Overview
The operator dashboard provides a comprehensive view of all drivers assigned to a specific operator, including real-time location tracking on an interactive map.

## Features

### 1. Dashboard Statistics
- **Total Drivers**: Count of all drivers assigned to the operator
- **Active Drivers**: Count of drivers with 'active' status
- **Online Drivers**: Count of drivers currently sharing their location
- **Inactive Drivers**: Count of drivers with 'inactive' status

### 2. Interactive Map
- **Real-time Location Tracking**: Shows drivers' current locations on an interactive map
- **Color-coded Markers**: 
  - 🟢 Green: Active drivers
  - 🟡 Yellow: Inactive drivers
  - 🔴 Red: Banned drivers
  - ⚪ Gray: Offline drivers
- **Driver Information Popups**: Click on markers to see driver details
- **Auto-refresh**: Map updates every 15 seconds automatically
- **Manual Refresh**: Click "Refresh Map" button to update immediately
- **Driver Count**: Shows number of drivers currently displayed on the map

### 3. Driver Management Table
- **Search & Filter**: Search by name, email, or phone number
- **Status Filtering**: Filter by active, inactive, or banned status
- **Driver Details**: View profile, contact info, vehicle details, status, location, and rating
- **Quick Actions**: View driver details or history via modal popups

## How to Access

### Login Credentials
- **Email**: operator@gmail.com
- **Password**: password

### Access URL
```
http://localhost:8000/operator/dashboard
```

## Map Features

### Marker Information
Each driver marker on the map shows:
- Driver name
- Current status (Active/Inactive/Banned)
- GPS coordinates
- Quick link to view detailed driver information

### Map Controls
- **Zoom**: Use mouse wheel or zoom controls
- **Pan**: Click and drag to move around the map
- **Fit to Drivers**: Map automatically adjusts to show all online drivers
- **Refresh**: Manual refresh button for immediate updates

### Real-time Updates
- Map refreshes automatically every 15 seconds
- Only shows drivers who are currently online and sharing location
- Driver count updates in real-time
- Status changes are reflected immediately

## Technical Implementation

### Map Technology
- **Leaflet.js**: Open-source mapping library
- **OpenStreetMap**: Free map tiles
- **Custom Markers**: Color-coded based on driver status
- **Responsive Design**: Works on desktop and mobile devices

### Data Sources
- Driver locations from `user_locations` table
- Driver information from `users` table
- Vehicle information from `driver_vehicles` table
- Operator assignments via `operator_id` field

### Security
- **Operator Middleware**: Ensures only operators can access
- **Role-based Access**: Restricted to users with 'operator' role
- **Data Filtering**: Only shows drivers assigned to the logged-in operator

## Troubleshooting

### Map Not Loading
1. Check internet connection (requires OpenStreetMap tiles)
2. Ensure JavaScript is enabled
3. Check browser console for errors

### No Drivers Showing
1. Verify drivers are assigned to the operator
2. Check if drivers have location data
3. Ensure drivers are online and sharing location

### Location Not Updating
1. Check if drivers are actively using the mobile app
2. Verify location permissions are granted
3. Check database for recent location updates

## Future Enhancements
- Driver route history tracking
- Geofencing alerts
- Driver performance metrics
- Real-time messaging with drivers
- Advanced filtering options
- Export functionality for reports
