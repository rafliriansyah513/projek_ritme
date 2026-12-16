<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markRead(Request $request, int $notificationId): RedirectResponse
    {
        $notification = Notification::query()
            ->where('user_id', $request->user()->user_id)
            ->where('notification_id', $notificationId)
            ->firstOrFail();

        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        return back()->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        Notification::query()
            ->where('user_id', $request->user()->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('status', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    public function destroy(Request $request, int $notificationId): RedirectResponse
    {
        Notification::query()
            ->where('user_id', $request->user()->user_id)
            ->where('notification_id', $notificationId)
            ->firstOrFail()
            ->delete();

        return back()->with('status', 'Notifikasi dihapus dari kotak masuk Anda.');
    }
}
