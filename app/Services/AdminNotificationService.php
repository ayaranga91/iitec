<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AdminNotificationService
{
    private bool $systemNotificationsSynced = false;

    private ?int $unreadCounter = null;

    public function create(
        string $type,
        string $title,
        string $message,
        ?string $url = null,
        string $severity = AdminNotification::SEVERITY_INFO,
        ?User $createdBy = null,
    ): AdminNotification {
        return AdminNotification::query()->create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'severity' => $severity,
            'created_by' => $createdBy?->id,
        ]);
    }

    public function createOnce(
        string $type,
        string $title,
        string $message,
        ?string $url = null,
        string $severity = AdminNotification::SEVERITY_INFO,
        ?User $createdBy = null,
    ): AdminNotification {
        $notification = AdminNotification::query()->firstOrNew(['type' => $type]);
        $notification->fill([
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'severity' => $severity,
            'created_by' => $createdBy?->id,
        ]);

        if (! $notification->exists) {
            $notification->save();
        }

        return $notification;
    }

    public function latest(int $limit = 8)
    {
        return AdminNotification::query()
            ->latest()
            ->take($limit)
            ->get();
    }

    public function unreadCount(): int
    {
        if ($this->unreadCounter !== null) {
            return $this->unreadCounter;
        }

        return $this->unreadCounter = AdminNotification::query()->whereNull('read_at')->count();
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return AdminNotification::query()
            ->with('creator')
            ->latest()
            ->paginate($perPage);
    }

    public function markAsRead(AdminNotification $notification): void
    {
        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
            $this->unreadCounter = null;
        }
    }

    public function markAllAsRead(): void
    {
        AdminNotification::query()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        $this->unreadCounter = null;
    }

    public function delete(AdminNotification $notification): void
    {
        $notification->delete();
    }

    public function syncSystemNotifications(?User $user = null): void
    {
        if ($this->systemNotificationsSynced) {
            return;
        }

        $this->syncLowStockNotifications($user);
        $this->syncFailedJobNotifications($user);
        $this->systemNotificationsSynced = true;
        $this->unreadCounter = null;
    }

    private function syncLowStockNotifications(?User $user = null): void
    {
        Product::query()
            ->whereColumn('stock', '<=', 'min_stock')
            ->take(20)
            ->get()
            ->each(function (Product $product) use ($user) {
                $this->createOnce(
                    type: 'stock_low.'.$product->id,
                    title: 'Stock bajo detectado',
                    message: "{$product->name} tiene stock {$product->stock} y minimo {$product->min_stock}.",
                    url: route('admin.inventory.index'),
                    severity: AdminNotification::SEVERITY_WARNING,
                    createdBy: $user,
                );
            });
    }

    private function syncFailedJobNotifications(?User $user = null): void
    {
        DB::table('failed_jobs')
            ->latest('failed_at')
            ->limit(20)
            ->get()
            ->each(function (object $job) use ($user) {
                $payload = json_decode($job->payload, true);
                $displayName = $payload['displayName'] ?? ($payload['job'] ?? 'Job fallido');

                $this->createOnce(
                    type: 'failed_job.'.$job->uuid,
                    title: 'Job fallido en cola',
                    message: $displayName,
                    url: route('admin.queues.show', $job->uuid),
                    severity: AdminNotification::SEVERITY_DANGER,
                    createdBy: $user,
                );
            });
    }
}
