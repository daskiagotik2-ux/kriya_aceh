<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'contact_email', 'contact_whatsapp', 'contact_address',
        'bank_name', 'bank_account_name', 'bank_account_number', 'qris_image_url',
        'hero_video_path', 'background_music_path',
    ];
}
