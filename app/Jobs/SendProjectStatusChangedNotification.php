<?php

namespace App\Jobs;

use App\Models\Project;
use App\Mail\ProjectStatusChangedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendProjectStatusChangedNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Project $project, public string $oldStatus)
    {
    }

    public function handle(): void
    {
        // Notify all project members about the status change
        foreach ($this->project->members as $member) {
            Mail::to($member->email)
                ->send(new ProjectStatusChangedMail($this->project, $this->oldStatus));
        }
    }
}
