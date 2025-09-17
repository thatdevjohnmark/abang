# 🚀 ABANG Transport Management System - Database Schema

## 📊 Overview

**Database Type**: PostgreSQL  
**Database Name**: postgres  
**Total Tables**: 32  
**Architecture**: Multi-tenant, Real-time, Role-based Access Control  

---

## 🏗️ Core System Architecture

### 🎯 Business Logic Flow
```
Users → Vehicles → Routes → Reservations → Tracking → History
  ↓        ↓         ↓          ↓           ↓         ↓
Profiles → Fleet → Locations → Bookings → GPS → Reports
```

---

## 📋 Table Structure & Relationships

### 👥 **User Management System**

#### `users` - Central User Registry
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `name` | varchar(255) | NOT NULL | Full name |
| `email` | varchar(255) | UNIQUE, NOT NULL | Email address |
| `email_verified_at` | timestamp | NULLABLE | Email verification timestamp |
| `password` | varchar(255) | NOT NULL | Hashed password |
| `profile_image` | varchar(255) | NULLABLE | Profile photo path |
| `phone` | varchar(255) | NULLABLE | Phone number |
| `user_type` | enum | NOT NULL | **driver, passenger, operator, superadmin** |
| `status` | enum | DEFAULT 'active' | **active, inactive, banned, pending** |
| `emergency_contact` | varchar(255) | NULLABLE | Emergency contact |
| `address` | text | NULLABLE | Full address |
| `remember_token` | varchar(100) | NULLABLE | Remember me token |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Indexes:**
- `users_email_index` - Fast email lookups
- `users_user_type_status_index` - User type filtering
- `users_external_id_index` - API integration
- `idx_users_type_status` - Performance optimization

---

#### `driver_profiles` - Driver-Specific Data
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `user_id` | bigint | PRIMARY KEY, FK → users.id | Driver user reference |
| `operator_id` | bigint | NULLABLE, FK → users.id | Assigned operator |
| `is_online` | boolean | DEFAULT false | Online status |
| `rating` | double precision | DEFAULT 0 | Average rating |
| `created_at` | timestamp | NULLABLE | Profile creation |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `user_id` → `users.id` (1:1)
- `operator_id` → `users.id` (N:1)

---

#### `passenger_profiles` - Passenger-Specific Data
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `user_id` | bigint | PRIMARY KEY, FK → users.id | Passenger user reference |
| `rating` | double precision | DEFAULT 0 | Average rating |
| `created_at` | timestamp | NULLABLE | Profile creation |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `user_id` → `users.id` (1:1)

---

### 🚗 **Vehicle & Fleet Management**

#### `driver_vehicles` - Vehicle Registry
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `driver_id` | bigint | NULLABLE, FK → users.id | Assigned driver |
| `operator_id` | bigint | NULLABLE, FK → users.id | Vehicle owner |
| `vehicle_type` | enum | DEFAULT 'Modern Jeepney' | **Modern Jeepney, Bus, Van** |
| `plate_number` | varchar(255) | UNIQUE, NOT NULL | License plate |
| `model` | varchar(255) | NULLABLE | Vehicle model |
| `color` | varchar(255) | NULLABLE | Vehicle color |
| `capacity` | integer | DEFAULT 20 | Passenger capacity |
| `status` | enum | DEFAULT 'active' | **active, inactive, maintenance, available, in_use** |
| `features` | json | NULLABLE | Vehicle amenities (AC, WiFi, etc.) |
| `registration_date` | date | NULLABLE | Registration date |
| `insurance_expiry` | date | NULLABLE | Insurance expiration |
| `notes` | text | NULLABLE | Additional notes |
| `body_number` | varchar(191) | NULLABLE | Body/chassis number |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Relationships:**
- `driver_id` → `users.id` (N:1, nullable)
- `operator_id` → `users.id` (N:1, nullable)

**Indexes:**
- `driver_vehicles_plate_number_unique` - Unique plate numbers
- `driver_vehicles_driver_id_status_index` - Driver status queries
- `driver_vehicles_operator_id_status_index` - Operator fleet queries
- `idx_vehicles_status` - Status filtering

---

### 🗺️ **Route & Location System**

#### `locations` - Geographic Points
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `name` | varchar(255) | NOT NULL | Location name |
| `latitude` | numeric(10,7) | NOT NULL | GPS latitude |
| `longitude` | numeric(10,7) | NOT NULL | GPS longitude |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

---

#### `routes` - Predefined Routes
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `name` | varchar(255) | NOT NULL | Route name |
| `origin_location_id` | bigint | NOT NULL, FK → locations.id | Starting point |
| `destination_location_id` | bigint | NOT NULL, FK → locations.id | End point |
| `fare_amount` | numeric(8,2) | DEFAULT 50.00 | Base fare |
| `distance_km` | numeric(8,2) | NULLABLE | Route distance |
| `estimated_time_min` | integer | NULLABLE | Estimated duration |
| `status` | enum | DEFAULT 'active' | **active, inactive, maintenance** |
| `waypoints` | json | NULLABLE | Route waypoints |
| `description` | text | NULLABLE | Route description |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Relationships:**
- `origin_location_id` → `locations.id` (N:1)
- `destination_location_id` → `locations.id` (N:1)

**Indexes:**
- `routes_origin_location_id_index` - Origin queries
- `routes_destination_location_id_index` - Destination queries
- `routes_status_index` - Active routes

---

#### `user_saved_locations` - User Favorites
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `user_id` | bigint | NOT NULL, FK → users.id | User reference |
| `name` | varchar(255) | NOT NULL | Location name |
| `address` | varchar(255) | NOT NULL | Full address |
| `latitude` | numeric | NOT NULL | GPS latitude |
| `longitude` | numeric | NOT NULL | GPS longitude |
| `is_favorite` | boolean | DEFAULT false | Favorite status |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Relationships:**
- `user_id` → `users.id` (N:1)

---

### 📱 **Reservation & Booking System**

#### `reservations` - Core Booking System
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `passenger_id` | bigint | NOT NULL, FK → users.id | Booking passenger |
| `driver_id` | bigint | NULLABLE, FK → users.id | Assigned driver |
| `route_id` | bigint | NOT NULL, FK → routes.id | Selected route |
| `vehicle_id` | bigint | NULLABLE, FK → driver_vehicles.id | Assigned vehicle |
| `pickup_latitude` | numeric(10,8) | NOT NULL | Pickup GPS latitude |
| `pickup_longitude` | numeric(11,8) | NOT NULL | Pickup GPS longitude |
| `dropoff_latitude` | numeric(10,8) | NOT NULL | Dropoff GPS latitude |
| `dropoff_longitude` | numeric(11,8) | NOT NULL | Dropoff GPS longitude |
| `pickup_address` | varchar(255) | NULLABLE | Pickup address |
| `dropoff_address` | varchar(255) | NULLABLE | Dropoff address |
| `status` | enum | DEFAULT 'pending' | **pending, accepted, in_progress, completed, cancelled, no_show** |
| `fare` | numeric(8,2) | NULLABLE | Calculated fare |
| `distance` | numeric(8,2) | NULLABLE | Trip distance (km) |
| `estimated_duration` | integer | NULLABLE | Estimated time (minutes) |
| `eta` | timestamp | NULLABLE | Estimated arrival |
| `actual_pickup_time` | timestamp | NULLABLE | Actual pickup time |
| `actual_dropoff_time` | timestamp | NULLABLE | Actual dropoff time |
| `passengers_on_board` | integer | DEFAULT 1 | Number of passengers |
| `special_instructions` | text | NULLABLE | Special requests |
| `driver_rating` | numeric(2,1) | NULLABLE | Rating by passenger |
| `passenger_rating` | numeric(2,1) | NULLABLE | Rating by driver |
| `cancellation_reason` | text | NULLABLE | Cancellation reason |
| `created_at` | timestamp | NULLABLE | Booking timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Relationships:**
- `passenger_id` → `users.id` (N:1)
- `driver_id` → `users.id` (N:1, nullable)
- `route_id` → `routes.id` (N:1)
- `vehicle_id` → `driver_vehicles.id` (N:1, nullable)

**Indexes:**
- `reservations_status_created_at_index` - Status and time queries
- `reservations_passenger_id_status_index` - Passenger bookings
- `reservations_driver_id_status_index` - Driver assignments
- `reservations_eta_index` - ETA tracking

---

### 📍 **Real-time Tracking System**

#### `ride_tracking` - GPS Tracking During Rides
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `reservation_id` | bigint | NOT NULL, FK → reservations.id | Associated booking |
| `driver_id` | bigint | NOT NULL, FK → users.id | Driver reference |
| `latitude` | numeric(10,8) | NOT NULL | Current GPS latitude |
| `longitude` | numeric(11,8) | NOT NULL | Current GPS longitude |
| `speed` | numeric(5,2) | NULLABLE | Current speed (km/h) |
| `heading` | integer | NULLABLE | Direction (0-360°) |
| `recorded_at` | timestamp | NOT NULL | GPS timestamp |
| `created_at` | timestamp | NULLABLE | Record creation |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `reservation_id` → `reservations.id` (N:1)
- `driver_id` → `users.id` (N:1)

**Indexes:**
- `ride_tracking_reservation_id_index` - Booking tracking
- `ride_tracking_recorded_at_index` - Time-based queries

---

#### `user_locations` - Current User Positions
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `user_id` | bigint | NOT NULL, FK → users.id | User reference |
| `latitude` | numeric | NOT NULL | Current GPS latitude |
| `longitude` | numeric | NOT NULL | Current GPS longitude |
| `speed` | double precision | NULLABLE | Current speed |
| `heading` | smallint | NULLABLE | Direction |
| `accuracy` | smallint | NULLABLE | GPS accuracy |
| `created_at` | timestamp | NULLABLE | Record creation |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `user_id` → `users.id` (N:1)

**Indexes:**
- `idx_locations_user_updated` - User location history
- `idx_locations_coords` - Geographic queries

---

#### `ride_history` - Completed Ride Records
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `external_id` | uuid | UNIQUE | External API identifier |
| `reservation_id` | bigint | NOT NULL, FK → reservations.id | Original booking |
| `passenger_id` | bigint | NOT NULL, FK → users.id | Passenger reference |
| `driver_id` | bigint | NOT NULL, FK → users.id | Driver reference |
| `started_at` | timestamp | NOT NULL | Ride start time |
| `ended_at` | timestamp | NULLABLE | Ride end time |
| `total_duration` | integer | NULLABLE | Total duration (minutes) |
| `total_distance` | numeric | NULLABLE | Total distance (km) |
| `final_fare` | numeric | NOT NULL | Final fare amount |
| `rating_by_passenger` | integer | NULLABLE | Passenger rating |
| `created_at` | timestamp | NULLABLE | Record creation |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `reservation_id` → `reservations.id` (1:1)
- `passenger_id` → `users.id` (N:1)
- `driver_id` → `users.id` (N:1)

**Indexes:**
- `ride_history_reservation_id_index` - Booking history
- `ride_history_started_at_index` - Time-based queries

---

### 🔐 **Permission & Role System**

#### `roles` - System Roles
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `name` | varchar(255) | UNIQUE, NOT NULL | Role name |
| `guard_name` | varchar(255) | NOT NULL | Guard name |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

---

#### `permissions` - System Permissions
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `name` | varchar(255) | UNIQUE, NOT NULL | Permission name |
| `guard_name` | varchar(255) | NOT NULL | Guard name |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

---

#### `model_has_roles` - User Role Assignments
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `role_id` | bigint | NOT NULL, FK → roles.id | Role reference |
| `model_type` | varchar(255) | NOT NULL | Model type (User) |
| `model_id` | bigint | NOT NULL | User ID |

**Relationships:**
- `role_id` → `roles.id` (N:1)

---

#### `model_has_permissions` - User Permission Assignments
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `permission_id` | bigint | NOT NULL, FK → permissions.id | Permission reference |
| `model_type` | varchar(255) | NOT NULL | Model type (User) |
| `model_id` | bigint | NOT NULL | User ID |

**Relationships:**
- `permission_id` → `permissions.id` (N:1)

---

#### `role_has_permissions` - Role Permission Assignments
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `permission_id` | bigint | NOT NULL, FK → permissions.id | Permission reference |
| `role_id` | bigint | NOT NULL, FK → roles.id | Role reference |

**Relationships:**
- `permission_id` → `permissions.id` (N:1)
- `role_id` → `roles.id` (N:1)

---

### 📊 **Administrative System**

#### `admin_logs` - System Activity Logging
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `admin_id` | bigint | NOT NULL, FK → users.id | Admin user |
| `action` | varchar(255) | NOT NULL | Action performed |
| `target_table` | varchar(255) | NOT NULL | Affected table |
| `target_id` | bigint | NULLABLE | Affected record ID |
| `description` | text | NULLABLE | Action description |
| `created_at` | timestamp | NULLABLE | Action timestamp |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `admin_id` → `users.id` (N:1)

**Indexes:**
- `admin_logs_admin_id_index` - Admin activity
- `admin_logs_action_index` - Action filtering
- `admin_logs_target_table_index` - Table filtering

---

#### `admin_reports` - Generated Reports
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `title` | varchar(255) | NOT NULL | Report title |
| `generated_by` | bigint | NOT NULL, FK → users.id | Report generator |
| `data` | json | NOT NULL | Report data |
| `type` | varchar(191) | NULLABLE | Report type |
| `created_at` | timestamp | NULLABLE | Generation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update |

**Relationships:**
- `generated_by` → `users.id` (N:1)

**Indexes:**
- `admin_reports_generated_by_index` - Report ownership
- `admin_reports_created_at_index` - Time-based queries

---

#### `admin_data` - Admin-Specific Settings
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `user_id` | bigint | PRIMARY KEY, FK → users.id | Admin user |
| `admin_permissions` | text | NULLABLE | Custom permissions |
| `admin_settings` | json | NULLABLE | Admin settings |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Relationships:**
- `user_id` → `users.id` (1:1)

---

### 🔧 **System Tables**

#### `activity_log` - Laravel Activity Log
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `log_name` | varchar(255) | NULLABLE | Log category |
| `description` | text | NOT NULL | Activity description |
| `subject_type` | varchar(255) | NULLABLE | Subject model type |
| `subject_id` | bigint | NULLABLE | Subject model ID |
| `causer_type` | varchar(255) | NULLABLE | Causer model type |
| `causer_id` | bigint | NULLABLE | Causer model ID |
| `properties` | json | NULLABLE | Additional properties |
| `event` | varchar(191) | NULLABLE | Event type |
| `batch_uuid` | uuid | NULLABLE | Batch identifier |
| `created_at` | timestamp | NULLABLE | Activity timestamp |
| `updated_at` | timestamp | NULLABLE | Last update |

**Indexes:**
- `activity_log_subject_type_subject_id_index` - Subject queries
- `activity_log_causer_type_causer_id_index` - Causer queries
- `activity_log_batch_uuid_index` - Batch queries

---

#### `notifications` - Laravel Notifications
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | uuid | PRIMARY KEY | Notification ID |
| `type` | varchar(255) | NOT NULL | Notification type |
| `notifiable_type` | varchar(255) | NOT NULL | Notifiable model type |
| `notifiable_id` | bigint | NOT NULL | Notifiable model ID |
| `data` | text | NOT NULL | Notification data |
| `read_at` | timestamp | NULLABLE | Read timestamp |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Indexes:**
- `notifications_notifiable_type_notifiable_id_index` - Notifiable queries

---

#### `sessions` - User Sessions
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | varchar(255) | PRIMARY KEY | Session ID |
| `user_id` | bigint | NULLABLE, FK → users.id | User reference |
| `ip_address` | varchar(45) | NULLABLE | IP address |
| `user_agent` | text | NULLABLE | User agent string |
| `payload` | text | NOT NULL | Session data |
| `last_activity` | integer | NOT NULL | Last activity timestamp |

**Relationships:**
- `user_id` → `users.id` (N:1)

**Indexes:**
- `sessions_user_id_index` - User sessions
- `sessions_last_activity_index` - Session cleanup

---

#### `cache` - Application Cache
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `key` | varchar(255) | PRIMARY KEY | Cache key |
| `value` | text | NOT NULL | Cached value |
| `expiration` | integer | NOT NULL | Expiration timestamp |

---

#### `jobs` - Queue Jobs
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `queue` | varchar(255) | NOT NULL | Queue name |
| `payload` | text | NOT NULL | Job payload |
| `attempts` | smallint | NOT NULL | Attempt count |
| `reserved_at` | integer | NULLABLE | Reservation timestamp |
| `available_at` | integer | NOT NULL | Available timestamp |
| `created_at` | integer | NOT NULL | Creation timestamp |

**Indexes:**
- `jobs_queue_index` - Queue processing

---

#### `failed_jobs` - Failed Queue Jobs
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `uuid` | varchar(255) | UNIQUE | Job UUID |
| `connection` | text | NOT NULL | Connection name |
| `queue` | text | NOT NULL | Queue name |
| `payload` | text | NOT NULL | Job payload |
| `exception` | text | NOT NULL | Exception details |
| `failed_at` | timestamp | DEFAULT CURRENT_TIMESTAMP | Failure timestamp |

---

#### `personal_access_tokens` - API Tokens
| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | bigint | PRIMARY KEY | Auto-incrementing ID |
| `tokenable_type` | varchar(255) | NOT NULL | Tokenable model type |
| `tokenable_id` | bigint | NOT NULL | Tokenable model ID |
| `name` | varchar(255) | NOT NULL | Token name |
| `token` | varchar(64) | UNIQUE | Token hash |
| `abilities` | text | NULLABLE | Token abilities |
| `last_used_at` | timestamp | NULLABLE | Last usage timestamp |
| `expires_at` | timestamp | NULLABLE | Expiration timestamp |
| `created_at` | timestamp | NULLABLE | Creation timestamp |
| `updated_at` | timestamp | NULLABLE | Last update timestamp |

**Indexes:**
- `personal_access_tokens_tokenable_type_tokenable_id_index` - Tokenable queries

---

## 🔗 **Entity Relationship Diagram**

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│      users      │    │ driver_profiles  │    │passenger_profiles│
│                 │◄───┤                  │    │                 │
│ - id (PK)       │    │ - user_id (PK,FK)│    │ - user_id (PK,FK)│
│ - external_id   │    │ - operator_id(FK)│    │ - rating        │
│ - name          │    │ - is_online      │    └─────────────────┘
│ - email         │    │ - rating         │             │
│ - user_type     │    └──────────────────┘             │
│ - status        │             │                       │
└─────────────────┘             │                       │
         │                      │                       │
         │                      │                       │
         ▼                      ▼                       ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│ driver_vehicles │    │    locations     │    │   reservations  │
│                 │    │                  │    │                 │
│ - id (PK)       │    │ - id (PK)        │    │ - id (PK)       │
│ - driver_id(FK) │    │ - name           │    │ - passenger_id  │
│ - operator_id(FK)│   │ - latitude       │    │ - driver_id(FK) │
│ - plate_number  │    │ - longitude      │    │ - route_id(FK)  │
│ - vehicle_type  │    └──────────────────┘    │ - vehicle_id(FK)│
│ - capacity      │             │              │ - status        │
│ - status        │             │              │ - fare          │
└─────────────────┘             │              └─────────────────┘
         │                      │                       │
         │                      ▼                       │
         │              ┌──────────────────┐            │
         │              │      routes      │            │
         │              │                  │            │
         │              │ - id (PK)        │            │
         │              │ - name           │            │
         │              │ - origin_id(FK)  │            │
         │              │ - dest_id(FK)    │            │
         │              │ - fare_amount    │            │
         │              └──────────────────┘            │
         │                       │                      │
         │                       │                      │
         ▼                       ▼                      ▼
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│  ride_tracking  │    │  ride_history    │    │  user_locations │
│                 │    │                  │    │                 │
│ - reservation_id│    │ - reservation_id │    │ - user_id(FK)   │
│ - driver_id(FK) │    │ - passenger_id   │    │ - latitude      │
│ - latitude      │    │ - driver_id(FK)  │    │ - longitude     │
│ - longitude     │    │ - started_at     │    │ - speed         │
│ - speed         │    │ - ended_at       │    │ - heading       │
│ - recorded_at   │    │ - final_fare     │    └─────────────────┘
└─────────────────┘    └──────────────────┘
```

---

## 🎯 **Business Logic & Workflows**

### 🚀 **Reservation Flow**
1. **Passenger** creates reservation with pickup/dropoff coordinates
2. **System** finds available drivers/vehicles for the route
3. **Driver** accepts the reservation
4. **Real-time tracking** begins with GPS coordinates
5. **Ride completion** triggers history recording and rating system

### 👥 **User Management Flow**
1. **User registration** with specific user_type (driver/passenger/operator/superadmin)
2. **Profile creation** in respective profile table
3. **Role assignment** through permission system
4. **Status management** (active/inactive/banned/pending)

### 🚗 **Vehicle Management Flow**
1. **Operator** registers vehicles in the system
2. **Driver assignment** (optional, can be unassigned)
3. **Status tracking** (active/maintenance/in_use)
4. **Route assignment** and fare calculation

### 📊 **Administrative Flow**
1. **Admin actions** logged in admin_logs
2. **Report generation** stored in admin_reports
3. **System monitoring** through activity_log
4. **Permission management** through role system

---

## 🚀 **Performance Optimizations**

### 📈 **Indexing Strategy**
- **Composite indexes** for complex queries (user_type + status)
- **Geographic indexes** for location-based queries
- **Time-based indexes** for temporal data
- **Foreign key indexes** for relationship queries

### 🔄 **Caching Strategy**
- **User sessions** cached in sessions table
- **Application cache** in cache table
- **Queue jobs** for background processing
- **Failed job tracking** for error handling

### 📱 **API Integration**
- **External IDs** (UUID) for all major entities
- **Personal access tokens** for API authentication
- **Notification system** for real-time updates
- **Activity logging** for audit trails

---

## 🔐 **Security Features**

### 🛡️ **Access Control**
- **Role-based permissions** (RBAC)
- **User type restrictions** (driver/passenger/operator/superadmin)
- **Status-based access** (active/inactive/banned)
- **Session management** with IP tracking

### 📝 **Audit Trail**
- **Admin action logging** in admin_logs
- **Activity logging** in activity_log
- **Failed job tracking** for error monitoring
- **User session tracking** for security

### 🔑 **Authentication**
- **Password hashing** for user accounts
- **Remember tokens** for persistent login
- **API tokens** for external access
- **Email verification** system

---

## 📊 **Data Types & Constraints**

### 🎯 **Enums Used**
- **user_type**: driver, passenger, operator, superadmin
- **status**: active, inactive, banned, pending
- **vehicle_type**: Modern Jeepney, Bus, Van
- **vehicle_status**: active, inactive, maintenance, available, in_use
- **reservation_status**: pending, accepted, in_progress, completed, cancelled, no_show
- **route_status**: active, inactive, maintenance

### 📏 **Data Precision**
- **GPS Coordinates**: 10-11 decimal places for accuracy
- **Fare Amounts**: 8,2 precision for currency
- **Ratings**: 2,1 precision for decimal ratings
- **Distances**: 8,2 precision for kilometers

### 🔗 **Foreign Key Constraints**
- **CASCADE DELETE**: reservations → ride_tracking, ride_history
- **SET NULL**: driver_vehicles.driver_id, reservations.driver_id
- **RESTRICT**: users → driver_profiles, passenger_profiles

---

## 🎨 **JSON Fields Usage**

### 📋 **Flexible Data Storage**
- **driver_vehicles.features**: Vehicle amenities (AC, WiFi, etc.)
- **routes.waypoints**: Route navigation points
- **admin_reports.data**: Report data structure
- **admin_data.admin_settings**: Admin configuration
- **activity_log.properties**: Additional activity data

---

## 🚀 **Scalability Considerations**

### 📈 **Horizontal Scaling**
- **UUID external_ids** for distributed systems
- **Queue system** for background processing
- **Cache layer** for performance
- **Database indexing** for query optimization

### 🔄 **Real-time Features**
- **GPS tracking** with timestamp precision
- **Live location updates** for users
- **Status management** for real-time updates
- **Notification system** for instant alerts

---

## 📱 **Mobile App Integration**

### 🎯 **API-Ready Structure**
- **External UUIDs** for all entities
- **Personal access tokens** for authentication
- **JSON fields** for flexible data
- **Real-time tracking** capabilities
- **Push notification** support

### 📍 **Location Services**
- **GPS coordinate storage** with high precision
- **Real-time location tracking** for drivers
- **Saved locations** for passengers
- **Route waypoints** for navigation

---

## 🎯 **Summary**

The **ABANG Transport Management System** database schema represents a comprehensive, scalable, and feature-rich transportation platform with:

✅ **Multi-tenant architecture** supporting operators, drivers, and passengers  
✅ **Real-time GPS tracking** and location services  
✅ **Comprehensive booking system** with status management  
✅ **Role-based access control** with granular permissions  
✅ **Administrative tools** with logging and reporting  
✅ **Performance optimizations** with strategic indexing  
✅ **API-ready structure** for mobile app integration  
✅ **Audit trails** and security features  
✅ **Scalable design** for future growth  

This schema supports a complete transportation ecosystem from user management to real-time tracking, making it suitable for modern ride-sharing and public transportation applications.

---

*Generated on: $(date)*  
*Database: PostgreSQL*  
*Total Tables: 32*  
*Schema Version: 1.0*
