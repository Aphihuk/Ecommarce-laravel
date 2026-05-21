<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $products_count = Product::count();
        $categories_count = Category::count();
        $orders_count = Order::count();
        $users_count = User::where('role', 'user')->count();

        // Calculate total sales
        $total_sales = Order::sum('price');

        // Recent orders
        $recent_orders = Order::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'products_count',
            'categories_count',
            'orders_count',
            'users_count',
            'total_sales',
            'recent_orders'
        ));
    }
}
