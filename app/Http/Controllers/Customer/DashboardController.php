<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, SeoService $seoService): View
    {
        $user = $request->user();

        return view('customer.dashboard', [
            'customerUser' => $user,
            'metrics' => [
                'orders' => $user->orders()->count(),
                'addresses' => $user->customer?->addresses()->count() ?? 0,
                'favorites' => 0,
            ],
            'seo' => $seoService->forPrivateArea('Mi cuenta'),
        ]);
    }
}
