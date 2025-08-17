@extends('layouts.sidebar')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1 fw-bold text-primary">Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name ?? 'Superadmin' }}!</p>
    </div>
    <div class="d-flex flex-column align-items-end position-relative">
        <div class="dropdown">
            <button class="btn bg-white border-0 shadow-sm px-3 py-2 d-flex align-items-center rounded-pill" type="button" id="profileDropdownLabel" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Auth::user()->profile_picture ? asset('storage/' . Auth::user()->profile_picture) : asset('assets/default-profile.png') }}"
                     alt="Profile" class="rounded-circle me-2 border-2 border-primary" width="44" height="44" style="object-fit: cover;">
                <div class="text-start me-2">
                    <span class="fw-semibold text-dark">{{ Auth::user()->name ?? 'Superadmin' }}</span><br>
                    <span class="small text-muted">Super admin account
                        <i class="bi bi-caret-down-fill ms-1"></i>
                    </span>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdownLabel">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('superadmin.profile.edit') }}">
                        <i class="bi bi-person-gear me-2"></i> Manage Account
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="#">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
            <li>
                <a class="dropdown-item d-flex align-items-center" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap 5 Bundle JS (includes Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="card-subtitle mb-1 text-muted">Drivers</h6>
                    <h3 class="card-title mb-0 fw-bold text-primary">{{ $activeDriversCount ?? 0 }}</h3>
                    <small class="text-muted">Total number of active drivers</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                    <i class="bi bi-truck-front-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="card-subtitle mb-1 text-muted">Rides</h6>
                    <h3 class="card-title mb-0 fw-bold text-success">45</h3>
                    <small class="text-muted">Rides finished today</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:56px; height:56px;">
                    <i class="bi bi-currency-dollar fs-3"></i>
                </div>
                <div>
                    <h6 class="card-subtitle mb-1 text-muted">Revenue</h6>
                    <h3 class="card-title mb-0 fw-bold text-warning">$2,300</h3>
                    <small class="text-muted">Today's revenue</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="my-4">
   @include('partials.map', ['drivers' => $drivers])
</div>
@endsection

@push('scripts')
<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endpush
