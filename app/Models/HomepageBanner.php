<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Model;

class HomepageBanner extends Model
{
    use AuditsAdminChanges;

    protected $fillable = [
        'title', 'subtitle', 'image_path', 'button_text', 'button_url', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
