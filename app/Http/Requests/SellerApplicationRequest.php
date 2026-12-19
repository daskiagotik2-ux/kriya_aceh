<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SellerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array($this->user()->role, ['buyer', 'seller'], true);
    }

    public function rules(): array
    {
        return [
            'shop_name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'regex:/^[0-9+() .-]+$/', 'min:8', 'max:30'],
            'description' => ['required', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $digits = preg_replace('/\D/', '', (string) $this->input('whatsapp'));

            if (! preg_match('/^(?:62|0)8\d{8,12}$/', $digits)) {
                $validator->errors()->add('whatsapp', 'Nomor WhatsApp tidak valid.');
            }
        });
    }
}
