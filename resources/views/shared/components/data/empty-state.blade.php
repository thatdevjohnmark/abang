@props([
    'icon' => 'fa-inbox',
    'title' => 'No Data Found',
    'message' => 'There are no items to display at this time.',
    'action' => null
])

<div class="text-center py-5">
    <div class="mb-4">
        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" 
             style="width: 80px; height: 80px;">
            <i class="fas {{ $icon }} fa-2x text-muted"></i>
        </div>
    </div>
    
    <h5 class="text-muted mb-2">{{ $title }}</h5>
    <p class="text-muted mb-4">{{ $message }}</p>
    
    @if($action)
        <a href="{{ $action['href'] ?? '#' }}" 
           class="btn {{ $action['class'] ?? 'btn-primary' }}">
            @if(isset($action['icon']))
                <i class="fas {{ $action['icon'] }} me-2"></i>
            @endif
            {{ $action['text'] ?? 'Take Action' }}
        </a>
    @endif
</div>