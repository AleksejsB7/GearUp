<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class NotificationInboxController extends Controller
{
    public function readAll(): RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    }

    public function open(string $id): RedirectResponse
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url']);
    }
}
