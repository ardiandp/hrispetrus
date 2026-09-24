<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display the authenticated user's notifications.
     */
    public function index(Request $request): View
    {
        return view('notifications.index', [
            'notifications' => $request->user()->notifications()->orderByDesc('created_at')->paginate(15),
        ]);
    }

    /**
     * Mark the specified notification as read.
     */
    public function read(Request $request, DatabaseNotification $notification): RedirectResponse
    {
        abort_unless(
            $notification->notifiable_id === $request->user()->id
                && $notification->notifiable_type === User::class,
            403
        );

        $notification->markAsRead();

        return redirect()->back()->with('success', __('Notifikasi ditandai sebagai dibaca.'));
    }
}
