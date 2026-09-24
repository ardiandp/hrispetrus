<?php

namespace App\Notifications;

use App\Models\Recruitment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RecruitmentRequestDecided extends Notification
{
    use Queueable;

    public function __construct(public Recruitment $recruitment) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $recruitment = $this->recruitment->load(['approver']);

        return [
            'title' => __('Permintaan rekrutmen diperbarui'),
            'message' => __('Permintaan rekrutmen ":job" ditandai :status'.($recruitment->approver ? ' oleh '.$recruitment->approver->name : ''), [
                'job' => $recruitment->job_title,
                'status' => $recruitment->status->value,
            ]),
            'url' => route('recruitment.show', $recruitment),
            'recruitment_id' => $recruitment->id,
            'job_title' => $recruitment->job_title,
            'status' => $recruitment->status->value,
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(object $notifiable): string
    {
        return 'recruitment_request_decided';
    }
}
