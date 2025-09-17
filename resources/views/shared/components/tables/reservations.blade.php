@props(['reservations' => collect()])

@if($reservations && $reservations->count() > 0)
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-2">Passenger</th>
                    <th class="py-2">Status</th>
                    <th class="py-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations->take(5) as $reservation)
                    <tr>
                        <td class="py-2">
                            <div class="d-flex align-items-center">
                                @if($reservation->passenger && $reservation->passenger->profile_image)
                                    <img src="{{ asset('storage/' . $reservation->passenger->profile_image) }}" 
                                         alt="Avatar" class="rounded-circle me-2" style="width: 24px; height: 24px;">
                                @else
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 24px; height: 24px; font-size: 10px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                                <div class="fw-medium small">{{ ($reservation->passenger->name ?? 'N/A') }}</div>
                            </div>
                        </td>
                        <td class="py-2">
                            @switch($reservation->status)
                                @case('pending')
                                    <span class="badge bg-warning">Pending</span>
                                    @break
                                @case('accepted')
                                    <span class="badge bg-info">Accepted</span>
                                    @break
                                @case('completed')
                                    <span class="badge bg-success">Completed</span>
                                    @break
                                @case('cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                            @endswitch
                        </td>
                        <td class="py-2">
                            <div class="small text-muted">{{ $reservation->created_at->format('M d, H:i') }}</div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-center py-3">
        <i class="fas fa-calendar text-muted mb-2" style="font-size: 2rem;"></i>
        <div class="text-muted small">No reservations yet</div>
    </div>
@endif
