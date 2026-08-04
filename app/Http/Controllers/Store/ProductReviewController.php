<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductReviewRequest;
use App\Models\Product;
use App\Services\ProductReviewService;
use Illuminate\Http\RedirectResponse;

class ProductReviewController extends Controller
{
    public function store(StoreProductReviewRequest $request, Product $product, ProductReviewService $reviewService): RedirectResponse
    {
        $reviewService->store($product, $request->user(), $request->validated());

        return back()->with('status', 'Tu opinion fue enviada y quedo pendiente de revision.');
    }
}
