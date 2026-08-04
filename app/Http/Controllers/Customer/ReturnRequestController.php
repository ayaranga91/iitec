<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreReturnRequest;
use App\Models\Order;
use App\Services\ReturnRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class ReturnRequestController extends Controller
{
    public function store(StoreReturnRequest $request, Order $order, ReturnRequestService $returnRequestService): RedirectResponse
    {
        $this->authorize('view', $order);

        try {
            $returnRequestService->create($order, $request->validated(), $request->user());

            return redirect()
                ->route('customer.orders.show', $order)
                ->with('success', 'Tu solicitud fue registrada correctamente.');
        } catch (ValidationException $exception) {
            return redirect()
                ->route('customer.orders.show', $order)
                ->withErrors($exception->errors())
                ->withInput()
                ->with('error', 'No fue posible registrar la solicitud.');
        }
    }
}
