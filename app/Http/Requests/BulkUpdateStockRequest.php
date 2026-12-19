<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class BulkUpdateStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('bulkUpdateStocks', Product::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'stocks' => ['required', 'array', 'min:1', 'max:500'],
            'stocks.*' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }
}
