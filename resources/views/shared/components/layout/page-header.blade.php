@props([
    'title' => 'Page Title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'actions' => null,
    'icon' => null
])

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1 class="page-title d-flex align-items-center">
                @if($icon)
                    <i class="fas {{ $icon }} me-3 text-primary"></i>
                @endif
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="page-subtitle text-muted mb-0">{{ $subtitle }}</p>
            @endif
            @if($breadcrumbs)
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach($breadcrumbs as $breadcrumb)
                            <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                                @if($loop->last)
                                    {{ $breadcrumb['title'] }}
                                @else
                                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['title'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
            @endif
        </div>
        @if($actions)
            <div class="page-actions">
                @if(is_array($actions))
                    @foreach($actions as $action)
                        @if(isset($action['href']))
                            <a href="{{ $action['href'] }}" class="btn {{ $action['class'] ?? 'btn-primary' }}"
                               @if(isset($action['data']))
                                   @foreach($action['data'] as $key => $value)
                                       data-{{ $key }}="{{ $value }}"
                                   @endforeach
                               @endif>
                                @if(isset($action['icon']))
                                    <i class="fas {{ $action['icon'] }} me-2"></i>
                                @endif
                                {{ $action['text'] }}
                            </a>
                        @elseif(isset($action['onclick']))
                            <button type="button" class="btn {{ $action['class'] ?? 'btn-primary' }}" 
                                    onclick="{{ $action['onclick'] }}"
                                    @if(isset($action['data']))
                                        @foreach($action['data'] as $key => $value)
                                            data-{{ $key }}="{{ $value }}"
                                        @endforeach
                                    @endif>
                                @if(isset($action['icon']))
                                    <i class="fas {{ $action['icon'] }} me-2"></i>
                                @endif
                                {{ $action['text'] }}
                            </button>
                        @endif
                    @endforeach
                @else
                    {{ $actions }}
                @endif
            </div>
        @endif
    </div>
</div>