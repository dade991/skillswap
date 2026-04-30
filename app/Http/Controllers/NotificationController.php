<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
                                      ->latest()
                                      ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())
                                     ->findOrFail($id);

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
                     ->where('is_read', false)
                     ->update([
                         'is_read' => true,
                         'read_at' => now()
                     ]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        Notification::where('user_id', Auth::id())
                     ->findOrFail($id)
                     ->delete();

        return response()->json(['success' => true]);
    }

    public function destroyAll()
    {
        Notification::where('user_id', Auth::id())->delete();

        return redirect()->back()->with('success', 'All notifications cleared.');
    }

    public function unreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
                              ->where('is_read', false)
                              ->count();

        return response()->json(['count' => $count]);
    }

    public function latest()
    {
        $notifications = Notification::where('user_id', Auth::id())
                                      ->latest()
                                      ->limit(5)
                                      ->get();

        return response()->json(['notifications' => $notifications]);
    }
}