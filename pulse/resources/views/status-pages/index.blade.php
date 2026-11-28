<!DOCTYPE html>
<html>
<head>
    <title>Status Pages</title>
</head>
<body>
    <h1>Status Pages</h1>

    <a href="{{ route('status-pages.create') }}">+ New Status Page</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Name</th>
                <th>Public URL</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statusPages as $page)
                <tr>
                    <td>{{ $page->name }}</td>
                    <td>
                        <a href="{{ route('status-pages.public', $page->slug) }}" target="_blank">
                            /status/{{ $page->slug }}
                        </a>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('status-pages.destroy', $page) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Delete this status page?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No status pages yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>