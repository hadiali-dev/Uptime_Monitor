<?php

namespace App\Notifications;

use App\Models\Check;
use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MonitorStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Monitor $monitor,
        public ?string $oldStatus,
        public string $newStatus,
        public ?Check $check,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $notifiable->refresh();

        return $this->newStatus === 'down'
            ? $this->downMessage()
            : $this->upMessage();
    }

    protected function downMessage(): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("🔴 {$this->monitor->name} is DOWN")
            ->greeting("{$this->monitor->name} just went down")
            ->line("URL: {$this->monitor->url}")
            ->line("Detected at: {$this->check?->checked_at?->format('Y-m-d H:i:s')}");

        if ($this->check?->status_code) {
            $mail->line("Status code: {$this->check->status_code}");
        }

        if ($this->check?->error_message) {
            $mail->line("Error: {$this->check->error_message}");
        }

        return $mail;
    }

    protected function upMessage(): MailMessage
    {
        $incident = $this->monitor->incidents()->latest('started_at')->first();

        $mail = (new MailMessage)
            ->subject("✅ {$this->monitor->name} is back UP")
            ->greeting("{$this->monitor->name} has recovered")
            ->line("URL: {$this->monitor->url}")
            ->line("Recovered at: {$this->check?->checked_at?->format('Y-m-d H:i:s')}");

        if ($this->check?->response_time_ms) {
            $mail->line("Response time: {$this->check->response_time_ms}ms");
        }

        if ($incident?->duration_seconds) {
            $mail->line('Total downtime: '.$this->formatDuration($incident->duration_seconds));
        }

        return $mail;
    }

    protected function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds}s";
        }

        return intdiv($seconds, 60).'m '.($seconds % 60).'s';
    }
}
