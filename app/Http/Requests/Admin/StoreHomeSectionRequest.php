<?php

namespace App\Http\Requests\Admin;

use App\Models\HomeSection;
use Illuminate\Foundation\Http\FormRequest;

class StoreHomeSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar configuracion');
    }

    protected function prepareForValidation(): void
    {
        $settings = $this->input('settings', []);

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'visible_on_mobile' => $this->boolean('visible_on_mobile', true),
            'visible_on_desktop' => $this->boolean('visible_on_desktop', true),
            'sort_order' => (int) ($this->input('sort_order') ?: 0),
            'settings' => is_array($settings) ? $settings : [],
            'items' => is_array($this->input('items')) ? $this->input('items') : [],
        ]);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:'.implode(',', array_keys(HomeSection::types()))],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'background_color' => ['nullable', 'string', 'max:30'],
            'text_color' => ['nullable', 'string', 'max:30'],
            'margin_top' => ['nullable', 'string', 'max:30'],
            'margin_bottom' => ['nullable', 'string', 'max:30'],
            'padding' => ['nullable', 'string', 'max:30'],
            'visible_on_mobile' => ['required', 'boolean'],
            'visible_on_desktop' => ['required', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'settings' => ['nullable', 'array'],
            'settings.source' => ['nullable', 'string', 'max:60'],
            'settings.limit' => ['nullable', 'integer', 'min:1', 'max:16'],
            'settings.layout' => ['nullable', 'string', 'max:60'],
            'settings.banner_placement' => ['nullable', 'string', 'max:60'],
            'settings.secondary_banner_placement' => ['nullable', 'string', 'max:60'],
            'settings.tagline' => ['nullable', 'string', 'max:255'],
            'settings.button_text' => ['nullable', 'string', 'max:120'],
            'settings.button_url' => ['nullable', 'string', 'max:255'],
            'settings.video_url' => ['nullable', 'string', 'max:255'],
            'settings.html' => ['nullable', 'string'],
            'settings.selected_products' => ['nullable', 'array'],
            'settings.selected_products.*' => ['integer'],
            'settings.selected_categories' => ['nullable', 'array'],
            'settings.selected_categories.*' => ['integer'],
            'settings.selected_brands' => ['nullable', 'array'],
            'settings.selected_brands.*' => ['integer'],
            'settings.selected_posts' => ['nullable', 'array'],
            'settings.selected_posts.*' => ['integer'],
            'settings.selected_tags' => ['nullable', 'array'],
            'settings.selected_tags.*' => ['integer'],
            'settings.selected_banners' => ['nullable', 'array'],
            'settings.selected_banners.*' => ['integer'],
            'items' => ['nullable', 'array'],
            'items.*.item_type' => ['nullable', 'string', 'max:60'],
            'items.*.item_id' => ['nullable', 'integer'],
            'items.*.label' => ['nullable', 'string', 'max:255'],
            'items.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
