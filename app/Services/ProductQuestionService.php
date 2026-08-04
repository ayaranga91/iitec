<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Product;
use App\Models\ProductQuestion;
use App\Models\User;
use Illuminate\Support\Collection;

class ProductQuestionService
{
    public function __construct(
        private readonly AdminNotificationService $adminNotificationService,
    ) {
    }

    public function answeredForProduct(Product $product): Collection
    {
        return $product->questions()
            ->with(['user', 'answeredBy'])
            ->where('status', ProductQuestion::STATUS_ANSWERED)
            ->latest('answered_at')
            ->latest('id')
            ->get();
    }

    public function store(Product $product, array $payload, ?User $user = null): ProductQuestion
    {
        $question = ProductQuestion::create([
            'product_id' => $product->id,
            'user_id' => $user?->id,
            'customer_name' => $user?->name ?: ($payload['customer_name'] ?? null),
            'customer_email' => $user?->email ?: ($payload['customer_email'] ?? null),
            'question' => $payload['question'],
            'status' => ProductQuestion::STATUS_PENDING,
        ]);

        $this->adminNotificationService->create(
            type: 'question.pending.'.$question->id,
            title: 'Nueva pregunta de producto',
            message: ($question->display_name).' consulto sobre '.$product->name.'.',
            url: route('admin.product-questions.index'),
            severity: AdminNotification::SEVERITY_INFO,
            createdBy: $user,
        );

        return $question;
    }
}
