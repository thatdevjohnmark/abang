{{-- Data Table Component --}}
@props([
    'headers' => [],
    'rows' => [],
    'emptyState' => null,
    'pagination' => null,
    'tableClass' => 'table-hover align-middle mb-0 table-sm'
])

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table {{ $tableClass }}">
            @if(!empty($headers))
            <thead class="bg-primary bg-opacity-5">
                <tr>
                    @foreach($headers as $header)
                        <th class="border-0 px-3 py-2 text-primary small fw-semibold">{{ strtoupper($header) }}</th>
                    @endforeach
                </tr>
            </thead>
            @endif
            <tbody>
                @if(!empty($rows))
                    {{ $slot }}
                @else
                    <tr>
                        <td colspan="{{ count($headers) }}" class="px-3 py-4 text-center">
                            @if($emptyState)
                                {!! $emptyState !!}
                            @else
                                <div class="py-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                                         style="width: 48px; height: 48px;">
                                        <i class="fas fa-inbox text-primary"></i>
                                    </div>
                                    <h6 class="text-muted mb-1">No data found</h6>
                                    <p class="text-muted small mb-0">No records match your criteria.</p>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    @if($pagination && $pagination->hasPages())
        <div class="card-footer bg-white border-0 d-flex justify-content-center py-2">
            {{ $pagination }}
        </div>
    @endif
</div>
