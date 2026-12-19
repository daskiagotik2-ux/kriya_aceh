<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreShippingRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'destination_city' => ['required', 'string', 'max:120', Rule::unique('shipping_rates')->where('courier', $this->input('courier'))],
            'courier' => ['required', Rule::in(['JNE', 'J&T', 'SiCepat', 'Pos Indonesia'])],
            'first_kg_fee' => ['required', 'integer', 'min:0', 'max:100000000'],
            'additional_kg_fee' => ['required', 'integer', 'min:0', 'max:100000000'],
            'provider_destination_id' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination_city.required' => 'Kota tujuan wajib diisi.',
            'destination_city.unique' => 'Tarif untuk kota dan kurir ini sudah tersedia.',
            'courier.required' => 'Pilih kurir pengiriman.',
            'courier.in' => 'Kurir yang dipilih tidak tersedia.',
            'first_kg_fee.required' => 'Tarif kilogram pertama wajib diisi.',
            'first_kg_fee.integer' => 'Tarif harus berupa angka rupiah bulat.',
            'additional_kg_fee.required' => 'Tarif tambahan per kilogram wajib diisi.',
            'additional_kg_fee.integer' => 'Tarif harus berupa angka rupiah bulat.',
        ];
    }
}
