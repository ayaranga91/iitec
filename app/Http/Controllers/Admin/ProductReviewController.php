<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewModerationRequest;
use App\Models\AdminNotification;
use App\Models\ProductReview;
use App\Services\AdminNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function index(Request $request): View
    {
        $reviews = ProductReview::query()
            ->with(['product', 'user', 'order'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('rating'), fn ($query) => $query->where('rating', (int) $request->integer('rating')))
            ->when($request->filled('product'), function ($query) use ($request) {
                $term = trim((string) $request->string('product'));
                $query->whereHas('product', fn ($productQuery) => $productQuery->where('name', 'like', "%{$term}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.product-reviews.index', [
            'reviews' => $reviews,
            'filters' => $request->only(['status', 'rating', 'product']),
            'statuses' => ProductReview::statuses(),
        ]);
    }

    public function update(
        ReviewModerationRequest $request,
        ProductReview $productReview,
        AdminNotificationService $adminNotificationService
    ): RedirectResponse
    {
        $status = $request->validated('status');

        $productReview->update([
            'status' => $status,
            'admin_note' => $request->validated('admin_note'),
            'approved_at' => $status === ProductReview::STATUS_APPROVED ? Carbon::now() : null,
        ]);

        $adminNotificationService->create(
            type: 'review.moderated.'.$productReview->id.'.'.$status,
            title: $status === ProductReview::STATUS_APPROVED ? 'Review aprobada' : 'Review rechazada',
            message: 'La opinion de '.$productReview->user?->name.' para '.$productReview->product?->name.' cambio a '.$status.'.',
            url: route('admin.product-reviews.index'),
            severity: $status === ProductReview::STATUS_APPROVED ? AdminNotification::SEVERITY_SUCCESS : AdminNotification::SEVERITY_WARNING,
            createdBy: $request->user(),
        );

        return back()->with('success', 'Opinion actualizada correctamente.');
    }

    public function destroy(ProductReview $productReview): RedirectResponse
    {
        $productReview->delete();

        return back()->with('success', 'Opinion eliminada correctamente.');
    }
}
