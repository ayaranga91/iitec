<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class WishlistService
{
    private const SESSION_KEY = 'guest_wishlist_key';

    private ?array $resolvedIds = null;

    private ?array $summaryData = null;

    public function items(): Collection
    {
        return $this->baseQuery()
            ->with([
                'product.category',
                'product.brand',
                'product.images',
            ])
            ->withCount('product')
            ->latest()
            ->get();
    }

    public function products(): Collection
    {
        return $this->items()
            ->pluck('product')
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return $this->baseQuery()->count();
    }

    public function has(Product|int $product): bool
    {
        $productId = $product instanceof Product ? $product->id : (int) $product;

        return $this->baseQuery()->where('product_id', $productId)->exists();
    }

    public function ids(): array
    {
        if ($this->resolvedIds !== null) {
            return $this->resolvedIds;
        }

        return $this->resolvedIds = $this->baseQuery()->pluck('product_id')->map(fn ($id) => (int) $id)->all();
    }

    public function add(Product $product): void
    {
        $this->baseQuery()->firstOrCreate([
            'product_id' => $product->id,
        ], $this->ownershipPayload());

        $this->flushMemoizedState();
    }

    public function remove(Product $product): void
    {
        $this->baseQuery()->where('product_id', $product->id)->delete();
        $this->flushMemoizedState();
    }

    public function syncSessionToUser(User $user): void
    {
        $sessionKey = Session::get(self::SESSION_KEY);

        if (! $sessionKey) {
            return;
        }

        $productIds = Wishlist::query()
            ->whereNull('user_id')
            ->where('session_id', $sessionKey)
            ->pluck('product_id');

        foreach ($productIds as $productId) {
            Wishlist::query()->firstOrCreate([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
        }

        Wishlist::query()
            ->whereNull('user_id')
            ->where('session_id', $sessionKey)
            ->delete();

        $this->flushMemoizedState();
    }

    public function summary(): array
    {
        if ($this->summaryData !== null) {
            return $this->summaryData;
        }

        $ids = $this->ids();

        return $this->summaryData = [
            'count' => count($ids),
            'ids' => $ids,
        ];
    }

    private function flushMemoizedState(): void
    {
        $this->resolvedIds = null;
        $this->summaryData = null;
    }

    private function baseQuery(): Builder
    {
        return Wishlist::query()->where(function (Builder $query) {
            if (Auth::check()) {
                $query->where('user_id', Auth::id());

                return;
            }

            $query
                ->whereNull('user_id')
                ->where('session_id', $this->resolveSessionKey());
        });
    }

    private function ownershipPayload(): array
    {
        if (Auth::check()) {
            return [
                'user_id' => Auth::id(),
                'session_id' => null,
            ];
        }

        return [
            'user_id' => null,
            'session_id' => $this->resolveSessionKey(),
        ];
    }

    private function resolveSessionKey(): string
    {
        $key = Session::get(self::SESSION_KEY);

        if (! $key) {
            $key = (string) Str::uuid();
            Session::put(self::SESSION_KEY, $key);
        }

        return $key;
    }
}
