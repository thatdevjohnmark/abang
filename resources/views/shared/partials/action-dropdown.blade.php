<!-- Action Dropdown Component -->
<div class="dropdown">
    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="dropdown">
        <i class="fas fa-ellipsis-h"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
        @if(isset($showView) && $showView)
            <li>
                <a class="dropdown-item" href="{{ $viewUrl ?? '#' }}">
                    <i class="fas fa-eye me-2 text-primary"></i>View Details
                </a>
            </li>
        @endif
        
        @if(isset($showEdit) && $showEdit)
            <li>
                <a class="dropdown-item" href="{{ $editUrl ?? '#' }}">
                    <i class="fas fa-edit me-2 text-warning"></i>Edit
                </a>
            </li>
        @endif
        
        @if(isset($showHistory) && $showHistory)
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item" href="{{ $historyUrl ?? '#' }}">
                    <i class="fas fa-history me-2 text-info"></i>View History
                </a>
            </li>
        @endif
        
        @if(isset($showDelete) && $showDelete)
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ $deleteUrl ?? '#' }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger" 
                            onclick="return confirm('{{ $deleteConfirmMessage ?? 'Are you sure you want to delete this item?' }}')">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </form>
            </li>
        @endif
        
        @if(isset($customActions))
            @foreach($customActions as $action)
                <li>
                    <a class="dropdown-item" href="{{ $action['url'] ?? '#' }}">
                        <i class="{{ $action['icon'] ?? 'fas fa-cog' }} me-2"></i>{{ $action['text'] }}
                    </a>
                </li>
            @endforeach
        @endif
    </ul>
</div>
