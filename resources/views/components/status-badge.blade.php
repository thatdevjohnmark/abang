{{-- Status Badge Component --}}
@props([
    'status' => 'active',
    'size' => 'small'
])

@php
    $statusConfig = [
        'active' => [
            'class' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
            'icon' => 'fas fa-circle',
            'text' => 'Active'
        ],
        'inactive' => [
            'class' => 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25',
            'icon' => 'fas fa-circle',
            'text' => 'Inactive'
        ],
        'pending' => [
            'class' => 'bg-info bg-opacity-10 text-info border border-info border-opacity-25',
            'icon' => 'fas fa-clock',
            'text' => 'Pending'
        ],
        'suspended' => [
            'class' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25',
            'icon' => 'fas fa-ban',
            'text' => 'Suspended'
        ]
    ];
    
    $config = $statusConfig[$status] ?? $statusConfig['inactive'];
@endphp

<span class="badge {{ $config['class'] }} {{ $size }}">
    <i class="{{ $config['icon'] }} me-1" style="font-size: 5px;"></i>{{ $config['text'] }}
</span>
