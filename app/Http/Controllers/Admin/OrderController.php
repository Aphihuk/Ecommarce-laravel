<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function markAsDelivered(Order $order)
    {
        $order->update([
            'delivery_status' => 'delivered',
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated to delivered.');
    }
}
