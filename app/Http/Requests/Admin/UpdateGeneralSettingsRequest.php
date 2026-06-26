<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        return [
            'company.trade_name' => ['required', 'string', 'max:160'],
            'company.legal_name' => ['nullable', 'string', 'max:160'],
            'company.ruc' => ['nullable', 'string', 'max:20'],
            'company.address' => ['nullable', 'string', 'max:255'],
            'company.department' => ['nullable', 'string', 'max:120'],
            'company.province' => ['nullable', 'string', 'max:120'],
            'company.district' => ['nullable', 'string', 'max:120'],
            'company.phone' => ['nullable', 'string', 'max:40'],
            'company.whatsapp' => ['nullable', 'string', 'max:40'],
            'company.main_email' => ['nullable', 'email', 'max:255'],
            'company.sales_email' => ['nullable', 'email', 'max:255'],
            'company.support_email' => ['nullable', 'email', 'max:255'],
            'company.business_hours' => ['nullable', 'string', 'max:255'],
            'company.logo_main' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'company.logo_light' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'company.favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico', 'max:2048'],
            'company.facebook' => ['nullable', 'url', 'max:255'],
            'company.instagram' => ['nullable', 'url', 'max:255'],
            'company.tiktok' => ['nullable', 'url', 'max:255'],
            'company.youtube' => ['nullable', 'url', 'max:255'],
            'company.linkedin' => ['nullable', 'url', 'max:255'],
            'company.short_message' => ['nullable', 'string', 'max:255'],
            'company.institutional_description' => ['nullable', 'string'],
            'company.mission' => ['nullable', 'string'],
            'company.vision' => ['nullable', 'string'],
        ];
    }
}
