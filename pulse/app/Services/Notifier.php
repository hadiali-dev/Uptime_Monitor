<?php

namespace App\Services;

use App\Models\ApiToken;
use App\Models\Monitor;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Notifier
{
    /**
     * Notify a user about a monitor status change.
     *
     * @param bool $sendEmail If false, skips email notification (used when email is handled by queued notification)
     */
    public function statusChanged(Monitor $monitor, int $userId, string $newStatus, bool $sendEmail = true): void
    {
        $user = User::find($userId);
        if (! $user) {
            return;
        }
        $prefs = NotificationPreference::forUser($user->id);

        $subject = $newStatus === 'down'
            ? "[Pulse] {$monitor->name} is DOWN"
            : "[Pulse] {$monitor->name} is back UP";

        $body = $this->renderBody($monitor, $newStatus);

        // Always log so we have a record regardless of channel state.
        Log::info('pulse.status_changed', [
            'user_id'   => $user->id,
            'monitor'   => $monitor->name,
            'url'       => $monitor->url,
            'status'    => $newStatus,
        ]);

        // 1. Email - skip if $sendEmail is false (email handled by queued notification)
        if ($sendEmail && $prefs->email_enabled) {
            try {
                Mail::raw($body, function ($message) use ($user, $subject) {
                    $message->to($user->email)->subject($subject);
                });
            } catch (\Throwable $e) {
                Log::warning('pulse.email_failed', ['err' => $e->getMessage()]);
            }
        }

        // 2. Generic webhook
        if ($prefs->webhook_url) {
            $this->postWebhook($prefs->webhook_url, [
                'event'     => 'monitor.status_changed',
                'monitor'   => [
                    'id'   => $monitor->id,
                    'name' => $monitor->name,
                    'url'  => $monitor->url,
                ],
                'status'    => $newStatus,
                'timestamp' => now()->toIso8601String(),
            ]);
        }

        // 3. Slack-compatible webhook
        if ($prefs->slack_webhook_url) {
            $this->postWebhook($prefs->slack_webhook_url, [
                'text' => "{$subject}\n{$monitor->url}\n{$body}",
            ]);
        }
    }

    private function postWebhook(string $url, array $payload): void
    {
        // Validate URL for SSRF protection
        $urlValidator = app(UrlValidator::class);
        $validation = $urlValidator->validate($url);
        if (!$validation['valid']) {
            Log::warning('pulse.webhook_blocked', [
                'url' => parse_url($url, PHP_URL_HOST),
                'reason' => $validation['error'],
            ]);
            return;
        }

        try {
            Http::connectTimeout(5)->timeout(10)->post($url, $payload);
        } catch (\Throwable $e) {
            Log::warning('pulse.webhook_failed', [
                'url' => parse_url($url, PHP_URL_HOST),
                'err' => $e->getMessage(),
            ]);
        }
    }

    private function renderBody(Monitor $monitor, string $status): string
    {
        $url = route('monitors.show', $monitor);

        return implode("\n", [
            "Monitor: {$monitor->name}",
            "URL:     {$monitor->url}",
            "Status:  {$status}",
            "When:    " . now()->toDayDateTimeString(),
            "",
            "Open: {$url}",
        ]);
    }
}
