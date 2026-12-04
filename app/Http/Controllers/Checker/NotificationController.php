<?php

namespace App\Http\Controllers\Checker;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('branch');

        $notifications = Notification::query()
            ->where('user_id', $user->user_id)
            ->orderByDesc('date_sent')
            ->paginate(30);

        return view('checker.notifications', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'active' => 'notifications',
            'notifications' => $notifications,
        ]);
    }

    public function markRead(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->user_id, 403);

        $notification->is_read = true;
        $notification->save();

        return redirect()
            ->route('checker.notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        Notification::query()
            ->where('user_id', $request->user()->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()
            ->route('checker.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}
