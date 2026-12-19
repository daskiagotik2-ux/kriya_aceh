<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() === null || in_array($this->user()->role, ['buyer', 'seller'], true);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.($product instanceof Product ? $product->stock : 0)],
            'intent' => ['nullable', Rule::in(['cart', 'checkout'])],
            'product_variant_id' => [
                'nullable',
                'integer',
                Rule::exists('product_variants', 'id')->where('product_id', $product instanceof Product ? $product->id : 0),
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $product = $this->route('product');
            if ($product instanceof Product
                && $product->variants()->exists()
                && ! $this->filled('product_variant_id')) {
                $validator->errors()->add('product_variant_id', 'Pilih ukuran atau warna produk.');
            }
        });
    }
}
