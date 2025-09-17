@props([
    'id' => 'modal',
    'title' => 'Modal',
    'icon' => 'fa-cube',
    'size' => 'lg',
    'centered' => true,
    'scrollable' => true,
    'backdrop' => true,
    'keyboard' => true,
    'footer' => null,
    'loading' => false
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true" 
     data-bs-backdrop="{{ $backdrop ? 'true' : 'false' }}" 
     data-bs-keyboard="{{ $keyboard ? 'true' : 'false' }}">
    <div class="modal-dialog modal-dialog-{{ $centered ? 'centered' : '' }} modal-dialog-{{ $scrollable ? 'scrollable' : '' }} modal-{{ $size }}">
        <div class="modal-content shadow-lg rounded-3 border-0">
            
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="{{ $id }}Label">
                    <i class="fas {{ $icon }} me-2 text-white"></i>
                    {{ $title }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                @if($loading)
                    <div class="d-flex align-items-center justify-content-center py-5">
                        <div class="spinner-border text-primary me-3" role="status"></div>
                        <span>Loading...</span>
                    </div>
                @else
                    {{ $slot }}
                @endif
            </div>

            <!-- Modal Footer -->
            @if($footer)
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @endif

        </div>
    </div>
</div>