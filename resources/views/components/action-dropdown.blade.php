{{-- Action Dropdown Component --}}
@props([
    'actions' => [],
    'buttonClass' => 'btn-outline-primary',
    'buttonSize' => 'btn-sm'
])

@php
    // Ensure actions is an array
    $actions = is_array($actions) ? $actions : [];
@endphp

@if(!empty($actions))
<div class="dropdown">
    <button class="btn {{ $buttonSize }} {{ $buttonClass }} border-0 bg-primary bg-opacity-5"
            type="button"
            data-bs-toggle="dropdown">
        <i class="fas fa-ellipsis-h text-primary"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
        @foreach($actions as $action)
            @if(isset($action['type']) && $action['type'] === 'divider')
                <li><hr class="dropdown-divider"></li>
            @else
                <li>
                    <a class="dropdown-item small {{ $action['class'] ?? '' }}" 
                       href="{{ $action['url'] ?? '#' }}"
                       @if(isset($action['onclick'])) onclick="{{ $action['onclick'] }}" @endif>
                        <i class="{{ $action['icon'] ?? 'fas fa-circle' }} me-2 {{ $action['iconClass'] ?? 'text-primary' }}"></i>
                        {{ $action['label'] ?? 'Action' }}
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</div>
@endif
