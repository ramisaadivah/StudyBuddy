<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // Show the latest few notifications for the logged-in user (can be used for a full page, or widget if needed)
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('notifications.index', compact('notifications'));
    }

    // Mark a notification as read (optional, for interactivity)
    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $notification->read = true;
        $notification->save();

        return back();
    }
}
