<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductQuestionModerationRequest;
use App\Models\AdminNotification;
use App\Models\ProductQuestion;
use App\Services\AdminNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ProductQuestionController extends Controller
{
    public function index(Request $request): View
    {
        $questions = ProductQuestion::query()
            ->with(['product', 'user', 'answeredBy'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('product'), function ($query) use ($request) {
                $term = trim((string) $request->string('product'));
                $query->whereHas('product', fn ($productQuery) => $productQuery->where('name', 'like', "%{$term}%"));
            })
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.product-questions.index', [
            'questions' => $questions,
            'filters' => $request->only(['status', 'product', 'date_from', 'date_to']),
            'statuses' => ProductQuestion::statuses(),
        ]);
    }

    public function update(
        ProductQuestionModerationRequest $request,
        ProductQuestion $productQuestion,
        AdminNotificationService $adminNotificationService
    ): RedirectResponse
    {
        $status = $request->validated('status');

        $productQuestion->update([
            'status' => $status,
            'answer' => $status === ProductQuestion::STATUS_ANSWERED ? $request->validated('answer') : null,
            'admin_note' => $request->validated('admin_note'),
            'answered_by' => $status === ProductQuestion::STATUS_ANSWERED ? $request->user()->id : null,
            'answered_at' => $status === ProductQuestion::STATUS_ANSWERED ? Carbon::now() : null,
        ]);

        $adminNotificationService->create(
            type: 'question.moderated.'.$productQuestion->id.'.'.$status,
            title: $status === ProductQuestion::STATUS_ANSWERED ? 'Pregunta respondida' : 'Pregunta rechazada',
            message: 'La pregunta sobre '.$productQuestion->product?->name.' fue actualizada a '.$status.'.',
            url: route('admin.product-questions.index'),
            severity: $status === ProductQuestion::STATUS_ANSWERED ? AdminNotification::SEVERITY_SUCCESS : AdminNotification::SEVERITY_WARNING,
            createdBy: $request->user(),
        );

        return back()->with('success', 'Pregunta actualizada correctamente.');
    }

    public function destroy(ProductQuestion $productQuestion): RedirectResponse
    {
        $productQuestion->delete();

        return back()->with('success', 'Pregunta eliminada correctamente.');
    }
}
