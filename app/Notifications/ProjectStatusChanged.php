<?php
namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Project $project,
        public string  $oldStatus,
        public string  $newStatus
    ) {}

    public function via($notifiable): array { return ['mail']; }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Project status updated: {$this->project->name}")
            ->greeting("Hello {$notifiable->name},")
            ->line("The status of project **{$this->project->name}** has been updated.")
            ->line("**From:** " . ucfirst(str_replace('_', ' ', $this->oldStatus)))
            ->line("**To:** " . ucfirst(str_replace('_', ' ', $this->newStatus)))
            ->action('View Project', url("/projects/{$this->project->id}"))
            ->line('Log in to see the latest project details.');
    }
}
