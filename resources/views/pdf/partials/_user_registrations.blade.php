<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>User Type</th>
            <th>Registration Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($report->data as $user)
            <tr>
                <td class="font-semibold">{{ $user['id'] }}</td>
                <td class="font-semibold">{{ $user['name'] }}</td>
                <td>{{ $user['email'] }}</td>
                <td>
                    <span class="status-badge status-active">
                        {{ ucfirst($user['user_type']) }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('M j, Y H:i') }}</td>
                <td>
                    <span class="status-badge status-active">Active</span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 30px; color: #666;">
                    No user registrations found for the selected period
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
