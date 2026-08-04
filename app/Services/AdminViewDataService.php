<?php

namespace App\Services;

use Illuminate\Support\Collection;

class AdminViewDataService
{
    private ?array $sharedData = null;

    public function __construct(
        private readonly AdminNotificationService $adminNotificationService,
    ) {
    }

    public function shared(): array
    {
        if ($this->sharedData !== null) {
            return $this->sharedData;
        }

        $notifications = collect();
        $unreadCount = 0;

        if (
            auth()->check()
            && auth()->user()->canAccessAdminPanel()
        ) {
            if (request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('admin.notifications.*')) {
                $this->adminNotificationService->syncSystemNotifications(auth()->user());
            }

            $notifications = $this->adminNotificationService->latest(6);
            $unreadCount = $this->adminNotificationService->unreadCount();
        }

        return $this->sharedData = [
            'adminNotifications' => $notifications instanceof Collection ? $notifications : collect($notifications),
            'adminNotificationsUnreadCount' => $unreadCount,
        ];
    }
}
