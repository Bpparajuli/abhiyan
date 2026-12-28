<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Crm\UserNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function unreadCount(Request $request)
    {
        $count = UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function recent(Request $request)
    {
        $notifications = UserNotification::with('notification')
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($userNotification) {
                return [
                    'id' => $userNotification->id,
                    'is_read' => (bool) $userNotification->is_read,
                    'created_at' => optional($userNotification->created_at)->toIso8601String(),
                    'notification' => [
                        'title' => optional($userNotification->notification)->title ?? 'Notification',
                        'message' => optional($userNotification->notification)->message ?? '',
                        'type' => optional($userNotification->notification)->type,
                    ],
                ];
            })
            ->values();

        return response()->json(['notifications' => $notifications]);
    }

    public function markAsRead(Request $request, $id)
    {
        $userNotification = UserNotification::where('user_id', auth()->id())
            ->where('id', $id)
            ->first();

        if ($userNotification) {
            $userNotification->update(['is_read' => true, 'read_at' => now()]);
        }

        return response()->json(['success' => true]);
    }

    public function markAllAsRead(Request $request)
    {
        UserNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
