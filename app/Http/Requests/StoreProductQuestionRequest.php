<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiresGuestIdentity = ! $this->user();

        return [
            'customer_name' => [$requiresGuestIdentity ? 'required' : 'nullable', 'string', 'max:255'],
            'customer_email' => [$requiresGuestIdentity ? 'required' : 'nullable', 'email', 'max:255'],
            'question' => ['required', 'string', 'max:2000'],
        ];
    }
}
