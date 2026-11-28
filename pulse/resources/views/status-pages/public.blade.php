<!DOCTYPE html>
<html>
<head>
    <title>{{ $statusPage->name }} — Status</title>
</head>
<body>
    <h1>{{ $statusPage->name }}</h1>

    @foreach ($monitors as $monitor)
        <div style="border:1px solid #ccc; padding:12px; margin-bottom:12px;">
            <strong>{{ $monitor->name }}</strong>
            —
          @php
    $statusLabel = match ($monitor->last_status) {
        'up' => '🟢 Operational',
        'down' => '🔴 Down',
        default => '⚪ Pending first check',
    };
@endphp

<span>{{ $statusLabel }}</span>
            @if ($monitor->incidents->isNotEmpty())
                <h4>Recent Incidents</h4>
                <ul>
                    @foreach ($monitor->incidents as $incident)
                        <li>
                            Started {{ $incident->started_at->diffForHumans() }}
                            @if ($incident->resolved_at)
                                — resolved after {{ $incident->duration_seconds }}s
                            @else
                                — <strong>ongoing</strong>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach
</body>
</html>