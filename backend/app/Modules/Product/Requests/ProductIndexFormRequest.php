<?php

namespace App\Modules\Product\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ProductIndexFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['filled', 'string', 'min:1', 'max:255'],
            'price_from' => ['filled', 'numeric', 'min:0'],
            'price_to' => ['filled', 'numeric', 'min:0', 'gte:price_from'],
            'category_id' => ['filled', 'integer', 'exists:categories,id'],
            'category_ids' => ['filled', 'array'],
            'category_ids.*' => ['required', 'integer', 'exists:categories,id'],
            'in_stock' => ['filled', 'boolean'],
        ];
    }
}
