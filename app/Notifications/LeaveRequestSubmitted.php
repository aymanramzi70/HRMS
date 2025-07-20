<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Leave;

class LeaveRequestSubmitted extends Notification implements ShouldQueue // <--- يمكن إضافة ShouldQueue للمعالجة في الخلفية
{
    use Queueable;

    public $leave;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail']; // <--- أضف 'mail' هنا
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = __('messages.New Leave Request') . ' - ' . $this->leave->employee->first_name_en . ' ' . $this->leave->employee->last_name_en;

        return (new MailMessage)
            ->subject($subject)
            ->line(__('messages.You have a new leave request submitted by') . ' ' .
                (app()->getLocale() == 'ar' ? $this->leave->employee->first_name_ar . ' ' . $this->leave->employee->last_name_ar : $this->leave->employee->first_name_en . ' ' . $this->leave->employee->last_name_en) . '.')
            ->line(__('messages.Leave Type') . ': ' .
                (app()->getLocale() == 'ar' ? $this->leave->leaveType->name_ar : $this->leave->leaveType->name_en))
            ->line(__('messages.Dates') . ': ' . $this->leave->start_date->format('Y-m-d') . ' - ' . $this->leave->end_date->format('Y-m-d'))
            ->action(__('messages.View Request'), url('/leaves/' . $this->leave->id))
            ->line(__('messages.Thank you for using our application!'));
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
            'employee_name_en' => $this->leave->employee->first_name_en . ' ' . $this->leave->employee->last_name_en,
            'employee_name_ar' => $this->leave->employee->first_name_ar . ' ' . $this->leave->employee->last_name_ar,
            'leave_type_en' => $this->leave->leaveType->name_en,
            'leave_type_ar' => $this->leave->leaveType->name_ar,
            'start_date' => $this->leave->start_date->format('Y-m-d'),
            'end_date' => $this->leave->end_date->format('Y-m-d'),
            'message' => 'New leave request submitted.',
        ];
    }
}


// namespace App\Notifications;

// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Notifications\Messages\MailMessage;
// use Illuminate\Notifications\Notification;
// use App\Models\Leave; // استيراد نموذج الإجازة

// class LeaveRequestSubmitted extends Notification
// {
//     use Queueable;

//     public $leave; // لتمكين الوصول إلى بيانات طلب الإجازة

//     /**
//      * Create a new notification instance.
//      */
//     public function __construct(Leave $leave)
//     {
//         $this->leave = $leave;
//     }

//     /**
//      * Get the notification's delivery channels.
//      *
//      * @return array<int, string>
//      */
//     public function via(object $notifiable): array
//     {
//         // يمكن هنا تحديد قنوات الإرسال: 'database' للإشعارات داخل التطبيق، 'mail' للبريد الإلكتروني
//         return ['database']; // سنبدأ بقاعدة البيانات فقط
//     }

//     /**
//      * Get the mail representation of the notification.
//      */
//     public function toMail(object $notifiable): MailMessage
//     {
//         // هذا الجزء يستخدم إذا كنت ترغب في إرسال الإشعار عبر البريد الإلكتروني
//         // ستحتاج إلى إعداد SMTP في ملف .env
//         return (new MailMessage)
//             ->line('New leave request submitted by ' . $this->leave->employee->first_name_en . ' ' . $this->leave->employee->last_name_en)
//             ->action('View Request', url('/leaves/' . $this->leave->id))
//             ->line('Thank you for using our application!');
//     }

//     /**
//      * Get the array representation of the notification.
//      *
//      * @return array<string, mixed>
//      */
//     public function toArray(object $notifiable): array
//     {
//         // هذا هو المحتوى الذي سيتم تخزينه في جدول notifications
//         return [
//             'leave_id' => $this->leave->id,
//             'employee_name_en' => $this->leave->employee->first_name_en . ' ' . $this->leave->employee->last_name_en,
//             'employee_name_ar' => $this->leave->employee->first_name_ar . ' ' . $this->leave->employee->last_name_ar,
//             'leave_type_en' => $this->leave->leaveType->name_en,
//             'leave_type_ar' => $this->leave->leaveType->name_ar,
//             'start_date' => $this->leave->start_date->format('Y-m-d'),
//             'end_date' => $this->leave->end_date->format('Y-m-d'),
//             'message' => 'New leave request submitted.', // رسالة افتراضية، يمكن ترجمتها لاحقاً
//         ];
//     }
// }


// namespace App\Notifications;

// use Illuminate\Bus\Queueable;
// use Illuminate\Contracts\Queue\ShouldQueue;
// use Illuminate\Notifications\Messages\MailMessage;
// use Illuminate\Notifications\Notification;

// class LeaveRequestSubmitted extends Notification
// {
//     use Queueable;

//     /**
//      * Create a new notification instance.
//      */
//     public function __construct()
//     {
//         //
//     }

//     /**
//      * Get the notification's delivery channels.
//      *
//      * @return array<int, string>
//      */
//     public function via(object $notifiable): array
//     {
//         return ['mail'];
//     }

//     /**
//      * Get the mail representation of the notification.
//      */
//     public function toMail(object $notifiable): MailMessage
//     {
//         return (new MailMessage)
//             ->line('The introduction to the notification.')
//             ->action('Notification Action', url('/'))
//             ->line('Thank you for using our application!');
//     }

//     /**
//      * Get the array representation of the notification.
//      *
//      * @return array<string, mixed>
//      */
//     public function toArray(object $notifiable): array
//     {
//         return [
//             //
//         ];
//     }
// }
