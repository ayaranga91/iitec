<?php

namespace App\Services;

use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ProductReviewService
{
    public function __construct(
        private readonly AdminNotificationService $adminNotificationService,
    ) {
    }

    public function approvedForProduct(Product $product): Collection
    {
        return $product->reviews()
            ->with('user')
            ->where('status', ProductReview::STATUS_APPROVED)
            ->latest('approved_at')
            ->latest('id')
            ->get();
    }

    public function approvedMetrics(Product $product): array
    {
        $approvedQuery = $product->reviews()->where('status', ProductReview::STATUS_APPROVED);
        $count = (clone $approvedQuery)->count();
        $average = $count > 0 ? round((float) (clone $approvedQuery)->avg('rating'), 1) : 0.0;

        return [
            'count' => $count,
            'average' => $average,
        ];
    }

    public function store(Product $product, User $user, array $payload): ProductReview
    {
        $verifiedOrder = $this->verifiedOrder($product, $user);

        $review = ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'order_id' => $verifiedOrder?->id,
            'rating' => $payload['rating'],
            'title' => $payload['title'],
            'comment' => $payload['comment'],
            'status' => ProductReview::STATUS_PENDING,
            'is_verified_purchase' => (bool) $verifiedOrder,
        ]);

        $this->adminNotificationService->create(
            type: 'review.pending.'.$review->id,
            title: 'Nueva review pendiente',
            message: $user->name.' envio una opinion para '.$product->name.'.',
            url: route('admin.product-reviews.index'),
            severity: AdminNotification::SEVERITY_INFO,
            createdBy: $user,
        );

        return $review;
    }

    public function verifiedOrder(Product $product, User $user): ?Order
    {
        return Order::query()
            ->where('user_id', $user->id)
            ->whereIn('status', [
                Order::STATUS_PAID,
                Order::STATUS_PREPARING,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
            ])
            ->whereHas('items', fn (Builder $query) => $query->where('product_id', $product->id))
            ->latest('placed_at')
            ->first();
    }

    public function reviewSchema(Product $product, Collection $approvedReviews, array $metrics): array
    {
        $schema = [];

        if ($metrics['count'] > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format((float) $metrics['average'], 1, '.', ''),
                'reviewCount' => $metrics['count'],
            ];

            $schema['review'] = $approvedReviews->take(5)->map(function (ProductReview $review) use ($product) {
                return [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => $review->user?->name ?: 'Cliente IITEC',
                    ],
                    'datePublished' => optional($review->approved_at ?: $review->created_at)->toDateString(),
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => $review->rating,
                        'bestRating' => 5,
                        'worstRating' => 1,
                    ],
                    'name' => $review->title,
                    'reviewBody' => $review->comment,
                    'itemReviewed' => [
                        '@type' => 'Product',
                        'name' => $product->name,
                    ],
                ];
            })->values()->all();
        }

        return $schema;
    }
}
