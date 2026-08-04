<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductQuestionRequest;
use App\Models\Product;
use App\Services\ProductQuestionService;
use Illuminate\Http\RedirectResponse;

class ProductQuestionController extends Controller
{
    public function store(StoreProductQuestionRequest $request, Product $product, ProductQuestionService $questionService): RedirectResponse
    {
        $questionService->store($product, $request->validated(), $request->user());

        return back()->with('status', 'Tu pregunta fue enviada y sera revisada antes de publicarse.');
    }
}
