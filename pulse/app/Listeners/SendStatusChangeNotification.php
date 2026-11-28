<?php

namespace App\Listeners;

use App\Events\MonitorStatusChanged;
use App\Notifications\MonitorStatusChangedNotification;

class SendStatusChangeNotification
{
    // app/Listeners/SendStatusChangeNotification.php

    public function handle(MonitorStatusChanged $event): void
    {
        $event->monitor->user?->notify(
            new MonitorStatusChangedNotification(
                $event->monitor,
                $event->oldStatus,
                $event->newStatus,
                $event->check,
            )
        );
    }
}
