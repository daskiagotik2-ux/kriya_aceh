<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class RejectPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');

        return $order instanceof Order && Gate::allows('rejectPayment', $order);
    }

    public function rules(): array
    {
        return [
            'payment_rejection_reason' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'payment_rejection_reason.max' => 'Alasan penolakan maksimal 1.000 karakter.',
        ];
    }
}
