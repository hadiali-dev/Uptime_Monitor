<!DOCTYPE html>
<html>
<head>
    <title>New Status Page</title>
</head>
<body>
    <h1>New Status Page</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('status-pages.store') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>Slug (used in the public URL)</label>
        <input type="text" name="slug" value="{{ old('slug') }}">
        <small>Will be accessible at /status/your-slug</small>

        <fieldset>
            <legend>Monitors to include</legend>

            @forelse ($monitors as $monitor)
                <label>
                    <input
                        type="checkbox"
                        name="monitor_ids[]"
                        value="{{ $monitor->id }}"
                        {{ in_array($monitor->id, old('monitor_ids', [])) ? 'checked' : '' }}
                    >
                    {{ $monitor->name }} ({{ $monitor->url }})
                </label><br>
            @empty
                <p>You don't have any monitors yet.</p>
            @endforelse
        </fieldset>

        <button type="submit">Create Status Page</button>
    </form>
</body>
</html>