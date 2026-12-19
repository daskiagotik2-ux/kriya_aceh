<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $price = $this->input('price');

        if (! is_string($price)) {
            return;
        }

        $price = trim($price);

        if (preg_match('/^\d{1,3}([.,])\d{3}(?:\1\d{3})*$/', $price, $matches) === 1) {
            $price = str_replace($matches[1], '', $price);
        }

        $this->merge(['price' => $price]);
    }

    public function authorize(): bool
    {
        return $this->user()?->role === 'seller'
            && $this->user()->sellerProfile?->status === 'approved';
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'name_en' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'description_en' => ['nullable', 'string', 'max:10000'],
            'material' => ['nullable', 'string', 'max:150'],
            'dimension' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'weight' => ['required', 'integer', 'min:1'],
            'discount_percent' => ['nullable', 'integer', 'between:1,90'],
            'discount_starts_at' => ['nullable', 'date'],
            'discount_ends_at' => ['nullable', 'date', 'after_or_equal:discount_starts_at'],
            'images' => ['required_without:existing_images', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'existing_images' => ['nullable', 'array', 'max:6'],
            'variants' => ['nullable', 'array', 'max:20'],
            'variants.*.id' => ['nullable', 'integer', 'distinct', 'exists:product_variants,id'],
            'variants.*.size' => ['nullable', 'string', 'max:50'],
            'variants.*.color' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.integer' => __('validation.price_integer'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $combinations = [];
            $variants = $this->input('variants', []);
            if (! is_array($variants)) {
                return;
            }

            foreach ($variants as $index => $variant) {
                if (! is_array($variant)) {
                    $validator->errors()->add("variants.{$index}", 'Format variasi tidak valid.');

                    continue;
                }

                $size = trim((string) ($variant['size'] ?? ''));
                $color = trim((string) ($variant['color'] ?? ''));
                if ($size === '' && $color === '') {
                    continue;
                }

                $combination = mb_strtolower($size.'|'.$color);
                if (isset($combinations[$combination])) {
                    $validator->errors()->add("variants.{$index}.size", 'Kombinasi ukuran dan warna tidak boleh duplikat.');
                }
                $combinations[$combination] = true;
            }
        });
    }
}
