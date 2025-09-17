<table class="table">
    <thead>
        <tr>
            <th>Driver ID</th>
            <th>Name</th>
            <th>Total Rides</th>
            <th>Rating</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report->data as $driver)
            <tr>
                <td class="font-semibold">{{ $driver['id'] ?? 'N/A' }}</td>
                <td class="font-semibold">{{ $driver['name'] ?? 'N/A' }}</td>
                <td>{{ $driver['total_rides'] ?? '0' }}</td>
                <td>
                    <span class="status-badge status-active">
                        {{ $driver['rating'] ?? 'N/A' }} ⭐
                    </span>
                </td>
                <td>
                    <span class="status-badge status-active">Active</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center" style="padding: 30px; color: #666;">
                    No driver performance data available
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
