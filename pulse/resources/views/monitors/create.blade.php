<!DOCTYPE html>
<html>
<head>
    <title>New Monitor</title>
</head>
<body>
    <h1>New Monitor</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('monitors.store') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>URL</label>
        <input type="text" name="url" value="{{ old('url') }}">

        <button type="submit">Create Monitor</button>
    </form>
</body>
</html>