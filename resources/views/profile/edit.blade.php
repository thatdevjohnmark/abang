@if(request()->boolean('modal'))
    <!-- Modal Content -->
    <div class="container-fluid p-3">
        <div class="row">
            <div class="col-12 text-white">
                <h5 class="text-primary fw-bold mb-3">
                    <i class="fas fa-user-cog me-2"></i>My Profile
                </h5>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
@else
    @extends('shared.layouts.sidebar')

    @section('title', 'My Profile')

    @section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h2 class="text-primary fw-bold mb-3">My Profile</h2>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
@endif

            <div class="card">
                <div class="card-body p-3">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(request()->boolean('modal'))
                            <input type="hidden" name="modal" value="1">
                        @endif

                        <div class="row g-3">
                            <!-- Profile Image - More Compact -->
                            <div class="col-lg-3 col-md-4 text-center">
                                @php
                                    $defaultAvatar = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9Im5vbmUiIHN0cm9rZT0iI2VlZSIgc3Ryb2tlLXdpZHRoPSIxIiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiPjxwYXRoIGQ9Ik0yMCAyMWE5IDkgMCAwIDAtMTggME0xMiAxM2E1IDUgMCAxIDAgMC0xMCA1IDUgMCAwIDAgMCAxMFoiLz48L3N2Zz4=';
                                    $avatarUrl = $user->profile_image ? asset('storage/' . $user->profile_image) : $defaultAvatar;
                                @endphp
                                <img src="{!! $avatarUrl !!}" id="image-preview" alt="Avatar" class="img-fluid rounded-circle mb-2" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #f0f0f0;">
                                <input type="file" class="form-control form-control-sm" id="profile_image" name="profile_image" accept="image/*">
                                <small class="text-muted d-block mt-1">Max 2MB</small>
                            </div>

                            <!-- User Details - Two Column Layout -->
                            <div class="col-lg-9 col-md-8">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label form-label-sm">Full Name</label>
                                        <input type="text" class="form-control form-control-sm" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label form-label-sm">Email Address</label>
                                        <input type="email" class="form-control form-control-sm" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label form-label-sm">Phone Number</label>
                                        <input type="text" class="form-control form-control-sm" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                    </div>
                                    @if($user->isDriver() || $user->isOperator())
                                        <div class="col-md-6">
                                            <label for="emergency_contact" class="form-label form-label-sm">Emergency Contact</label>
                                            <input type="text" class="form-control form-control-sm" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}">
                                        </div>
                                    @endif
                                    <div class="col-12">
                                        <label for="address" class="form-label form-label-sm">Address</label>
                                        <textarea class="form-control form-control-sm" id="address" name="address" rows="2">{{ old('address', $user->address) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-3">
                        
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-save me-1"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Access & Permissions Card -->
            @php
                $roleName = $user->roles->first() ? ucfirst($user->roles->first()->name) : '—';
                $permissions = method_exists($user, 'getPermissionsArray') ? $user->getPermissionsArray() : [];
                
                // Group permissions by category
                $permissionGroups = [
                    'System' => [],
                    'User Management' => [],
                    'Reservations' => [],
                    'Reports' => [],
                    'Settings' => [],
                    'Driver' => [],
                    'Passenger' => [],
                    'Other' => []
                ];
                
                foreach($permissions as $perm) {
                    $permName = str_replace('_', ' ', $perm);
                    if (str_contains($perm, 'system') || str_contains($perm, 'view_dashboard')) {
                        $permissionGroups['System'][] = $permName;
                    } elseif (str_contains($perm, 'manage_users') || str_contains($perm, 'manage_drivers') || str_contains($perm, 'manage_operators')) {
                        $permissionGroups['User Management'][] = $permName;
                    } elseif (str_contains($perm, 'reservation')) {
                        $permissionGroups['Reservations'][] = $permName;
                    } elseif (str_contains($perm, 'report')) {
                        $permissionGroups['Reports'][] = $permName;
                    } elseif (str_contains($perm, 'setting') || str_contains($perm, 'manage_vehicle') || str_contains($perm, 'manage_route')) {
                        $permissionGroups['Settings'][] = $permName;
                    } elseif (str_contains($perm, 'driver') || str_contains($perm, 'location') || str_contains($perm, 'accept') || str_contains($perm, 'earnings')) {
                        $permissionGroups['Driver'][] = $permName;
                    } elseif (str_contains($perm, 'book') || str_contains($perm, 'cancel') || str_contains($perm, 'rate') || str_contains($perm, 'ride_history')) {
                        $permissionGroups['Passenger'][] = $permName;
                    } else {
                        $permissionGroups['Other'][] = $permName;
                    }
                }
                
                // Remove empty groups
                $permissionGroups = array_filter($permissionGroups, function($group) {
                    return !empty($group);
                });
            @endphp

            <style>
                /* Compact Form Styling */
                .form-label-sm { font-size: 0.875rem; font-weight: 500; margin-bottom: 0.25rem; }
                .form-control-sm { font-size: 0.875rem; padding: 0.375rem 0.5rem; }
                .btn-sm { font-size: 0.875rem; padding: 0.375rem 0.75rem; }
                .badge-sm { font-size: 0.75rem; padding: 0.25rem 0.5rem; }
                
                /* Compact Info Key-Value Pairs */
                .info-kv-compact { display: flex; gap: 0.5rem; align-items: center; margin-bottom: 0.25rem; }
                .info-kv-compact .kv-label-compact { width: 80px; color: var(--text-secondary); font-weight: 500; font-size: 0.875rem; }
                .info-kv-compact .kv-value-compact { color: var(--text-primary); font-size: 0.875rem; }
                
                /* Permission Chips - More Compact */
                .perm-chip { 
                    background: var(--section-bg); color: var(--text-primary); 
                    border: 1px solid var(--border-light); border-radius: 999px; 
                    padding: 0.25rem 0.5rem; font-size: 0.75rem; display: inline-flex; 
                    align-items: center; gap: 0.25rem; margin: 0.15rem; 
                }
                .perm-chip i { color: var(--primary-color); font-size: 0.7rem; }
                
                /* Compact Permission Groups */
                .permission-group { margin-bottom: 0.75rem; }
                .permission-group-header {
                    background: var(--section-bg);
                    border: 1px solid var(--border-light);
                    border-radius: 6px;
                    padding: 0.5rem 0.75rem;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    display: flex;
                    justify-content: between;
                    align-items: center;
                    user-select: none;
                    font-size: 0.875rem;
                }
                .permission-group-header:hover {
                    background: var(--primary-color);
                    color: white;
                    transform: translateY(-1px);
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .permission-group-header:active {
                    transform: translateY(0);
                }
                .permission-group-header i {
                    transition: transform 0.3s ease;
                    font-size: 0.8rem;
                }
                .permission-group-header.collapsed i {
                    transform: rotate(-90deg);
                }
                .permission-group-content {
                    padding: 0.75rem;
                    border: 1px solid var(--border-light);
                    border-top: none;
                    border-radius: 0 0 6px 6px;
                    background: white;
                }
                .permission-group-content.collapse {
                    transition: all 0.3s ease;
                }
                .permission-group-content.collapsing {
                    transition: all 0.3s ease;
                }
            </style>

            <div class="card mt-2">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0 text-primary fw-semibold">
                            <i class="fas fa-shield-alt me-1"></i>Access & Permissions
                        </h6>
                        <span class="badge bg-info text-dark badge-sm">{{ count($permissions) }} permissions</span>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <div class="info-kv-compact"><span class="kv-label-compact">Role</span><span class="kv-value-compact">{{ $roleName }}</span></div>
                            <div class="info-kv-compact"><span class="kv-label-compact">User Type</span><span class="kv-value-compact">{{ ucfirst($user->user_type) }}</span></div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-kv-compact"><span class="kv-label-compact">Status</span>
                                <span class="kv-value-compact">
                                    <span class="badge badge-sm {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($user->status) }}</span>
                                </span>
                            </div>
                            @if($user->operator)
                                <div class="info-kv-compact"><span class="kv-label-compact">Operator</span><span class="kv-value-compact">{{ $user->operator->name }}</span></div>
                            @endif
                            @if($user->isOperator())
                                <div class="info-kv-compact"><span class="kv-label-compact">Drivers</span><span class="kv-value-compact">{{ $user->drivers()->count() }}</span></div>
                                <div class="info-kv-compact"><span class="kv-label-compact">Vehicles</span><span class="kv-value-compact">{{ $user->ownedVehicles()->count() }}</span></div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    @if(!empty($permissions))
                        <div class="permissions-container">
                            @foreach($permissionGroups as $groupName => $groupPermissions)
                                <div class="permission-group">
                                    <div class="permission-group-header" 
                                         data-bs-toggle="collapse" 
                                         data-bs-target="#permissionGroup{{ $loop->index }}" 
                                         aria-expanded="false" 
                                         aria-controls="permissionGroup{{ $loop->index }}">
                                        <div class="d-flex justify-content-between align-items-center w-100">
                                            <span class="fw-semibold">
                                                <i class="fas fa-chevron-down me-1"></i>
                                                {{ $groupName }}
                                                <span class="badge bg-secondary ms-1 badge-sm">{{ count($groupPermissions) }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="permission-group-content collapse" id="permissionGroup{{ $loop->index }}">
                                        <div class="d-flex flex-wrap">
                                            @foreach($groupPermissions as $perm)
                                                <span class="perm-chip">
                                                    <i class="fas fa-key"></i>{{ ucwords($perm) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-muted text-center py-3">
                            <i class="fas fa-lock fa-2x mb-2"></i><br>
                            No permissions assigned.
                        </div>
                    @endif
                </div>
            </div>
@if(request()->boolean('modal'))
        </div>
    </div>
</div>
@else
        </div>
    </div>
</div>
@endsection
@endif

@push('scripts')
<script>
    // Profile image preview
    document.getElementById('profile_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const imagePreview = document.getElementById('image-preview');
                imagePreview.src = e.target.result; // Update the src for instant preview
            }
            
            reader.readAsDataURL(file);
        }
    });

    // Bootstrap-compatible permission group functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Bootstrap collapse events for icon rotation
        const collapseElements = document.querySelectorAll('.permission-group-content');
        
        collapseElements.forEach(function(element) {
            element.addEventListener('show.bs.collapse', function() {
                const header = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if (header) {
                    header.classList.remove('collapsed');
                    const icon = header.querySelector('i');
                    if (icon) {
                        icon.style.transform = 'rotate(0deg)';
                    }
                }
            });
            
            element.addEventListener('hide.bs.collapse', function() {
                const header = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if (header) {
                    header.classList.add('collapsed');
                    const icon = header.querySelector('i');
                    if (icon) {
                        icon.style.transform = 'rotate(-90deg)';
                    }
                }
            });
        });
        
        // Initialize all headers as collapsed
        const headers = document.querySelectorAll('.permission-group-header');
        headers.forEach(header => {
            header.classList.add('collapsed');
            const icon = header.querySelector('i');
            if (icon) {
                icon.style.transform = 'rotate(-90deg)';
            }
        });
    });
</script>
@endpush
