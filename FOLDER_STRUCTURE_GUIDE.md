# 📁 ABANG Transportation - Complete Folder Structure Guide

## 🎯 **Project Overview**
**ABANG Transportation** - Modern Jeepney Transportation System  
**Route**: San Jose City ↔ Cabanatuan  
**Backend**: Laravel 10.x  
**Frontend**: Bootstrap 5.3.0 Admin Panel  
**Mobile**: React Native (Planned)  
**Database**: SQLite (Dev) / PostgreSQL (Prod)

---

## 🏗️ **Root Directory Structure**

```
admin_abang/
├── 📁 app/                          # Laravel Application Core
├── 📁 bootstrap/                    # Application Bootstrap
├── 📁 config/                       # Configuration Files
├── 📁 database/                     # Database Files
├── 📁 public/                       # Web Accessible Files
├── 📁 resources/                    # Views, Assets, Language Files
├── 📁 routes/                       # Route Definitions
├── 📁 storage/                      # File Storage
├── 📁 tests/                        # Test Files
├── 📁 vendor/                       # Composer Dependencies
├── 📄 .env                          # Environment Configuration
├── 📄 .env.example                  # Environment Template
├── 📄 artisan                       # Laravel Command Line Tool
├── 📄 composer.json                 # PHP Dependencies
├── 📄 composer.lock                 # Locked PHP Dependencies
├── 📄 package.json                  # Node.js Dependencies
├── 📄 package-lock.json             # Locked Node.js Dependencies
├── 📄 phpunit.xml                   # PHPUnit Configuration
├── 📄 tailwind.config.js            # Tailwind CSS Configuration
├── 📄 vite.config.js                # Vite Build Configuration
└── 📄 README.md                     # Project Documentation
```

---

## 📁 **app/ Directory - Application Core**

```
app/
├── 📁 Console/                      # Artisan Commands
│   └── 📁 Commands/                 # Custom Commands
│       └── 📄 [Custom Commands].php
├── 📁 Http/                         # HTTP Layer
│   ├── 📁 Controllers/              # Web Controllers
│   │   ├── 📄 AdminController.php   # Admin Panel Management
│   │   ├── 📄 UsersController.php   # User Management
│   │   ├── 📄 RouteController.php   # Route Management
│   │   ├── 📄 UserAuthController.php # User Authentication
│   │   └── 📁 Api/                  # API Controllers
│   │       ├── 📄 AuthController.php    # API Authentication
│   │       ├── 📄 DriverController.php  # Driver API
│   │       └── 📄 RouteController.php   # Route API
│   └── 📁 Middleware/               # HTTP Middleware
│       ├── 📄 OperatorMiddleware.php    # Operator Access Control
│       └── 📄 UserMiddleware.php        # User Access Control
├── 📁 Models/                       # Eloquent Models
│   ├── 📄 Admin.php                 # Admin Model
│   ├── 📄 AdminLog.php              # Admin Activity Logs
│   ├── 📄 AdminReport.php           # Admin Reports
│   ├── 📄 DriverVehicle.php         # Driver Vehicle Model
│   ├── 📄 Location.php              # Location Model
│   ├── 📄 Notification.php          # Notification Model
│   ├── 📄 Reservation.php           # Reservation Model
│   ├── 📄 RideHistory.php           # Ride History Model
│   ├── 📄 RideTracking.php          # Ride Tracking Model
│   ├── 📄 Route.php                 # Route Model
│   ├── 📄 User.php                  # User Model
│   ├── 📄 UserLocation.php          # User Location Model
│   └── 📄 UserSavedLocation.php     # User Saved Location Model
└── 📁 Providers/                    # Service Providers
    ├── 📄 AppServiceProvider.php    # Application Service Provider
    └── 📄 RouteServiceProvider.php  # Route Service Provider
```

---

## 📁 **database/ Directory - Database Management**

```
database/
├── 📁 factories/                    # Model Factories
│   ├── 📄 AdminFactory.php          # Admin Data Factory
│   ├── 📄 DriverVehicleFactory.php  # Vehicle Data Factory
│   ├── 📄 LocationFactory.php       # Location Data Factory
│   ├── 📄 RouteFactory.php          # Route Data Factory
│   ├── 📄 UserFactory.php           # User Data Factory
│   └── 📄 UserLocationFactory.php   # User Location Factory
├── 📁 migrations/                   # Database Migrations
│   ├── 📄 0001_01_01_000001_create_cache_table.php
│   ├── 📄 0001_01_01_000002_create_jobs_table.php
│   ├── 📄 2025_01_15_000000_create_notifications_table.php
│   ├── 📄 2025_07_07_181020_create_users_table.php
│   ├── 📄 2025_07_07_181021_create_admins_table.php
│   ├── 📄 2025_07_07_181029_create_user_locations_table.php
│   ├── 📄 2025_07_07_181038_create_driver_vehicles_table.php
│   ├── 📄 2025_07_07_181041_create_locations_table.php
│   ├── 📄 2025_07_07_183105_create_sessions_table.php
│   ├── 📄 2025_07_07_183127_create_password_reset_tokens_table.php
│   ├── 📄 2025_07_07_183853_create_routes_table.php
│   ├── 📄 2025_07_07_184726_create_personal_access_tokens_table.php
│   ├── 📄 2025_08_09_132213_create_user_saved_locations_table.php
│   ├── 📄 2025_08_09_132737_create_reservations_table.php
│   ├── 📄 2025_08_09_132743_create_ride_history_table.php
│   ├── 📄 2025_08_09_132753_create_ride_tracking_table.php
│   ├── 📄 2025_08_09_132759_create_admin_logs_table.php
│   ├── 📄 2025_08_09_133036_create_admin_reports_table.php
│   ├── 📄 2025_08_09_144147_add_managed_by_to_users_table.php
│   ├── 📄 2025_08_16_132712_add_missing_columns_to_users_and_driver_vehicles_tables.php
│   ├── 📄 2025_08_26_000001_add_is_online_to_users_table.php
│   ├── 📄 2025_09_01_035734_add_operator_id_to_driver_vehicles_table.php
│   └── 📄 2025_09_01_044701_make_driver_id_nullable_in_driver_vehicles_table.php
├── 📁 seeders/                      # Database Seeders
│   ├── 📄 AdminSeeder.php           # Admin User Seeder
│   ├── 📄 DatabaseSeeder.php        # Main Database Seeder
│   ├── 📄 DriverLocationSeeder.php  # Driver Location Seeder
│   ├── 📄 RouteSeeder.php           # Route Data Seeder
│   └── 📄 UserSeeder.php            # User Data Seeder
└── 📄 database.sqlite               # SQLite Database File
```

---

## 📁 **resources/ Directory - Views & Assets**

```
resources/
├── 📁 css/                          # Stylesheets
│   ├── 📄 app.css                   # Main Application CSS
│   └── 📄 brand-colors.css          # Brand Color Definitions
├── 📁 js/                           # JavaScript Files
│   ├── 📄 app.js                    # Main Application JS
│   └── 📄 bootstrap.js              # Bootstrap Configuration
└── 📁 views/                        # Blade Templates
    ├── 📁 auth/                     # Authentication Views
    │   ├── 📄 api-login.blade.php   # API Login Form
    │   ├── 📄 login.blade.php       # Admin Login Form
    │   └── 📄 user-login.blade.php  # User Login Form
    ├── 📁 components/               # Reusable Components
    │   ├── 📄 action-dropdown.blade.php
    │   ├── 📄 contact-info.blade.php
    │   ├── 📄 data-table.blade.php
    │   ├── 📄 page-header.blade.php
    │   ├── 📄 search-filter.blade.php
    │   ├── 📄 status-badge.blade.php
    │   └── 📄 user-avatar.blade.php
    ├── 📁 driver/                   # Driver Views
    │   ├── 📁 profile/              # Driver Profile Views
    │   └── 📁 rides/                # Driver Ride Views
    ├── 📁 modals/                   # Modal Components
    │   └── 📄 create-forms.blade.php
    ├── 📁 operator/                 # Operator Dashboard Views
    │   ├── 📄 dashboard.blade.php   # Operator Dashboard
    │   ├── 📁 drivers/              # Driver Management
    │   │   ├── 📄 create.blade.php
    │   │   ├── 📄 edit.blade.php
    │   │   ├── 📄 index.blade.php
    │   │   └── 📄 show.blade.php
    │   ├── 📁 operators/            # Operator Management
    │   ├── 📁 reports/              # Reports Views
    │   └── 📁 vehicles/             # Vehicle Management
    │       ├── 📄 create.blade.php
    │       ├── 📄 edit.blade.php
    │       ├── 📄 index.blade.php
    │       ├── 📄 show.blade.php
    │       └── 📁 partials/         # Vehicle Partials
    │           ├── 📄 count.blade.php
    │           ├── 📄 pagination.blade.php
    │           └── 📄 table.blade.php
    ├── 📁 shared/                   # Shared Components
    │   ├── 📁 components/           # Shared UI Components
    │   ├── 📁 layouts/              # Layout Templates
    │   │   ├── 📄 page-template.blade.php
    │   │   └── 📄 sidebar.blade.php
    │   ├── 📁 modals/               # Shared Modals
    │   └── 📁 partials/             # Shared Partials
    │       ├── 📄 action-dropdown.blade.php
    │       ├── 📄 data-table.blade.php
    │       ├── 📄 filter-section.blade.php
    │       ├── 📄 map.blade.php
    │       ├── 📄 page-header.blade.php
    │       ├── 📄 status-badge.blade.php
    │       ├── 📄 uniform-styles.blade.php
    │       └── 📄 user-avatar.blade.php
    ├── 📁 superadmin/               # Superadmin Views
    │   ├── 📄 dashboard.blade.php   # Superadmin Dashboard
    │   ├── 📄 update.blade.php      # Profile Update
    │   ├── 📁 drivers/              # Driver Management
    │   │   ├── 📄 create.blade.php
    │   │   ├── 📄 edit.blade.php
    │   │   ├── 📄 list.blade.php
    │   │   └── 📄 show.blade.php
    │   ├── 📁 operators/            # Operator Management
    │   │   ├── 📄 create.blade.php
    │   │   ├── 📄 edit.blade.php
    │   │   ├── 📄 list.blade.php
    │   │   └── 📄 show.blade.php
    │   ├── 📁 reports/              # Reports Views
    │   │   └── 📄 index.blade.php
    │   ├── 📁 route management/     # Route Management
    │   │   ├── 📄 create.blade.php
    │   │   ├── 📄 edit.blade.php
    │   │   ├── 📄 index.blade.php
    │   │   ├── 📄 show.blade.php
    │   │   └── 📁 js/               # Route Management JS
    │   │       └── 📄 map.js
    │   ├── 📁 users/                # User Management
    │   └── 📁 vehicles/             # Vehicle Management
    │       ├── 📄 create.blade.php
    │       ├── 📄 edit.blade.php
    │       ├── 📄 index.blade.php
    │       └── 📄 show.blade.php
    ├── 📁 user/                     # User Views
    │   ├── 📄 change-password.blade.php
    │   ├── 📄 profile.blade.php
    │   ├── 📁 driver/               # Driver User Views
    │   │   └── 📄 dashboard.blade.php
    │   ├── 📁 passenger/            # Passenger User Views
    │   │   ├── 📄 dashboard.blade.php
    │   │   ├── 📄 dashboard.css
    │   │   ├── 📄 editProfile.blade.php
    │   │   ├── 📁 js/               # Passenger JavaScript
    │   │   │   └── 📄 passenger.js
    │   │   ├── 📁 map/              # Passenger Map Views
    │   │   │   └── 📄 map.blade.php
    │   │   └── 📁 reservations/     # Reservation Views
    │   │       └── 📄 create.blade.php
    ├── 📁 vendor/                   # Vendor Views
    │   └── 📁 pagination/           # Pagination Views
    │       ├── 📄 bootstrap-4.blade.php
    │       ├── 📄 bootstrap-5.blade.php
    │       ├── 📄 default.blade.php
    │       ├── 📄 semantic-ui.blade.php
    │       ├── 📄 simple-bootstrap-4.blade.php
    │       ├── 📄 simple-bootstrap-5.blade.php
    │       ├── 📄 simple-default.blade.php
    │       └── 📄 simple-tailwind.blade.php
    ├── 📄 demo-modals.blade.php     # Demo Modal Views
    ├── 📄 simple-modal-test.blade.php
    ├── 📄 test-modals.blade.php
    └── 📄 welcome.blade.php         # Welcome Page
```

---

## 📁 **public/ Directory - Web Accessible Files**

```
public/
├── 📁 assets/                       # Static Assets
│   ├── 📄 87402_admin_icon.png      # Admin Icon
│   ├── 📄 bus.png                   # Bus Icon
│   ├── 📄 pin.png                   # Pin Icon
│   ├── 📄 sjjdo-logo.png            # Company Logo
│   ├── 📁 favicon/                  # Favicon Files
│   │   ├── 📄 android-chrome-192x192.png
│   │   ├── 📄 android-chrome-512x512.png
│   │   ├── 📄 apple-touch-icon.png
│   │   ├── 📄 favicon-16x16.png
│   │   ├── 📄 favicon-32x32.png
│   │   └── 📄 site.webmanifest
│   └── 📁 svg/                      # SVG Icons
│       ├── 📄 [SVG Files]
├── 📁 build/                        # Compiled Assets
│   ├── 📁 assets/                   # Built Assets
│   └── 📄 manifest.json             # Asset Manifest
├── 📁 css/                          # Compiled CSS
│   └── 📄 dashboard.css             # Dashboard Styles
├── 📁 js/                           # Compiled JavaScript
│   ├── 📄 passenger.js              # Passenger JavaScript
│   └── 📁 route-management/         # Route Management JS
│       └── 📄 [Route JS Files]
├── 📄 favicon.ico                   # Favicon
├── 📄 index.php                     # Application Entry Point
└── 📄 robots.txt                    # SEO Robots File
```

---

## 📁 **routes/ Directory - Route Definitions**

```
routes/
├── 📄 api.php                       # API Routes
├── 📄 console.php                   # Console Routes
└── 📄 web.php                       # Web Routes
```

---

## 📁 **storage/ Directory - File Storage**

```
storage/
├── 📁 app/                          # Application Storage
│   ├── 📁 private/                  # Private Files
│   └── 📁 public/                   # Public Files
├── 📁 framework/                    # Framework Storage
│   ├── 📁 cache/                    # Cache Files
│   ├── 📁 sessions/                 # Session Files
│   └── 📁 views/                    # Compiled Views
└── 📁 logs/                         # Log Files
    └── 📄 laravel.log               # Application Logs
```

---

## 📁 **config/ Directory - Configuration Files**

```
config/
├── 📄 app.php                       # Application Configuration
├── 📄 auth.php                      # Authentication Configuration
├── 📄 cache.php                     # Cache Configuration
├── 📄 database.php                  # Database Configuration
├── 📄 filesystems.php               # File System Configuration
├── 📄 logging.php                   # Logging Configuration
├── 📄 mail.php                      # Mail Configuration
├── 📄 queue.php                     # Queue Configuration
├── 📄 services.php                  # Services Configuration
└── 📄 session.php                   # Session Configuration
```

---

## 📁 **tests/ Directory - Test Files**

```
tests/
├── 📁 Feature/                      # Feature Tests
│   └── 📄 ExampleTest.php           # Example Feature Test
├── 📁 Unit/                         # Unit Tests
│   └── 📄 ExampleTest.php           # Example Unit Test
└── 📄 TestCase.php                  # Base Test Case
```

---

## 📄 **Documentation Files**

```
📄 ACCOMPLISHMENTS.md                # Project Accomplishments
📄 API_DOCUMENTATION.md              # API Documentation
📄 BOOTSTRAP_MIGRATION_SUMMARY.md    # Bootstrap Migration Guide
📄 DB DESIGN.txt                     # Database Design Notes
📄 MOBILE_APP_BACKEND_CONNECTIONS.txt # Mobile App Backend Guide
📄 MOBILE_APP_PLAN.md                # Mobile App Development Plan
📄 OPERATOR_DASHBOARD_GUIDE.md       # Operator Dashboard Guide
📄 PASSENGER_API_ENDPOINTS.md        # Passenger API Endpoints
📄 PROJECT_SUMMARY.md                # Complete Project Summary
📄 REACT_NATIVE_PLAN.md              # React Native Development Plan
📄 TEMPLATE_COMPONENTS_GUIDE.md      # Template Components Guide
📄 UNIFORM_UI_GUIDE.md               # Uniform UI Design Guide
📄 FOLDER_STRUCTURE_GUIDE.md         # This File
```

---

## 🎯 **Key File Purposes**

### **Core Application Files**
- **`app/Http/Controllers/AdminController.php`** - Main admin panel logic
- **`app/Http/Controllers/UsersController.php`** - User management
- **`app/Models/User.php`** - User model with relationships
- **`app/Models/Admin.php`** - Admin model
- **`routes/web.php`** - Web routes
- **`routes/api.php`** - API routes

### **Frontend Files**
- **`resources/views/superadmin/dashboard.blade.php`** - Main dashboard
- **`resources/views/operator/dashboard.blade.php`** - Operator dashboard
- **`resources/views/shared/layouts/sidebar.blade.php`** - Main layout
- **`resources/css/app.css`** - Main stylesheet
- **`resources/js/app.js`** - Main JavaScript

### **Database Files**
- **`database/migrations/`** - Database schema definitions
- **`database/seeders/`** - Sample data
- **`database/factories/`** - Test data generation

### **Configuration Files**
- **`.env`** - Environment variables
- **`config/auth.php`** - Authentication settings
- **`config/database.php`** - Database settings
- **`composer.json`** - PHP dependencies
- **`package.json`** - Node.js dependencies

---

## 🚀 **Development Workflow**

### **Adding New Features**
1. **Models**: Add to `app/Models/`
2. **Controllers**: Add to `app/Http/Controllers/`
3. **Migrations**: Add to `database/migrations/`
4. **Views**: Add to `resources/views/`
5. **Routes**: Add to `routes/web.php` or `routes/api.php`
6. **Assets**: Add to `resources/css/` or `resources/js/`

### **File Naming Conventions**
- **Controllers**: `PascalCase.php` (e.g., `AdminController.php`)
- **Models**: `PascalCase.php` (e.g., `User.php`)
- **Views**: `kebab-case.blade.php` (e.g., `dashboard.blade.php`)
- **Migrations**: `timestamp_description.php`
- **Routes**: `kebab-case` (e.g., `admin.dashboard`)

---

## 📋 **Quick Reference**

### **Where to Find What**
- **Admin Panel**: `resources/views/superadmin/`
- **Operator Panel**: `resources/views/operator/`
- **API Endpoints**: `routes/api.php`
- **Database Schema**: `database/migrations/`
- **User Management**: `app/Http/Controllers/UsersController.php`
- **Authentication**: `app/Http/Controllers/Api/AuthController.php`
- **Driver Management**: `app/Http/Controllers/Api/DriverController.php`
- **Styles**: `resources/css/app.css`
- **JavaScript**: `resources/js/app.js`

### **Important URLs**
- **Admin Login**: `/login`
- **Superadmin Dashboard**: `/superadmin/dashboard`
- **Operator Dashboard**: `/operator/dashboard`
- **API Base**: `/api/v1/`
- **Driver Locations**: `/api/v1/drivers/locations`

---

This folder structure guide will help you navigate and organize your ABANG Transportation project effectively! 🚀
