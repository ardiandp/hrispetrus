<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LeaveRequestDecided extends Notification
{
    use Queueable;

    public function __construct(public LeaveRequest $leaveRequest) {}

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
    public function toDatabase(object $notifiable): array
    {
        $leaveRequest = $this->leaveRequest->load(['leaveType', 'approver']);

        return [
            'leave_request_id' => $leaveRequest->id,
            'status' => $leaveRequest->status->value,
            'leave_type' => $leaveRequest->leaveType?->name,
            'start_date' => $leaveRequest->start_date?->toDateString(),
            'end_date' => $leaveRequest->end_date?->toDateString(),
            'duration_days' => $leaveRequest->duration_days,
            'rejection_reason' => $leaveRequest->rejection_reason,
            'decided_by' => $leaveRequest->approver?->name,
        ];
    }

    /**
     * Get the notification's database type.
     */
    public function databaseType(object $notifiable): string
    {
        return 'leave_request_decided';
    }
}
