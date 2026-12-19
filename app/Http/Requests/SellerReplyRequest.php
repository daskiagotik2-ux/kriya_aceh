<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;

class SellerReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $review = $this->route('review');

        return $review instanceof Review && $this->user()?->can('reply', $review);
    }

    public function rules(): array
    {
        return ['seller_reply' => ['required', 'string', 'max:2000']];
    }
}
