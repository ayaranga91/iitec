<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MasterProductImportUploadRequest extends FormRequest
{
    private const OFFICIAL_COLUMN_COUNT = 73;

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar productos');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'create_missing_categories' => $this->boolean('create_missing_categories'),
            'create_missing_brands' => $this->boolean('create_missing_brands'),
            'create_missing_tags' => $this->boolean('create_missing_tags'),
        ]);
    }

    public function rules(): array
    {
        return [
            'file' => ['nullable', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
            'pasted_text' => ['nullable', 'string'],
            'create_missing_categories' => ['required', 'boolean'],
            'create_missing_brands' => ['required', 'boolean'],
            'create_missing_tags' => ['required', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $hasFile = $this->hasFile('file');
            $hasPastedText = filled($this->input('pasted_text'));

            if (! $hasFile && ! $hasPastedText) {
                $validator->errors()->add('file', 'Debes subir un archivo o pegar lineas desde ChatGPT.');

                return;
            }

            if ($hasFile && $hasPastedText) {
                $validator->errors()->add('pasted_text', 'Usa solo un metodo a la vez: archivo o pegar desde ChatGPT.');
            }
        });
    }

    public function officialColumnCount(): int
    {
        return self::OFFICIAL_COLUMN_COUNT;
    }
}
