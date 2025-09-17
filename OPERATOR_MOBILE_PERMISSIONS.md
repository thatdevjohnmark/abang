# 🚌 ABANG Operator Mobile App Permissions

## 📱 **Operator Mobile App Features & Permissions**

Based on the ABANG Transportation System database schema and permission structure, here are the specific permissions and features that can be implemented in the Operator mobile app:

---

## 🔐 **Core Operator Permissions**

### **1. System Access**
- ✅ `system_access` - Basic system access
- ✅ `view_dashboard` - Access to operator dashboard

### **2. Driver Management**
- ✅ `manage_operator_drivers` - Manage drivers under this operator
  - Add new drivers
  - Edit driver profiles
  - Deactivate/reactivate drivers
  - View driver performance
  - Assign drivers to vehicles

### **3. Vehicle Management**
- ✅ `manage_vehicles` - Manage vehicles for this operator
  - Add new vehicles
  - Edit vehicle information
  - Update vehicle status (active/inactive)
  - Assign vehicles to drivers
  - Track vehicle maintenance

### **4. Route Management**
- ✅ `manage_routes` - Manage routes for this operator
  - Create new routes
  - Edit existing routes
  - Set route schedules
  - Manage route pricing
  - Update route status

### **5. Reservation Management**
- ✅ `view_operator_reservations` - View reservations for this operator's drivers
  - View all reservations for operator's drivers
  - Filter reservations by date, driver, route
  - Monitor reservation status
  - Handle reservation disputes

### **6. Reports & Analytics**
- ✅ `operator_reports` - View reports for this operator
  - Daily/weekly/monthly revenue reports
  - Driver performance reports
  - Vehicle utilization reports
  - Route profitability analysis
  - Customer satisfaction metrics

---

## 📱 **Mobile App Implementation Features**

### **🏠 Dashboard Features**
```typescript
interface OperatorDashboard {
  // Quick Stats
  totalDrivers: number;
  activeDrivers: number;
  totalVehicles: number;
  activeVehicles: number;
  todayReservations: number;
  todayRevenue: number;
  
  // Recent Activity
  recentReservations: Reservation[];
  driverStatusUpdates: DriverStatus[];
  vehicleMaintenanceAlerts: VehicleAlert[];
  
  // Quick Actions
  quickActions: QuickAction[];
}
```

### **👥 Driver Management Features**
```typescript
interface DriverManagement {
  // Driver List
  drivers: Driver[];
  
  // Driver Actions
  addDriver: (driverData: DriverData) => Promise<Driver>;
  editDriver: (driverId: string, updates: Partial<Driver>) => Promise<Driver>;
  deactivateDriver: (driverId: string) => Promise<void>;
  activateDriver: (driverId: string) => Promise<void>;
  
  // Driver Details
  viewDriverProfile: (driverId: string) => Promise<Driver>;
  viewDriverPerformance: (driverId: string) => Promise<DriverPerformance>;
  viewDriverReservations: (driverId: string) => Promise<Reservation[]>;
  
  // Driver Assignment
  assignVehicle: (driverId: string, vehicleId: string) => Promise<void>;
  assignRoute: (driverId: string, routeId: string) => Promise<void>;
}
```

### **🚗 Vehicle Management Features**
```typescript
interface VehicleManagement {
  // Vehicle List
  vehicles: Vehicle[];
  
  // Vehicle Actions
  addVehicle: (vehicleData: VehicleData) => Promise<Vehicle>;
  editVehicle: (vehicleId: string, updates: Partial<Vehicle>) => Promise<Vehicle>;
  updateVehicleStatus: (vehicleId: string, status: VehicleStatus) => Promise<void>;
  
  // Vehicle Details
  viewVehicleDetails: (vehicleId: string) => Promise<Vehicle>;
  viewVehicleMaintenance: (vehicleId: string) => Promise<MaintenanceRecord[]>;
  viewVehicleReservations: (vehicleId: string) => Promise<Reservation[]>;
  
  // Vehicle Assignment
  assignDriver: (vehicleId: string, driverId: string) => Promise<void>;
  unassignDriver: (vehicleId: string) => Promise<void>;
}
```

### **🛣️ Route Management Features**
```typescript
interface RouteManagement {
  // Route List
  routes: Route[];
  
  // Route Actions
  createRoute: (routeData: RouteData) => Promise<Route>;
  editRoute: (routeId: string, updates: Partial<Route>) => Promise<Route>;
  updateRouteStatus: (routeId: string, status: RouteStatus) => Promise<void>;
  
  // Route Details
  viewRouteDetails: (routeId: string) => Promise<Route>;
  viewRouteSchedule: (routeId: string) => Promise<RouteSchedule>;
  viewRouteReservations: (routeId: string) => Promise<Reservation[]>;
  
  // Route Pricing
  updateRoutePricing: (routeId: string, pricing: RoutePricing) => Promise<void>;
  setRouteSchedule: (routeId: string, schedule: RouteSchedule) => Promise<void>;
}
```

### **📋 Reservation Management Features**
```typescript
interface ReservationManagement {
  // Reservation List
  reservations: Reservation[];
  
  // Filtering & Search
  filterReservations: (filters: ReservationFilters) => Promise<Reservation[]>;
  searchReservations: (query: string) => Promise<Reservation[]>;
  
  // Reservation Details
  viewReservationDetails: (reservationId: string) => Promise<Reservation>;
  viewReservationHistory: (driverId: string) => Promise<Reservation[]>;
  
  // Reservation Actions
  handleReservationDispute: (reservationId: string, dispute: DisputeData) => Promise<void>;
  updateReservationStatus: (reservationId: string, status: ReservationStatus) => Promise<void>;
}
```

### **📊 Reports & Analytics Features**
```typescript
interface ReportsAnalytics {
  // Revenue Reports
  getDailyRevenue: (date: string) => Promise<RevenueReport>;
  getWeeklyRevenue: (week: string) => Promise<RevenueReport>;
  getMonthlyRevenue: (month: string) => Promise<RevenueReport>;
  
  // Driver Performance
  getDriverPerformance: (driverId: string, period: string) => Promise<DriverPerformance>;
  getAllDriversPerformance: (period: string) => Promise<DriverPerformance[]>;
  
  // Vehicle Reports
  getVehicleUtilization: (vehicleId: string, period: string) => Promise<VehicleUtilization>;
  getMaintenanceReports: (period: string) => Promise<MaintenanceReport[]>;
  
  // Route Analytics
  getRouteProfitability: (routeId: string, period: string) => Promise<RouteProfitability>;
  getRoutePerformance: (period: string) => Promise<RoutePerformance[]>;
  
  // Customer Satisfaction
  getCustomerSatisfaction: (period: string) => Promise<CustomerSatisfaction>;
  getDriverRatings: (period: string) => Promise<DriverRating[]>;
}
```

---

## 🔌 **API Endpoints for Operator Mobile App**

### **Authentication**
```typescript
// Login
POST /api/login
{
  "email": "operator1@abang.com",
  "password": "operator123"
}

// Get User Profile
GET /api/user
Authorization: Bearer {token}
```

### **Driver Management**
```typescript
// Get all drivers for operator
GET /api/drivers
Authorization: Bearer {token}

// Get driver details
GET /api/drivers/{id}
Authorization: Bearer {token}

// Update driver
PUT /api/drivers/{id}
Authorization: Bearer {token}

// Get driver statistics
GET /api/drivers/statistics
Authorization: Bearer {token}
```

### **Vehicle Management**
```typescript
// Get all vehicles
GET /api/vehicles
Authorization: Bearer {token}

// Create vehicle
POST /api/vehicles
Authorization: Bearer {token}

// Update vehicle
PUT /api/vehicles/{id}
Authorization: Bearer {token}

// Get available vehicles
GET /api/vehicles/available
Authorization: Bearer {token}
```

### **Route Management**
```typescript
// Get all routes
GET /api/routes
Authorization: Bearer {token}

// Create route
POST /api/routes
Authorization: Bearer {token}

// Update route
PUT /api/routes/{id}
Authorization: Bearer {token}

// Get route details
GET /api/routes/{id}
Authorization: Bearer {token}
```

### **Reservation Management**
```typescript
// Get operator reservations
GET /api/reservations
Authorization: Bearer {token}

// Get reservation details
GET /api/reservations/{id}
Authorization: Bearer {token}

// Update reservation status
PUT /api/reservations/{id}/status
Authorization: Bearer {token}

// Get reservation statistics
GET /api/reservations/statistics
Authorization: Bearer {token}
```

### **Reports & Analytics**
```typescript
// Get ride history
GET /api/ride-history
Authorization: Bearer {token}

// Get ride statistics
GET /api/ride-history/statistics
Authorization: Bearer {token}

// Get date range reports
GET /api/ride-history/date-range
Authorization: Bearer {token}
```

---

## 🎯 **Mobile App Screens & Navigation**

### **Main Navigation Structure**
```
Operator App
├── 🏠 Dashboard
│   ├── Overview Stats
│   ├── Recent Activity
│   └── Quick Actions
├── 👥 Drivers
│   ├── Driver List
│   ├── Add Driver
│   ├── Driver Details
│   └── Driver Performance
├── 🚗 Vehicles
│   ├── Vehicle List
│   ├── Add Vehicle
│   ├── Vehicle Details
│   └── Maintenance
├── 🛣️ Routes
│   ├── Route List
│   ├── Create Route
│   ├── Route Details
│   └── Route Schedule
├── 📋 Reservations
│   ├── Reservation List
│   ├── Reservation Details
│   └── Reservation History
├── 📊 Reports
│   ├── Revenue Reports
│   ├── Driver Performance
│   ├── Vehicle Reports
│   └── Route Analytics
└── ⚙️ Settings
    ├── Profile Settings
    ├── Notification Settings
    └── App Settings
```

---

## 🔒 **Permission-Based Feature Access**

### **Feature Access Matrix**
| Feature | Permission Required | Mobile App Access |
|---------|-------------------|-------------------|
| Dashboard | `view_dashboard` | ✅ Full Access |
| Driver Management | `manage_operator_drivers` | ✅ Full Access |
| Vehicle Management | `manage_vehicles` | ✅ Full Access |
| Route Management | `manage_routes` | ✅ Full Access |
| View Reservations | `view_operator_reservations` | ✅ Full Access |
| Reports & Analytics | `operator_reports` | ✅ Full Access |
| System Settings | `system_settings` | ❌ No Access |
| Manage All Users | `manage_users` | ❌ No Access |
| View All Reservations | `view_all_reservations` | ❌ No Access |

---

## 📱 **Mobile App Implementation Notes**

### **1. Authentication Flow**
```typescript
// Check user permissions on login
const checkOperatorPermissions = async (user: User) => {
  const permissions = [
    'system_access',
    'view_dashboard',
    'manage_operator_drivers',
    'manage_vehicles',
    'manage_routes',
    'view_operator_reservations',
    'operator_reports'
  ];
  
  // Verify user has operator role
  if (user.user_type !== 'operator') {
    throw new Error('Access denied: Operator role required');
  }
  
  return permissions;
};
```

### **2. Permission-Based UI**
```typescript
// Show/hide features based on permissions
const OperatorScreen = () => {
  const { user } = useAuth();
  
  return (
    <View>
      {user.permissions.includes('manage_operator_drivers') && (
        <DriverManagementSection />
      )}
      {user.permissions.includes('manage_vehicles') && (
        <VehicleManagementSection />
      )}
      {user.permissions.includes('manage_routes') && (
        <RouteManagementSection />
      )}
      {user.permissions.includes('view_operator_reservations') && (
        <ReservationManagementSection />
      )}
      {user.permissions.includes('operator_reports') && (
        <ReportsSection />
      )}
    </View>
  );
};
```

### **3. API Error Handling**
```typescript
// Handle permission errors
const handleApiError = (error: any) => {
  if (error.status === 403) {
    // Permission denied
    showError('You do not have permission to perform this action');
  } else if (error.status === 401) {
    // Unauthorized
    redirectToLogin();
  } else {
    // Other errors
    showError('An error occurred. Please try again.');
  }
};
```

---

## 🚀 **Development Priority**

### **Phase 1: Core Features**
1. ✅ Authentication & Login
2. ✅ Dashboard Overview
3. ✅ Driver Management
4. ✅ Vehicle Management

### **Phase 2: Extended Features**
1. ✅ Route Management
2. ✅ Reservation Management
3. ✅ Basic Reports

### **Phase 3: Advanced Features**
1. ✅ Advanced Analytics
2. ✅ Real-time Notifications
3. ✅ Offline Support
4. ✅ Push Notifications

---

## 📋 **Testing Checklist**

### **Permission Testing**
- [ ] Login with operator credentials
- [ ] Verify operator role assignment
- [ ] Test all operator permissions
- [ ] Verify restricted access to other roles
- [ ] Test permission-based UI rendering

### **Feature Testing**
- [ ] Driver management operations
- [ ] Vehicle management operations
- [ ] Route management operations
- [ ] Reservation viewing
- [ ] Reports generation
- [ ] Dashboard functionality

### **API Testing**
- [ ] All operator endpoints accessible
- [ ] Proper authentication required
- [ ] Permission validation working
- [ ] Error handling implemented
- [ ] Data validation working

---

*This document provides a comprehensive guide for implementing operator permissions in the ABANG mobile app, ensuring proper access control and feature availability based on the operator role.*
