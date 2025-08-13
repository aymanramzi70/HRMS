<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Leave;
class LeaveRequestStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;
    public $leave;
    public $oldStatus;
    public function __construct(Leave $leave, $oldStatus)
    {
        $this->leave = $leave;
        $this->oldStatus = $oldStatus;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }
    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $statusMessageLine = match ($this->leave->status) {
            'approved' => __('messages.Your leave request has been approved.'),
            'rejected' => __('messages.Your leave request has been rejected.'),
            'cancelled' => __('messages.Your leave request has been cancelled.'),
            default => __('messages.The status of your leave request has been updated.'),
        };
        $subject = __('messages.Leave Request Status Update') . ' - ' .
            (app()->getLocale() == 'ar' ? $this->leave->leaveType->name_ar : $this->leave->leaveType->name_en);
        $mailMessage = (new MailMessage)
            ->subject($subject)
            ->line($statusMessageLine)
            ->line(__('messages.Leave Type') . ': ' .
                (app()->getLocale() == 'ar' ? $this->leave->leaveType->name_ar : $this->leave->leaveType->name_en))
            ->line(__('messages.Dates') . ': ' . $this->leave->start_date->format('Y-m-d') . ' - ' . $this->leave->end_date->format('Y-m-d'))
            ->line(__('messages.New Status') . ': ' . __('messages.' . ucfirst($this->leave->status)));
        if ($this->leave->status === 'rejected' && $this->leave->rejection_reason) {
            $mailMessage->line(__('messages.Reason for Rejection') . ': ' . $this->leave->rejection_reason);
        }
        $mailMessage->action(__('messages.View Request'), url('/leaves/' . $this->leave->id))
            ->line(__('messages.Thank you for using our application!'));
        return $mailMessage;
    }
    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'leave_id' => $this->leave->id,
            'new_status' => $this->leave->status,
            'old_status' => $this->oldStatus,
            'leave_type_en' => $this->leave->leaveType->name_en,
            'leave_type_ar' => $this->leave->leaveType->name_ar,
            'start_date' => $this->leave->start_date->format('Y-m-d'),
            'end_date' => $this->leave->end_date->format('Y-m-d'),
            'rejection_reason' => $this->leave->rejection_reason,
            'message' => 'Leave request status updated to ' . $this->leave->status . '.',
        ];
    }
}
