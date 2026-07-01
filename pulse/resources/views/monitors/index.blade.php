<!DOCTYPE html>
<html>
<head>
    <title>Monitors</title>
</head>
<body>
    <h1>Monitors</h1>

    <a href="{{ route('monitors.create') }}">+ New Monitor</a>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Name</th>
                <th>URL</th>
                <th>Interval</th>
                <th>Status</th>
                <th>Last Checked</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($monitors as $monitor)
                <tr>
                    <td>{{ $monitor->name }}</td>
                    <td>{{ $monitor->url }}</td>
                    <td>{{ $monitor->interval_seconds }}s</td>
                    <td>{{ $monitor->is_active ? 'Active' : 'Paused' }}</td>
                    <td>{{ $monitor->last_checked_at?->diffForHumans() ?? 'Never' }}</td>
                    <td>
                        <a href="{{ route('monitors.edit', $monitor) }}">Edit</a>

                        <form method="POST" action="{{ route('monitors.destroy', $monitor) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this monitor?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No monitors yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>