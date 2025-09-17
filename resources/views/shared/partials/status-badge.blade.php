<!-- Status Badge Component -->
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
        'banned' => [
            'class' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25',
            'icon' => 'fas fa-circle',
            'text' => 'Banned'
        ],
        'online' => [
            'class' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
            'icon' => 'fas fa-map-marker-alt',
            'text' => 'Online'
        ],
        'offline' => [
            'class' => 'bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25',
            'icon' => 'fas fa-map-marker-alt',
            'text' => 'Offline'
        ]
    ];
    
    $config = $statusConfig[$status] ?? $statusConfig['inactive'];
@endphp

<span class="badge {{ $config['class'] }}">
    <i class="{{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
</span>
