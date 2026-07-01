<!DOCTYPE html>
<html>
<head>
    <title>Edit Monitor</title>
</head>
<body>
    <h1>Edit Monitor</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('monitors.update', $monitor) }}">
        @csrf
        @method('PUT')

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $monitor->name) }}">

        <label>URL</label>
        <input type="text" name="url" value="{{ old('url', $monitor->url) }}">

        <button type="submit">Save Changes</button>
    </form>
</body>
</html>