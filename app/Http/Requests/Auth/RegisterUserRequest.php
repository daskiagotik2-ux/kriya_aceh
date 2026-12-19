<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
            'captcha_answer' => ['required', 'integer'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $expected = (int) $this->session()->get('auth_captcha_answer');
            $actual = (int) $this->input('captcha_answer');

            if (! $expected || $actual !== $expected) {
                $validator->errors()->add('captcha_answer', 'Jawaban keamanan tidak sesuai.');
            }
        });
    }
}
