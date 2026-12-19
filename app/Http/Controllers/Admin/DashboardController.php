<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'sellerCount' => SellerProfile::count(),
            'pendingSellers' => SellerProfile::where('status', 'pending')->count(),
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'salesTotal' => Order::whereIn('status', ['paid', 'processed', 'shipped', 'completed'])->sum('total'),
        ]);
    }
}
