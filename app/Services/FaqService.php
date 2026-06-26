<?php

namespace App\Services;

use App\Models\Faq;
use Illuminate\Support\Collection;

class FaqService
{
    public function activeByCategory(string $category): Collection
    {
        return Faq::query()
            ->where('category', $category)
            ->where('is_active', true)
            ->ordered()
            ->get();
    }

    public function schemaItems(string $category): array
    {
        return $this->activeByCategory($category)
            ->map(fn (Faq $faq) => [
                'question' => $faq->question,
                'answer' => $faq->answer ?: 'Respuesta pendiente.',
            ])
            ->all();
    }
}
