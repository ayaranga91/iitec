<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request, SeoService $seoService): View
    {
        return view('customer.addresses.index', [
            'addresses' => $request->user()->customer?->addresses()->latest()->get() ?? collect(),
            'seo' => $seoService->forPrivateArea('Mis direcciones'),
        ]);
    }
}
