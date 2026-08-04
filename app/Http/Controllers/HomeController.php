<?php

namespace App\Http\Controllers;

use App\Services\HomeBuilderService;
use App\Services\SeoService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SeoService $seoService, HomeBuilderService $homeBuilderService): View
    {
        return view('store.home', [
            'homeSections' => $homeBuilderService->storefrontSections(),
            'heroBanners' => collect(),
            'promoBanners' => collect(),
            'miniBanners' => collect(),
            'wideBanners' => collect(),
            'sidebarBanners' => collect(),
            'categoryBanners' => collect(),
            'featuredProducts' => collect(),
            'latestProducts' => collect(),
            'offerProducts' => collect(),
            'brands' => collect(),
            'categories' => collect(),
            'posts' => collect(),
            'commercialTags' => collect(),
            'seo' => $seoService->forHome(),
            'breadcrumbs' => [],
        ]);
    }
}
