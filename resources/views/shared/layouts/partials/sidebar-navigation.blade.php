<!-- Dynamic Navigation Links -->
<nav class="nav flex-column px-3">
    @if(auth('web')->check())
        @php
            $user = auth('web')->user();
        @endphp
        
        <!-- Dashboard - Dynamic based on permissions -->
        @if($user->hasPermission('view_dashboard') || $user->user_type === 'superadmin')
            @if($user->user_type === 'superadmin')
                <a href="{{ route('superadmin.dashboard') }}" 
                   class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-3"></i> 
                    Dashboard
                </a>
            @elseif($user->user_type === 'operator')
                <a href="{{ route('operator.dashboard') }}" 
                   class="nav-link {{ request()->routeIs('operator.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-3"></i> 
                    My Dashboard
                </a>
            @endif
        @endif
        
        <!-- User Management - Dynamic based on permissions -->
        @if($user->hasPermission('manage_users') || $user->hasPermission('manage_operators'))
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-users-cog me-3"></i>
                    User Management
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    @if($user->hasPermission('manage_operators'))
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('superadmin.operators.*') ? 'active' : '' }}" 
                               href="{{ route('superadmin.operators.index') }}">
                                <i class="fas fa-building me-2"></i>Operators
                            </a>
                        </li>
                    @endif
                    @if($user->hasPermission('manage_drivers'))
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('superadmin.drivers.*') ? 'active' : '' }}" 
                               href="{{ route('superadmin.drivers.index') }}">
                                <i class="fas fa-user-tie me-2"></i>All Drivers
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @elseif($user->hasPermission('manage_operator_drivers'))
            <!-- Operator Drivers -->
            <a href="{{ route('operator.drivers') }}" 
               class="nav-link {{ request()->routeIs('operator.drivers') ? 'active' : '' }}">
                <i class="fas fa-user-tie me-3"></i> 
                My Drivers
            </a>
        @endif
        
        <!-- Vehicle Management - Dynamic based on permissions -->
        @if($user->hasPermission('manage_vehicles'))
            @if($user->user_type === 'superadmin')
                <a href="{{ route('superadmin.vehicles.index') }}" 
                   class="nav-link {{ request()->routeIs('superadmin.vehicles*') ? 'active' : '' }}">
                    <i class="fas fa-car me-3"></i> 
                    All Vehicles
                </a>
            @else
                <a href="{{ route('operator.vehicles') }}" 
                   class="nav-link {{ request()->routeIs('operator.vehicles*') ? 'active' : '' }}">
                    <i class="fas fa-car me-3"></i> 
                    My Vehicles
                </a>
            @endif
        @endif
        
     
        
        <!-- Route Management - Dynamic based on permissions -->
        @if($user->hasPermission('manage_routes'))
            <a href="{{ route('routes.index') }}" 
               class="nav-link {{ request()->routeIs('routes.*') ? 'active' : '' }}">
                <i class="fas fa-map me-3"></i> 
                Routes Management
            </a>
        @endif
        
        <!-- Reports - Dynamic based on permissions -->
        @if($user->hasPermission('view_reports'))
            <a href="{{ route('superadmin.reports.index') }}" 
               class="nav-link {{ request()->is('superadmin/reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar me-3"></i> 
                Reports & Analytics
            </a>
        @elseif($user->user_type === 'operator')
            <a href="{{ route('operator.reports.index') }}" 
               class="nav-link {{ request()->routeIs('operator.reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar me-3"></i> 
                My Reports
            </a>
        @endif

        <!-- Audit Trails - Superadmin only -->

        <!-- System Settings - Superadmin only -->
        @if($user->user_type === 'superadmin')
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-cog me-3"></i>
                    System Settings
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li>
                        <a class="dropdown-item" href="#">
                            General Settings
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            Role Management
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            Activity Logs
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        <!-- System Performance - Superadmin only -->
        @if($user->user_type === 'superadmin')
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ request()->is('superadmin/performance*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-tachometer-alt me-3"></i>
                    System Performance
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li>
                        <a class="dropdown-item" href="{{ route('superadmin.performance.index') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard Overview
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('superadmin.performance.database') }}">
                            <i class="fas fa-database me-2"></i>
                            Database Performance
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('superadmin.performance.server') }}">
                            <i class="fas fa-server me-2"></i>
                            Server Performance
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('superadmin.performance.cache') }}">
                            <i class="fas fa-bolt me-2"></i>
                            Cache Performance
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('superadmin.performance.logs') }}">
                            <i class="fas fa-file-alt me-2"></i>
                            System Logs
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        <!-- Manage Account -->
        <a href="{{ route('profile.edit') }}?modal=1"
           class="nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
           data-title="Manage Account"
           data-icon="fa-user-cog"
           data-size="lg">
            <i class="fas fa-user-cog me-3"></i>
            Manage Account
        </a>

        <!-- Logout Section -->
        <hr class="text-white-50 my-3">
        <a href="{{ route('logout') }}" 
           class="nav-link text-danger" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-3"></i>
            Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    @endif
</nav>
