<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\SeoService;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(SeoService $seoService): View
    {
        return view('store.offers.index', [
            'products' => Product::query()
                ->with(['category', 'brand', 'images'])
                ->where('is_active', true)
                ->where(function ($query) {
                    $query
                        ->whereNotNull('offer_price')
                        ->orWhereNotNull('compare_price');
                })
                ->orderByDesc('published_at')
                ->paginate(12),
            'seo' => $seoService->forOffers(),
        ]);
    }
}
