<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty. Add products before checking out.');
        }

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        return view('user.checkout.index', compact('cart', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        foreach ($cart as $id => $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($item['quantity'] > $product->quantity) {
                return back()->with('error', 'Product ' . $product->title . ' is out of stock or does not have enough quantity.');
            }

            // Create Order record
            Order::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'user_id' => Auth::id(),
                'product_title' => $item['title'],
                'quantity' => $item['quantity'],
                'price' => $item['price'] * $item['quantity'], // Total price for this item
                'image' => $item['image'],
                'product_id' => $item['product_id'],
                'payment_status' => 'cash on delivery',
                'delivery_status' => 'pending',
            ]);

            // Reduce product stock quantity
            $product->quantity -= $item['quantity'];
            $product->save();
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('checkout.success')->with('success_order', 'Your order has been placed successfully!');
    }

    public function success()
    {
        if (!session()->has('success_order')) {
            return redirect()->route('products.index');
        }
        return view('user.checkout.success');
    }
}
