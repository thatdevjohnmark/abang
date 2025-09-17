@props([
    'headers' => [],
    'data' => [],
    'searchable' => false,
    'sortable' => false,
    'actions' => null,
    'emptyMessage' => 'No data available',
    'striped' => true,
    'hover' => true
])

@php
    $tableClasses = 'table';
    if ($striped) $tableClasses .= ' table-striped';
    if ($hover) $tableClasses .= ' table-hover';
@endphp

<div class="table-responsive">
    <table class="{{ $tableClasses }}">
        @if($headers)
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                    @if($actions)
                        <th class="text-end">Actions</th>
                    @endif
                </tr>
            </thead>
        @endif
        
        <tbody>
            @forelse($data as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                    @if($actions)
                        <td class="text-end">
                            {{ $actions($row) }}
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}" class="text-center text-muted py-4">
                        {{ $emptyMessage }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>