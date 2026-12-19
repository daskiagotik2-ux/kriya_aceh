<?php

namespace App\Http\Requests;

use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateSiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $settings = SiteSetting::query()->find(1);

        return $settings !== null && ($this->user()?->can('update', $settings) ?? false);
    }

    public function rules(): array
    {
        return [
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^(?:\+?62|0|8)[\d\s\-()]{8,16}$/'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_name' => ['nullable', 'string', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'qris_image_url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! filled($value)) {
                    return;
                }
                if (! is_string($value)) {
                    $fail('Masukkan URL HTTPS atau path gambar yang valid.');

                    return;
                }
                $relative = Str::startsWith($value, '/') && ! Str::startsWith($value, '//');
                $external = filter_var($value, FILTER_VALIDATE_URL)
                    && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);
                $assetPath = ! Str::contains($value, ['..', '\\', '<', '>']) && ! Str::contains($value, ':');

                if (! $relative && ! $external && ! $assetPath) {
                    $fail('Masukkan URL HTTPS atau path gambar yang valid.');
                }
            }],
        ];
    }
}
