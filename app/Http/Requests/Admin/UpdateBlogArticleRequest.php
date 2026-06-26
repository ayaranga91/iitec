<?php

namespace App\Http\Requests\Admin;

use App\Models\BlogArticle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('gestionar blog') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'author_id' => $this->input('author_id') ?: $this->route('article')?->author_id ?: $this->user()?->id,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_articles', 'slug')->ignore($this->route('article'))],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'author_id' => ['nullable', 'exists:users,id'],
            'blog_category_id' => ['nullable', 'exists:blog_categories,id'],
            'status' => ['required', Rule::in([BlogArticle::STATUS_DRAFT, BlogArticle::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'canonical_url' => ['nullable', 'url'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'schema_type' => ['required', Rule::in(['Article', 'BlogPosting', 'FAQPage'])],
        ];
    }
}
