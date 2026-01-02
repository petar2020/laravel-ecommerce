<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $max = $product?->stock_quantity ?? 1;

        return [
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:'.$max],
        ];
    }

    public function messages(): array
    {
        $max = $this->route('product')?->stock_quantity ?? 0;

        return [
            'quantity.max' => "Only {$max} in stock for this product.",
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'quantity' => $this->input('quantity', 1),
        ]);
    }
}
