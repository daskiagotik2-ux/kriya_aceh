<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:120'],
            'seller' => ['nullable', 'string', 'max:120'],
            'min_price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:1000000000', 'gte:min_price'],
            'material' => ['nullable', 'string', 'max:100'],
            'min_rating' => ['nullable', 'numeric', 'between:1,5'],
            'max_rating' => ['nullable', 'numeric', 'between:1,5', 'gte:min_rating'],
            'city' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,rating_desc'],
        ];
    }
}
