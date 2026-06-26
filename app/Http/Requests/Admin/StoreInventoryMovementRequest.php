<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreInventoryMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('gestionar inventario');
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', 'in:entry,exit,adjustment'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'adjustment_stock' => ['nullable', 'integer', 'min:0'],
            'reason' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $product = Product::query()->find($this->integer('product_id'));

            if (! $product) {
                return;
            }

            if ($this->input('type') === 'exit' && $this->integer('quantity') > $product->stock) {
                $validator->errors()->add('quantity', 'La salida no puede ser mayor al stock actual.');
            }

            if ($this->input('type') !== 'adjustment' && ! $this->filled('quantity')) {
                $validator->errors()->add('quantity', 'Indica la cantidad del movimiento.');
            }

            if ($this->input('type') === 'adjustment' && ! $this->filled('adjustment_stock')) {
                $validator->errors()->add('adjustment_stock', 'Indica el stock final para el ajuste.');
            }
        });
    }
}
