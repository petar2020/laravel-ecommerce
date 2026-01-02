<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $max = $product?->stock_quantity ?? 0;

        return [
            'quantity' => ['required', 'integer', 'min:0', 'max:'.$max],
        ];
    }

    public function messages(): array
    {
        $max = $this->route('product')?->stock_quantity ?? 0;

        return [
            'quantity.max' => "Only {$max} in stock for this product.",
        ];
    }
}
