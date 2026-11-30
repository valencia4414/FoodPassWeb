<?php

namespace App\Http\Controllers;

use App\Services\FoodPassApiClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(FoodPassApiClient $foodPassApi): View
    {
        return view('notifications.index', [
            'notifications' => $foodPassApi->getNotifications(),
        ]);
    }

    public function markAsRead(FoodPassApiClient $foodPassApi): RedirectResponse
    {
        $foodPassApi->markNotificationsAsRead();

        return redirect()->route('notificaciones.index')
            ->with('success', 'Notificaciones marcadas como leídas.');
    }
}
