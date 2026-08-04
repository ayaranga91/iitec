<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class StorefrontViewDataService
{
    private ?array $sharedData = null;

    public function __construct(
        private readonly GeneralSettingsService $generalSettingsService,
        private readonly WishlistService $wishlistService,
        private readonly ProductCompareService $productCompareService,
        private readonly CartService $cartService,
    ) {
    }

    public function shared(): array
    {
        if ($this->sharedData !== null) {
            return $this->sharedData;
        }

        $cart = $this->cartService->currentWithItems();
        $wishlistSummary = $this->wishlistService->summary();

        return $this->sharedData = [
            'companySettings' => $this->generalSettingsService->publicData(),
            'wishlistSummary' => $wishlistSummary,
            'compareSummary' => $this->productCompareService->summary(),
            'storeHeaderData' => [
                'categories' => $this->headerCategories(),
                'cart' => $cart,
                'cartCount' => $cart->items->sum('quantity'),
                'cartTotal' => $cart->total,
                'wishlistCount' => $wishlistSummary['count'] ?? 0,
            ],
        ];
    }

    private function headerCategories()
    {
        return Cache::remember('storefront.header.categories', now()->addMinutes(10), function () {
            return Category::query()
                ->roots()
                ->menuVisible()
                ->with(['children' => fn ($query) => $query->menuVisible()])
                ->take(12)
                ->get();
        });
    }
}
