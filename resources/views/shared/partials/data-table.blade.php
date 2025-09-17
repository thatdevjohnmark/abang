<!-- Data Table Component -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th class="text-primary fw-semibold">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    {!! $rowTemplate($item) !!}
                @empty
                    <tr>
                        <td colspan="{{ count($headers) }}" class="text-center py-5">
                            <div class="py-4">
                                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                     style="width: 64px; height: 64px;">
                                    <i class="{{ $emptyIcon ?? 'fas fa-users' }} text-primary fs-4"></i>
                                </div>
                                <h5 class="text-muted mb-2">{{ $emptyTitle ?? 'No items found' }}</h5>
                                <p class="text-muted mb-3">{{ $emptyMessage ?? 'Get started by adding your first item.' }}</p>
                                @if(isset($emptyAction))
                                    {!! $emptyAction !!}
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($pagination) && $pagination->hasPages())
        <div class="card-footer bg-white border-0 d-flex justify-content-center py-3">
            {{ $pagination->appends(request()->query())->links() }}
        </div>
    @endif
</div>
