@if(request()->boolean('modal'))
@yield('content')
@else
    @include('shared.layouts.partials.head')
    
<body>
        <!-- Sidebar -->
        <div class="sidebar">
            @include('shared.layouts.partials.brand-section')
            @include('shared.layouts.partials.user-info')
            @include('shared.layouts.partials.sidebar-navigation')
        </div>
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    
    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
    <!-- Leaflet JS (for maps) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Optional: Google Maps JS API (StreetView only if key is set) -->
    @php($gmapsKey = config('services.google_maps.api_key'))
    @if(!empty($gmapsKey))
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ $gmapsKey }}&libraries=geometry"></script>
    @endif

    <!-- Dynamic Dialog Component -->
    @include('shared.components.dynamic-dialog')
    
    <!-- Global Session Flash Message Handler -->
    @if(session('success'))
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                    // Show success message
                if (window.DynamicDialog) {
                        window.DynamicDialog.show({
                            title: 'Success',
                            message: '{{ session('success') }}',
                            type: 'success',
                            icon: 'fas fa-check-circle'
                        });
                    } else {
                        // Fallback to alert if DynamicDialog is not available
                        alert('{{ session('success') }}');
                }
            });
        </script>
        @endpush
    @endif

    @if(session('error'))
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                    // Show error message
                if (window.DynamicDialog) {
                        window.DynamicDialog.show({
                            title: 'Error',
                            message: '{{ session('error') }}',
                            type: 'error',
                            icon: 'fas fa-exclamation-triangle'
                        });
                    } else {
                        // Fallback to alert if DynamicDialog is not available
                        alert('{{ session('error') }}');
                }
            });
        </script>
        @endpush
    @endif

    @if(session('warning'))
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                    // Show warning message
                if (window.DynamicDialog) {
                        window.DynamicDialog.show({
                            title: 'Warning',
                            message: '{{ session('warning') }}',
                            type: 'warning',
                            icon: 'fas fa-exclamation-triangle'
                        });
                    } else {
                        // Fallback to alert if DynamicDialog is not available
                        alert('{{ session('warning') }}');
                }
            });
        </script>
        @endpush
    @endif

    @if(session('info'))
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                    // Show info message
                if (window.DynamicDialog) {
                        window.DynamicDialog.show({
                            title: 'Information',
                            message: '{{ session('info') }}',
                            type: 'info',
                            icon: 'fas fa-info-circle'
                        });
                    } else {
                        // Fallback to alert if DynamicDialog is not available
                        alert('{{ session('info') }}');
                }
            });
        </script>
        @endpush
    @endif

        <!-- Global Modal System -->
        @include('shared.layouts.partials.modal-system')
        
        <!-- Modal System JavaScript -->
        <script src="{{ asset('js/modal-system.js') }}"></script>
        
        <!-- Loading Modal JavaScript -->
        <script src="{{ asset('js/loading-modal.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
@endif