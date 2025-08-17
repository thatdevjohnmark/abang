{{-- Search and Filter Component --}}
@props([
    'route' => '#',
    'searchPlaceholder' => 'Search...',
    'searchValue' => '',
    'statusOptions' => [],
    'statusValue' => '',
    'quickFilters' => [],
    'totalItems' => 0,
    'currentPage' => [],
    'showQuickFilters' => true
])

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3">
        <!-- Filter Form -->
        <form method="GET" action="{{ $route }}" class="d-flex flex-wrap gap-2">
            
            <!-- Search -->
            <div class="input-group input-group-sm flex-grow-1" style="max-width: 350px;">
                <span class="input-group-text bg-light border-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <input type="text" 
                       name="search" 
                       class="form-control border-0 bg-light" 
                       placeholder="{{ $searchPlaceholder }}" 
                       value="{{ $searchValue }}"
                       aria-label="{{ $searchPlaceholder }}">
            </div>

            <!-- Status Filter -->
            @if(!empty($statusOptions))
            <select name="status" class="form-select form-select-sm border-0 bg-light" style="max-width: 180px;" aria-label="Filter by status">
                <option value="">All Status</option>
                @foreach($statusOptions as $value => $label)
                    <option value="{{ $value }}" {{ $statusValue == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @endif

            <!-- Filter Button -->
            <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center">
                <i class="fas fa-filter me-1"></i> Filter
            </button>

            <!-- Clear Button -->
            <a href="{{ $route }}" class="btn btn-outline-secondary btn-sm d-flex align-items-center">
                <i class="fas fa-times me-1"></i> Clear
            </a>
        </form>

        <!-- Quick Filter Pills -->
        @if($showQuickFilters && !empty($quickFilters))
        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
            <div class="d-flex flex-wrap gap-2">
                @foreach($quickFilters as $filter)
                    <a href="{{ $filter['url'] }}" 
                       class="btn btn-sm rounded-pill {{ $filter['active'] ? 'btn-primary' : 'btn-light border' }}">
                        {{ $filter['label'] }}
                    </a>
                @endforeach
            </div>
            <span class="small text-muted">
                {{ $currentPage['from'] ?? 0 }}–{{ $currentPage['to'] ?? 0 }} of {{ $totalItems }}
            </span>
        </div>
        @endif
    </div>
</div>
