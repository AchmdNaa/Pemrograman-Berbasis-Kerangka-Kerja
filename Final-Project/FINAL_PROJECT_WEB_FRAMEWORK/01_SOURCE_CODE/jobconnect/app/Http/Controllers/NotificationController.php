<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->userNotifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /** Tandai dibaca lalu buka tautan notifikasi. */
    public function open(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        // Hanya izinkan path internal (mencegah open redirect)
        $url = $notification->url;
        if (! $url || ! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return redirect()->route('notifications.index');
        }

        return redirect($url);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->userNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
