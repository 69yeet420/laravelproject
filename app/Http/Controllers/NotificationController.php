<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{

    private function getNotifiable()
    {
        $user = auth()->user();
        // Teachers use the Teacher model (your existing approach)
        if ($user->isTeacher() && $user->teacher) {
            return $user->teacher;
        }
        // Admins and others use User directly
        return $user;
    }

    /**
     * Full notifications page.
     */
    public function index(Request $request)
    {
        $notifiable = $this->getNotifiable();

        $query = $notifiable->notifications();

        if ($request->filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($request->filter === 'read') {
            $query->whereNotNull('read_at');
        }

        $notifications = $query->latest()->paginate(15)->withQueryString();
        $unreadCount = $notifiable->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Fetch notifications as JSON
     */
    public function fetch()
    {
        $notifiable = $this->getNotifiable();
        return response()->json([
            'notifications' => $notifiable->notifications()->latest()->take(10)->get(),
            'unread_count' => $notifiable->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markRead(string $id)
    {
        $this->getNotifiable()->notifications()->findOrFail($id)->markAsRead();
        return back();
    }


    /**
     * Mark all notifications as read.
     */
    public function markAllRead()
    {
        $this->getNotifiable()->unreadNotifications->markAsRead();
        return back();
    }

}
