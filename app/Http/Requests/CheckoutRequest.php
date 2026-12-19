<?php

namespace App\Http\Requests;

use App\Models\Cart;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() === null || in_array($this->user()->role, ['buyer', 'seller'], true);
    }

    public function rules(): array
    {
        return [
            'buyer_name' => ['required', 'string', 'max:255'],
            'buyer_email' => ['nullable', 'email', 'max:255'],
            'buyer_whatsapp' => ['required', 'string', 'max:30', 'regex:/^(?:\+?62|0|8)[\d\s\-()]{8,16}$/'],
            'saved_address_id' => [
                'nullable',
                'integer',
                Rule::exists('addresses', 'id')->where('user_id', $this->user()?->id ?? 0),
            ],
            'shipping_address' => ['required', 'string', 'max:500'],
            'shipping_province' => ['required', 'string', 'max:100'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_district' => ['required', 'string', 'max:100'],
            'shipping_village' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'digits:5'],
            'seller_note' => ['nullable', 'string', 'max:500'],
            'shipping_method' => ['required', 'array', 'min:1'],
            'shipping_method.*' => ['required', Rule::in(array_keys(config('kriya.shipping_methods', [])))],
            'courier' => ['nullable', 'array'],
            'courier.*' => ['nullable', Rule::in(['JNE', 'J&T', 'SiCepat', 'Pos Indonesia'])],
            'payment_method' => ['required', Rule::in(['cod', 'transfer_bank', 'qris'])],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $cart = $this->user()
                ? Cart::with('items.product')->where('user_id', $this->user()->id)->first()
                : Cart::with('items.product')->where('session_id', $this->session()->getId())->first();
            $sellerIds = $cart?->items
                ->map(fn ($item) => (string) $item->product->seller_profile_id)
                ->unique()
                ->values() ?? collect();
            $methods = $this->input('shipping_method', []);
            $couriers = $this->input('courier', []);
            $methods = is_array($methods) ? $methods : [];
            $couriers = is_array($couriers) ? $couriers : [];

            if ($sellerIds->isNotEmpty() && $sellerIds->map('strval')->sort()->values()->all() !== collect(array_keys($methods))->map('strval')->sort()->values()->all()) {
                $validator->errors()->add('shipping_method', 'Pilih metode pengiriman untuk setiap toko.');
            }

            foreach ($sellerIds as $sellerId) {
                $method = $methods[$sellerId] ?? null;
                if (! is_string($method) || ! isset(config('kriya.shipping_methods')[$method])) {
                    continue;
                }

                if (config("kriya.shipping_methods.{$method}.requires_courier") && blank($couriers[$sellerId] ?? null)) {
                    $validator->errors()->add("courier.{$sellerId}", 'Pilih kurir untuk metode pengiriman ini.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'buyer_name.required' => 'Nama penerima wajib diisi.',
            'buyer_name.max' => 'Nama penerima tidak boleh lebih dari 255 karakter.',
            'buyer_email.email' => 'Format email tidak valid.',
            'buyer_email.max' => 'Email tidak boleh lebih dari 255 karakter.',
            'buyer_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'buyer_whatsapp.regex' => 'Masukkan nomor WhatsApp yang valid, misalnya 08xx atau +62.',
            'shipping_address.required' => 'Alamat lengkap wajib diisi.',
            'shipping_address.max' => 'Alamat lengkap tidak boleh lebih dari 500 karakter.',
            'shipping_province.required' => 'Provinsi wajib diisi.',
            'shipping_province.max' => 'Provinsi tidak boleh lebih dari 100 karakter.',
            'shipping_city.required' => 'Kota atau kabupaten wajib diisi.',
            'shipping_city.max' => 'Kota atau kabupaten tidak boleh lebih dari 100 karakter.',
            'shipping_district.required' => 'Kecamatan wajib diisi.',
            'shipping_district.max' => 'Kecamatan tidak boleh lebih dari 100 karakter.',
            'shipping_village.required' => 'Desa atau gampong wajib diisi.',
            'shipping_village.max' => 'Desa atau gampong tidak boleh lebih dari 100 karakter.',
            'shipping_postal_code.required' => 'Kode pos wajib diisi.',
            'shipping_postal_code.digits' => 'Kode pos harus terdiri dari 5 angka.',
            'seller_note.max' => 'Catatan untuk penjual tidak boleh lebih dari 500 karakter.',
            'shipping_method.required' => 'Pilih metode pengiriman untuk setiap toko.',
            'shipping_method.array' => 'Pilihan metode pengiriman tidak valid.',
            'shipping_method.*.required' => 'Pilih metode pengiriman untuk toko ini.',
            'shipping_method.*.in' => 'Metode pengiriman yang dipilih tidak tersedia.',
            'courier.*.in' => 'Kurir yang dipilih tidak tersedia.',
            'payment_method.required' => 'Pilih metode pembayaran.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
            'saved_address_id.exists' => 'Alamat tersimpan tidak ditemukan pada akun Anda.',
        ];
    }
}
