<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification; // استيراد نموذج الإشعار من قاعدة البيانات

class NotificationController extends Controller
{
    /**
     * Display a listing of all notifications for the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(15); // جلب جميع الإشعارات مع ترقيم الصفحات

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markAsRead(DatabaseNotification $notification)
    {
        // التأكد أن المستخدم يملك هذا الإشعار
        if (Auth::id() !== $notification->notifiable_id) {
            abort(403);
        }

        $notification->markAsRead();

        // يمكن إعادة التوجيه إلى صفحة الإشعار نفسه إذا أردت
        // حالياً، سنعيد التوجيه إلى صفحة الإشعارات الرئيسية
        return redirect()->route('notifications.index')->with('success', __('messages.Notification marked as read.'));
    }

    /**
     * Mark all notifications as read for the authenticated user.
     */
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return redirect()->back()->with('success', __('messages.All notifications marked as read.'));
    }
}
