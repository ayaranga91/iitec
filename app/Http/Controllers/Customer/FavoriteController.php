<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(SeoService $seoService): View
    {
        return view('customer.favorites.index', [
            'favorites' => collect(),
            'seo' => $seoService->forPrivateArea('Favoritos'),
        ]);
    }
}
