<?php

namespace App\Http\Requests;

use App\Models\PromoCampaign;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePromoCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        $promotion = $this->route('promotion');

        return $promotion instanceof PromoCampaign
            ? $this->user()?->can('update', $promotion) ?? false
            : $this->user()?->can('create', PromoCampaign::class) ?? false;
    }

    public function rules(): array
    {
        $promotion = $this->route('promotion');

        return [
            'key' => [
                'required', 'string', 'alpha_dash', 'max:64',
                Rule::unique('promo_campaigns', 'key')->ignore($promotion),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:150'],
            'category_slugs' => ['required', 'array', 'min:1', 'max:20'],
            'category_slugs.*' => ['required', 'string', 'distinct', 'exists:categories,slug'],
            'badge' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'limit_label' => ['required', 'string', 'max:160'],
            'type' => ['required', Rule::in(['percent', 'fixed', 'limited', 'free_shipping'])],
            'value' => ['nullable', 'integer', 'min:0'],
            'quota_mode' => ['required', Rule::in(['units', 'buyers', 'none'])],
            'quota_total' => ['nullable', 'integer', 'min:1', 'max:10000000'],
            'minimum_quantity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'ends_at' => ['nullable', 'date'],
            'image' => ['nullable', 'string', 'max:500'],
            'theme' => ['required', Rule::in(['dark', 'cream'])],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $type = $this->input('type');
            $value = $this->input('value');
            $quotaMode = $this->input('quota_mode');

            if ($type === 'percent' && (! is_numeric($value) || (int) $value < 1 || (int) $value > 90)) {
                $validator->errors()->add('value', 'Diskon persentase harus antara 1 dan 90.');
            }

            if ($type === 'fixed' && (! is_numeric($value) || (int) $value < 1)) {
                $validator->errors()->add('value', 'Harga promo tetap harus lebih besar dari nol.');
            }

            if (in_array($quotaMode, ['units', 'buyers'], true) && ! $this->filled('quota_total')) {
                $validator->errors()->add('quota_total', 'Kuota wajib diisi untuk mode unit atau pembeli.');
            }

            if ($type === 'free_shipping' && $quotaMode !== 'buyers') {
                $validator->errors()->add('quota_mode', 'Promo gratis ongkir harus memakai kuota pembeli.');
            }

            if ($type !== 'free_shipping' && $quotaMode === 'buyers') {
                $validator->errors()->add('quota_mode', 'Mode kuota pembeli hanya didukung oleh promo gratis ongkir.');
            }
        });
    }
}
