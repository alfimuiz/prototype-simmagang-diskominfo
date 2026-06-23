<?php

namespace App\Http\Controllers;

use App\Models\SystemNotification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        return view('notifications.index', [
            'notifications' => auth()->user()->systemNotifications()->latest()->paginate(15),
        ]);
    }

    public function markAsRead(SystemNotification $notification, NotificationService $service): RedirectResponse
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $service->markAsRead($notification);

        return redirect()->route('notifications.index')->with('status', 'Notifikasi ditandai sudah dibaca.');
    }
}
