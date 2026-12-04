<?php

namespace App\Http\Controllers\Cashier;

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

        return view('cashier.notifications', [
            'currentUser' => $user,
            'branch' => $user->branch,
            'notifications' => $notifications,
            'active' => 'notifications',
        ]);
    }

    public function markRead(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->user_id, 403);

        $notification->is_read = true;
        $notification->save();

        return redirect()
            ->route('cashier.notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        Notification::query()
            ->where('user_id', $request->user()->user_id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()
            ->route('cashier.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}
