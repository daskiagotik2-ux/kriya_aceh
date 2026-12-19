<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'locale' => ['required', 'in:id,en'],
            'display_currency' => ['required', 'in:IDR,USD'],
            'return_to' => ['required', 'string', 'max:2048'],
        ];
    }
}
