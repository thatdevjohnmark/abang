<!-- Filter Section Component -->
<div class="card mb-4">
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ $action ?? request()->url() }}" class="row g-3">
            <!-- Search -->
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0" 
                           placeholder="{{ $searchPlaceholder ?? 'Search...' }}" 
                           value="{{ request('search') }}"
                           aria-label="Search">
                </div>
            </div>

            <!-- Status Filter -->
            @if(isset($showStatusFilter) && $showStatusFilter)
            <div class="col-md-3">
                <select name="status" class="form-select" aria-label="Filter by status">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    @if(isset($showBannedStatus) && $showBannedStatus)
                        <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>Banned</option>
                    @endif
                </select>
            </div>
            @endif

            <!-- Additional Filters -->
            @if(isset($additionalFilters))
                {!! $additionalFilters !!}
            @endif

            <!-- Filter Button -->
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>

            <!-- Clear Button -->
            <div class="col-md-2">
                <a href="{{ $action ?? request()->url() }}" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-times me-2"></i> Clear
                </a>
            </div>
        </form>

        <!-- Quick Filter Pills -->
        <div class="d-flex align-items-center justify-content-between mt-4 pt-3 border-top">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $action ?? request()->url() }}" 
                   class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                    All
                </a>
                <a href="{{ $action ?? request()->url() }}?status=active" 
                   class="btn btn-sm {{ request('status') == 'active' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Active
                </a>
                <a href="{{ $action ?? request()->url() }}?status=inactive" 
                   class="btn btn-sm {{ request('status') == 'inactive' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Inactive
                </a>
                @if(isset($showBannedStatus) && $showBannedStatus)
                    <a href="{{ $action ?? request()->url() }}?status=banned" 
                       class="btn btn-sm {{ request('status') == 'banned' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Banned
                    </a>
                @endif
            </div>
            <span class="text-muted small">
                {{ $paginationInfo ?? '' }}
            </span>
        </div>
    </div>
</div>
