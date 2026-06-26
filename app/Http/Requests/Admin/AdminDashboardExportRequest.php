<?php

namespace App\Http\Requests\Admin;

class AdminDashboardExportRequest extends AdminDashboardFilterRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'format' => $this->segment(4),
        ]);
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'format' => ['required', 'in:csv,pdf'],
        ]);
    }
}
