<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $latestOrders = Order::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalUsers' => User::count(),
            'totalOrders' => Order::count(),
            'totalRevenue' => Order::sum('total'),
            'latestOrders' => $latestOrders,
        ]);
    }
}
