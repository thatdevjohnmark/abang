<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            background: #121212;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8) !important;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            color: white !important;
            background-color: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white !important;
            border-left: 4px solid #fff;
        }
        
        .brand-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 12px;
            background: white;
            padding: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .brand-logo:hover {
            transform: scale(1.05);
        }
        
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-radius: 12px;
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
        }
        
        .table {
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead th {
            background-color: rgba(13, 110, 253, 0.05);
            border: none;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        .badge {
            font-weight: 500;
            letter-spacing: 0.025em;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                height: 60px;
                min-height: unset;
                z-index: 1000;
                border-radius: 0;
                padding: 0;
            }
            
            .sidebar .nav {
                flex-direction: row;
                justify-content: space-around;
                align-items: center;
                height: 100%;
            }
            
            .sidebar .nav-link {
                flex: 1;
                text-align: center;
                padding: 8px 4px;
                margin: 0;
                border-radius: 0;
                border-left: none;
                font-size: 0.75rem;
            }
            
            .brand-section {
                display: none;
            }
            
            .main-content {
                padding: 1rem;
                margin-bottom: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <!-- Brand Section -->
                <div class="text-center py-4">
                    <img src="{{ asset('assets/sjjdo-logo.png') }}" alt="SJJDO Logo" class="brand-logo mb-3">
                    <h4 class="text-white fw-bold mb-0">Admin Panel</h4>
                </div>
                
                <!-- Navigation Links -->
                <nav class="nav flex-column px-3">
                    @if(auth('web')->check())
                        @if(auth('web')->user()->role === 'superadmin')
                            <!-- Superadmin Navigation -->
                            <a href="{{ route('superadmin.dashboard') }}" 
                               class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt me-3"></i> 
                                Dashboard
                            </a>
                            
                            <a href="{{ route('operators.list') }}" 
                               class="nav-link {{ request()->routeIs('operators.list') ? 'active' : '' }}">
                                <i class="fas fa-users me-3"></i> 
                                Operators
                            </a>
                            
                            <a href="{{ route('drivers.list') }}" 
                               class="nav-link {{ request()->routeIs('drivers.list') ? 'active' : '' }}">
                                <i class="fas fa-user me-3"></i> 
                                Drivers
                            </a>
                            
                            <a href="{{ route('superadmin.reports') }}" 
                               class="nav-link {{ request()->is('superadmin/reports') ? 'active' : '' }}">
                                <i class="fas fa-file-alt me-3"></i> 
                                Reports
                            </a>
                            
                            <a href="#" class="nav-link">
                                <i class="fas fa-list-alt me-3"></i> 
                                Activity Logs
                            </a>
                        @elseif(auth('web')->user()->role === 'operator')
                            <!-- Operator Navigation -->
                            <a href="{{ route('operator.dashboard') }}" 
                               class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt me-3"></i> 
                                My Dashboard
                            </a>
                            
                            <a href="{{ route('operator.drivers') }}" 
                               class="nav-link {{ request()->routeIs('operator.drivers') ? 'active' : '' }}">
                                <i class="fas fa-user me-3"></i> 
                                My Drivers
                            </a>
                            
                            <a href="#" class="nav-link">
                                <i class="fas fa-file-alt me-3"></i> 
                                Reports
                            </a>
                        @endif
                    @endif
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    @stack('scripts')
    
    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>