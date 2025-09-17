@props(['vehicles' => collect()])

@if($vehicles->count() > 0)
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-2">Vehicle</th>
                    <th class="py-2">Type</th>
                    <th class="py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicles as $vehicle)
                    <tr>
                        <td class="py-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-car text-primary me-2"></i>
                                <div>
                                    <div class="fw-medium small">{{ $vehicle->plate_number }}</div>
                                    <small class="text-muted">{{ ($vehicle->model ?? 'N/A') }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="py-2">
                            <span class="badge bg-info">{{ ucfirst($vehicle->vehicle_type ?? 'N/A') }}</span>
                        </td>
                        <td class="py-2">
                            @if($vehicle->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-center py-3">
        <i class="fas fa-car text-muted mb-2" style="font-size: 2rem;"></i>
        <div class="text-muted small">No vehicles assigned</div>
    </div>
@endif
