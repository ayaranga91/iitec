<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminDashboardFilterRequest;
use App\Services\AdminDashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminDashboardFilterRequest $request, AdminDashboardService $dashboardService): View
    {
        return view('admin.dashboard', $dashboardService->build($request->user(), $request->validated()));
    }
}
