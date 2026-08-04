<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Services\AdminNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNotificationController extends Controller
{
    public function index(Request $request, AdminNotificationService $notificationService): View
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $notificationService->syncSystemNotifications($request->user());

        return view('admin.notifications.index', [
            'notifications' => $notificationService->paginate(),
        ]);
    }

    public function read(Request $request, AdminNotification $adminNotification, AdminNotificationService $notificationService): RedirectResponse
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $notificationService->markAsRead($adminNotification);

        return back()->with('success', 'Notificacion marcada como leida.');
    }

    public function readAll(Request $request, AdminNotificationService $notificationService): RedirectResponse
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $notificationService->markAllAsRead();

        return back()->with('success', 'Todas las notificaciones fueron marcadas como leidas.');
    }

    public function destroy(Request $request, AdminNotification $adminNotification, AdminNotificationService $notificationService): RedirectResponse
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $notificationService->delete($adminNotification);

        return back()->with('success', 'Notificacion eliminada correctamente.');
    }
}
