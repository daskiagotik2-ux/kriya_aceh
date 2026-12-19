<?php

namespace App\Services;

use App\Models\SiteSetting;

class SiteSettingsService
{
    private ?SiteSetting $settings = null;

    public function current(): SiteSetting
    {
        return $this->settings ??= SiteSetting::query()->findOrFail(1);
    }

    public function forget(): void
    {
        $this->settings = null;
    }

    public function contactEmail(): ?string
    {
        return $this->value('contact_email', 'mail.contact_address');
    }

    public function whatsappNumber(): ?string
    {
        return $this->value('contact_whatsapp', 'kriya.whatsapp_admin');
    }

    public function contactAddress(): ?string
    {
        return $this->value('contact_address');
    }

    public function heroVideoUrl(): ?string
    {
        $path = $this->value('hero_video_path');

        return $path ? asset($path) : null;
    }

    public function backgroundMusicUrl(): ?string
    {
        return $this->backgroundMusicPath() ? route('media.background-music') : null;
    }

    public function backgroundMusicPath(): ?string
    {
        return $this->value('background_music_path');
    }

    public function paymentInstructions(): array
    {
        return [
            ...config('payments'),
            'bank' => [
                'name' => $this->value('bank_name', 'payments.bank.name'),
                'account_name' => $this->value('bank_account_name', 'payments.bank.account_name'),
                'account_number' => $this->value('bank_account_number', 'payments.bank.account_number'),
            ],
            'qris_image_url' => $this->value('qris_image_url', 'payments.qris_image_url'),
        ];
    }

    private function value(string $attribute, ?string $configKey = null): ?string
    {
        $value = $this->current()->getAttribute($attribute);

        if ($value !== null) {
            return $value === '' ? null : $value;
        }

        $fallback = $configKey ? config($configKey) : null;

        return is_string($fallback) && $fallback !== '' ? $fallback : null;
    }
}
