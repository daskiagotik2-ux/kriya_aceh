<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function show(Request $request, Order $order): View
    {
        Gate::authorize('view', [$order, $request]);
        $order->loadMissing(['seller', 'buyer', 'items']);

        return view('orders.invoice', compact('order'));
    }

    public function download(Request $request, Order $order): Response
    {
        Gate::authorize('view', [$order, $request]);
        $order->loadMissing(['seller', 'buyer', 'items']);

        return Pdf::loadView('orders.invoice', compact('order'))
            ->setPaper('a4')
            ->download('invoice-'.$order->order_code.'.pdf');
    }
}
