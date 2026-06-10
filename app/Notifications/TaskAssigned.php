<?php
namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssigned extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Task $task) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New task assigned: {$this->task->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("You have been assigned a new task in the Project Management System.")
            ->line("**Task:** {$this->task->title}")
            ->line("**Project:** {$this->task->project->name}")
            ->line("**Priority:** " . ucfirst($this->task->priority))
            ->line("**Due Date:** " . ($this->task->due_date?->format('d M Y') ?? 'Not set'))
            ->action('View Task', url("/tasks/{$this->task->id}"))
            ->line('Please log in to review the task details.');
    }
}
