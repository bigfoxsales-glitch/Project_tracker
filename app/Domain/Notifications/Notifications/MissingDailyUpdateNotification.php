<?php

namespace App\Domain\Notifications\Notifications;

use App\Domain\Projects\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MissingDailyUpdateNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Project $project) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject('Daily update missing: '.$this->project->sales_order_number)->line('A daily update is missing for '.$this->project->title);
    }

    public function toArray(object $notifiable): array
    {
        return ['project_id' => $this->project->id, 'message' => 'Daily update missing'];
    }
}
