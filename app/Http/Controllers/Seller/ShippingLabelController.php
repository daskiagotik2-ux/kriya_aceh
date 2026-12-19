<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ShippingLabelController extends Controller
{
    public function download(Order $order): Response
    {
        Gate::authorize('printShippingLabel', $order);
        $order->loadMissing(['seller', 'buyer', 'items']);

        return Pdf::loadView('seller.orders.label', compact('order'))
            ->setPaper([0, 0, 283.46, 425.2])
            ->download('label-'.$order->order_code.'.pdf');
    }
}
