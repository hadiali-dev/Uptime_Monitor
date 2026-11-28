<?php

namespace Tests\Feature;

use App\Events\MonitorStatusChanged;
use App\Listeners\HandleMonitorStatusChange;
use App\Listeners\SendStatusChangeNotification;
use App\Models\Check;
use App\Models\Monitor;
use App\Models\NotificationPreference;
use App\Models\User;
use App\Notifications\MonitorStatusChangedNotification;
use App\Services\Notifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DuplicateNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Before fix: This test shows 2 emails (duplicate bug)
     * After fix: This test should show 1 email
     */
    public function test_status_change_sends_one_email_not_two(): void
    {
        // Use array mail driver so we can count both Mail::raw() and notification emails
        config(['mail.default' => 'array']);
        Notification::fake();

        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'up',
            'interval_seconds' => 60,
        ]);

        // Create notification preference with email enabled
        NotificationPreference::create([
            'user_id' => $user->id,
            'email_enabled' => true,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'down',
            'checked_at' => now(),
        ]);

        // Dispatch the event
        MonitorStatusChanged::dispatch($monitor, 'up', 'down', $check);

        // Count emails from array mail driver (catches Mail::raw from HandleMonitorStatusChange)
        $mailer = Mail::mailer();
        $reflection = new \ReflectionClass($mailer);
        $transportProperty = $reflection->getProperty('transport');
        $transportProperty->setAccessible(true);
        $transport = $transportProperty->getValue($mailer);
        $mailCount = count($transport->messages());

        // Check if notification was sent (from SendStatusChangeNotification)
        Notification::assertSentTo($user, MonitorStatusChangedNotification::class);

        // Total should be 1 (after fix) not 2 (before fix)
        // Before fix: mailCount=1 (HandleMonitorStatusChange) + notification=1 (SendStatusChangeNotification) = 2 emails
        // After fix: mailCount=0 (email disabled in HandleMonitorStatusChange) + notification=1 (SendStatusChangeNotification) = 1 email
        $this->assertEquals(1, $mailCount + 1, 'Should send exactly 1 email total');
    }

    public function test_webhook_still_fires_on_status_change(): void
    {
        Http::fake();

        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'up',
            'interval_seconds' => 60,
        ]);

        // Set up notification preferences with webhook
        NotificationPreference::create([
            'user_id' => $user->id,
            'email_enabled' => true,
            'webhook_url' => 'https://example.com/webhook',
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'down',
            'checked_at' => now(),
        ]);

        MonitorStatusChanged::dispatch($monitor, 'up', 'down', $check);

        Http::assertSentCount(1);
    }

    public function test_incident_created_on_down_status(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'up',
            'interval_seconds' => 60,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'down',
            'checked_at' => now(),
        ]);

        MonitorStatusChanged::dispatch($monitor, 'up', 'down', $check);

        $this->assertDatabaseHas('incidents', [
            'monitor_id' => $monitor->id,
            'resolved_at' => null,
        ]);
    }

    public function test_incident_resolved_on_up_status(): void
    {
        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'down',
            'interval_seconds' => 60,
        ]);

        // Create an open incident
        $incident = $monitor->incidents()->create([
            'started_at' => now()->subHour(),
            'resolved_at' => null,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'up',
            'checked_at' => now(),
        ]);

        MonitorStatusChanged::dispatch($monitor, 'down', 'up', $check);

        $incident->refresh();
        $this->assertNotNull($incident->resolved_at);
    }

    public function test_handle_monitor_status_change_does_not_send_email_directly(): void
    {
        config(['mail.default' => 'array']);
        Notification::fake();

        $user = User::factory()->create();
        $monitor = Monitor::factory()->create([
            'user_id' => $user->id,
            'last_status' => 'up',
            'interval_seconds' => 60,
        ]);

        NotificationPreference::create([
            'user_id' => $user->id,
            'email_enabled' => true,
        ]);

        $check = Check::factory()->create([
            'monitor_id' => $monitor->id,
            'status' => 'down',
            'checked_at' => now(),
        ]);

        // Directly call the listener
        $listener = app(HandleMonitorStatusChange::class);
        $listener->handle(new MonitorStatusChanged($monitor, 'up', 'down', $check));

        // HandleMonitorStatusChange should NOT send email directly (email handled by queued notification)
        $mailer = Mail::mailer();
        $reflection = new \ReflectionClass($mailer);
        $transportProperty = $reflection->getProperty('transport');
        $transportProperty->setAccessible(true);
        $transport = $transportProperty->getValue($mailer);
        $mailCount = count($transport->messages());

        // After fix: 0 emails via Mail::raw (email is handled by SendStatusChangeNotification)
        $this->assertEquals(0, $mailCount, 'HandleMonitorStatusChange should NOT send email via Mail::raw after fix');
    }
}