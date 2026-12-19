<?php

namespace App\Http\Requests;

use App\Models\HomepageBanner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreHomepageBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $banner = $this->route('banner');

        return $banner instanceof HomepageBanner
            ? $this->user()?->can('update', $banner) ?? false
            : $this->user()?->can('create', HomepageBanner::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['required', 'string', 'max:1000'],
            'image' => [$this->isMethod('POST') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'button_text' => ['required', 'string', 'max:80'],
            'button_url' => ['required', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! is_string($value)) {
                    $fail('Tautan banner tidak valid.');

                    return;
                }
                $relative = Str::startsWith($value, '/') && ! Str::startsWith($value, '//');
                $external = filter_var($value, FILTER_VALIDATE_URL)
                    && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);

                if (! $relative && ! $external) {
                    $fail('Tautan harus berupa URL HTTP/HTTPS atau jalur internal yang diawali satu garis miring.');
                }
            }],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
