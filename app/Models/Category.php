<?php

namespace App\Models;

use App\Models\Concerns\AuditsAdminChanges;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use AuditsAdminChanges;
    use HasFactory;

    protected $fillable = ['name', 'slug', 'icon', 'name_translations'];

    protected function casts(): array
    {
        return ['name_translations' => 'array'];
    }

    public function getNameAttribute(?string $value): string
    {
        $translations = $this->name_translations ?? [];
        $locale = app()->getLocale();

        return $translations[$locale] ?? $translations['id'] ?? $value ?? '';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
