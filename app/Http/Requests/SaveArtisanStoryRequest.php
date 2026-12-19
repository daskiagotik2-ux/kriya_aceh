<?php

namespace App\Http\Requests;

use App\Models\ArtisanStory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveArtisanStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $story = $this->route('story');

        return $story instanceof ArtisanStory
            ? $this->user()?->can('update', $story) ?? false
            : $this->user()?->can('create', ArtisanStory::class) ?? false;
    }

    public function rules(): array
    {
        $story = $this->route('story');

        return [
            'seller_profile_id' => [
                'nullable',
                Rule::exists('seller_profiles', 'id')->where('status', 'approved'),
            ],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:180', Rule::unique('artisan_stories', 'slug')->ignore($story)],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
