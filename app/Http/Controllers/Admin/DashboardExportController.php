<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminDashboardExportRequest;
use App\Services\AdminDashboardExportService;
use Symfony\Component\HttpFoundation\Response;

class DashboardExportController extends Controller
{
    public function __invoke(
        AdminDashboardExportRequest $request,
        AdminDashboardExportService $exportService,
    ): Response {
        return $exportService->export($request->user(), $request->validated());
    }
}
