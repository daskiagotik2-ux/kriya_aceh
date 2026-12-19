<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreWishlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product instanceof Product && Gate::allows('create', [Wishlist::class, $product]);
    }

    public function rules(): array
    {
        return [];
    }
}
