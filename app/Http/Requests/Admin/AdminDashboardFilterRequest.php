<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AdminDashboardFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canAccessAdminPanel();
    }

    public function rules(): array
    {
        return [
            'preset' => ['nullable', 'in:today,last_7_days,this_month,previous_month,custom'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('preset') === 'custom') {
                if (! $this->filled('date_from') || ! $this->filled('date_to')) {
                    $validator->errors()->add('date_from', 'Debes indicar un rango personalizado completo.');
                }

                if ($this->filled('date_from') && $this->filled('date_to') && $this->date('date_from')?->gt($this->date('date_to'))) {
                    $validator->errors()->add('date_to', 'La fecha final debe ser mayor o igual a la fecha inicial.');
                }
            }
        });
    }
}
