# ABANG Mobile App Development Plan

## Project Overview
**App Name**: ABANG - Transportation Service Mobile App  
**Platform**: Flutter (iOS & Android)  
**Backend**: Laravel API (already implemented)  
**Service Type**: Modern Jeepney Transportation between San Jose City and Cabanatuan

## Backend API Endpoints (Already Available)

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - User registration  
- `POST /api/logout` - User logout (requires auth)

### User Management
- `GET /api/profile` - Get user profile (requires auth)
- `PUT /api/profile` - Update user profile (requires auth)

### Locations & Routes
- `GET /api/locations` - Get all locations
- `GET /api/routes` - Get all routes
- `GET /api/routes/{id}` - Get specific route details

### Drivers & Vehicles
- `GET /api/drivers` - Get all active drivers
- `GET /api/drivers/{id}` - Get specific driver details
- `GET /api/drivers/location` - Get real-time driver locations

### Reservations
- `GET /api/reservations` - Get user's reservations (requires auth)
- `POST /api/reservations` - Create new reservation (requires auth)
- `GET /api/reservations/{id}` - Get reservation details (requires auth)
- `PUT /api/reservations/{id}/cancel` - Cancel reservation (requires auth)

### Real-time Updates
- `POST /api/location/update` - Update user location (requires auth)
- `GET /api/reservations/{id}/track` - Track reservation status (requires auth)

## Mobile App Features & Screens

### 1. Authentication Module
**Screens:**
- Splash Screen
- Login Screen
- Registration Screen
- Forgot Password Screen

**Key Features:**
- Email/password authentication
- Token-based session management
- Secure storage of auth tokens
- Auto-login functionality

### 2. Home & Navigation Module
**Screens:**
- Home Dashboard
- Bottom Navigation Bar
- Side Menu/Drawer

**Key Features:**
- Quick access to main features
- User profile display
- Notifications center
- Settings access

### 3. Route & Location Module
**Screens:**
- Route List Screen
- Route Details Screen
- Location Picker Screen
- Map View Screen

**Key Features:**
- Display available routes (San Jose City ↔ Cabanatuan)
- Route details with pricing and schedule
- Location selection with map integration
- Real-time route status

### 4. Reservation Module
**Screens:**
- Create Reservation Screen
- Reservation List Screen
- Reservation Details Screen
- Reservation History Screen

**Key Features:**
- Book rides with date/time selection
- Multiple passenger support
- Fare calculation
- Reservation confirmation
- Cancellation functionality

### 5. Driver Tracking Module
**Screens:**
- Driver Map Screen
- Driver List Screen
- Driver Details Screen

**Key Features:**
- Real-time driver location tracking
- Driver information display
- Vehicle details (Modern Jeepney only)
- Driver rating system

### 6. Profile & Settings Module
**Screens:**
- User Profile Screen
- Edit Profile Screen
- Settings Screen
- Saved Locations Screen

**Key Features:**
- Profile management
- Saved favorite locations
- App preferences
- Notification settings

## Technical Architecture

### 1. State Management
**Recommended**: Provider or Riverpod
- User authentication state
- Reservation state
- Location state
- Driver tracking state

### 2. API Integration
**HTTP Client**: Dio or http package
- Centralized API service
- Token management
- Error handling
- Request/response interceptors

### 3. Local Storage
**Packages**: shared_preferences, hive, or sqflite
- User authentication tokens
- User preferences
- Offline data caching
- Saved locations

### 4. Maps Integration
**Package**: google_maps_flutter
- Real-time driver tracking
- Route visualization
- Location picker
- Distance calculation

### 5. Real-time Updates
**Options**: WebSocket or polling
- Driver location updates
- Reservation status changes
- Push notifications

## Database Schema (Mobile App)

### Local Database Tables
```sql
-- User Profile
users (
  id, name, email, phone, user_type, 
  profile_image, rating, created_at
)

-- Saved Locations
saved_locations (
  id, user_id, name, address, 
  latitude, longitude, is_favorite
)

-- Reservations (Local Cache)
reservations (
  id, user_id, route_id, driver_id,
  pickup_location, dropoff_location,
  passenger_count, fare, status,
  scheduled_time, created_at
)

-- Driver Locations (Real-time)
driver_locations (
  id, driver_id, latitude, longitude,
  vehicle_info, status, last_updated
)
```

## UI/UX Design Guidelines

### Color Scheme
- **Primary**: #1976D2 (Blue)
- **Secondary**: #FFC107 (Amber)
- **Success**: #4CAF50 (Green)
- **Error**: #F44336 (Red)
- **Background**: #FAFAFA (Light Gray)

### Typography
- **Headings**: Roboto Bold
- **Body Text**: Roboto Regular
- **Buttons**: Roboto Medium

### Design Patterns
- Material Design 3 principles
- Consistent spacing (8dp grid)
- Rounded corners (12dp radius)
- Elevation shadows
- Responsive layouts

## Development Phases

### Phase 1: Foundation (Week 1-2)
- [ ] Project setup and configuration
- [ ] Authentication module
- [ ] Basic navigation structure
- [ ] API service layer
- [ ] Local storage setup

### Phase 2: Core Features (Week 3-4)
- [ ] Route listing and details
- [ ] Location services integration
- [ ] Reservation creation
- [ ] User profile management
- [ ] Basic map integration

### Phase 3: Advanced Features (Week 5-6)
- [ ] Real-time driver tracking
- [ ] Reservation management
- [ ] Push notifications
- [ ] Offline functionality
- [ ] Error handling improvements

### Phase 4: Polish & Testing (Week 7-8)
- [ ] UI/UX refinements
- [ ] Performance optimization
- [ ] Testing (unit, widget, integration)
- [ ] Bug fixes
- [ ] App store preparation

## API Response Formats

### Authentication Response
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "+1234567890",
      "user_type": "passenger",
      "rating": 4.5
    },
    "token": "1|abc123...",
    "token_type": "Bearer"
  }
}
```

### Route Response
```json
{
  "success": true,
  "message": "Routes retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "San Jose City to Cabanatuan",
      "origin_location": {
        "id": 1,
        "name": "San Jose City",
        "address": "San Jose City, Nueva Ecija",
        "latitude": 15.7900,
        "longitude": 121.0000
      },
      "destination_location": {
        "id": 2,
        "name": "Cabanatuan City",
        "address": "Cabanatuan City, Nueva Ecija",
        "latitude": 15.4900,
        "longitude": 120.9700
      },
      "fare": 50.00,
      "estimated_duration": "45 minutes"
    }
  ]
}
```

### Driver Location Response
```json
{
  "success": true,
  "message": "Driver locations retrieved successfully",
  "data": [
    {
      "id": 1,
      "driver": {
        "id": 1,
        "name": "Driver Name",
        "phone": "+1234567890",
        "rating": 4.8
      },
      "vehicle": {
        "id": 1,
        "plate_number": "ABC123",
        "vehicle_type": "Modern Jeepney",
        "capacity": 18
      },
      "location": {
        "latitude": 15.7900,
        "longitude": 121.0000,
        "last_updated": "2024-01-15T10:30:00Z"
      },
      "status": "available"
    }
  ]
}
```

## Testing Strategy

### Unit Tests
- API service methods
- Authentication logic
- Data models
- Utility functions

### Widget Tests
- UI components
- Form validation
- Navigation flows
- State management

### Integration Tests
- End-to-end user flows
- API integration
- Database operations
- Real-time features

## Deployment Checklist

### Pre-release
- [ ] Code review completed
- [ ] All tests passing
- [ ] Performance testing done
- [ ] Security audit completed
- [ ] Documentation updated

### App Store Preparation
- [ ] App icons and screenshots
- [ ] App description and metadata
- [ ] Privacy policy
- [ ] Terms of service
- [ ] Version management

### Post-release
- [ ] Monitoring setup
- [ ] Analytics integration
- [ ] User feedback collection
- [ ] Bug tracking system

## Next Steps for Development Team

1. **Review this plan** and confirm all requirements
2. **Set up Flutter development environment**
3. **Create project structure** following the outlined architecture
4. **Start with Phase 1** - Foundation setup
5. **Implement authentication** first as it's required for most features
6. **Test API integration** with the existing Laravel backend
7. **Follow the development phases** sequentially
8. **Regular communication** with backend team for API changes

## Contact Information
- **Backend API Base URL**: `http://your-domain.com/api`
- **API Documentation**: Available in Laravel routes
- **Authentication**: Bearer token in Authorization header
- **Content-Type**: application/json for all requests

---

**Note**: This plan assumes the Laravel backend is fully functional. Any missing API endpoints should be implemented on the backend before mobile development begins. 