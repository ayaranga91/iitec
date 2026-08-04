<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MasterProductImportApplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string', 'max:120'],
        ];
    }
}
