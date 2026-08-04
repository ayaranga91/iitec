<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateReturnRequestStatusRequest;
use App\Models\ReturnRequest;
use App\Services\ReturnRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnRequestController extends Controller
{
    public function index(Request $request, ReturnRequestService $returnRequestService): View
    {
        $filters = $request->only(['status', 'type', 'date_from', 'date_to']);

        return view('admin.returns.index', [
            'returnRequests' => $returnRequestService->paginateForAdmin($filters),
            'filters' => $filters,
            'statuses' => ReturnRequest::statuses(),
            'types' => ReturnRequest::types(),
        ]);
    }

    public function show(ReturnRequest $returnRequest): View
    {
        return view('admin.returns.show', [
            'returnRequest' => $returnRequest->load(['order.items.product', 'orderItem.product', 'user', 'reviewer']),
            'statuses' => ReturnRequest::statuses(),
        ]);
    }

    public function update(
        UpdateReturnRequestStatusRequest $request,
        ReturnRequest $returnRequest,
        ReturnRequestService $returnRequestService
    ): RedirectResponse {
        $returnRequestService->updateStatus($returnRequest, $request->validated(), $request->user());

        return redirect()
            ->route('admin.returns.show', $returnRequest)
            ->with('success', 'Solicitud actualizada correctamente.');
    }
}
