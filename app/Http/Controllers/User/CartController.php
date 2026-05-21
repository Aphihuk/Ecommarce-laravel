<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }
        
        return view('user.cart.index', compact('cart', 'totalPrice'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $qty = $request->input('quantity', 1);

        if ($qty > $product->quantity) {
            return back()->with('error', 'Only ' . $product->quantity . ' items available in stock.');
        }

        $cart = session()->get('cart', []);
        
        // Active price is discount_price if available, otherwise original price
        $activePrice = $product->discount_price ? $product->discount_price : $product->price;

        if (isset($cart[$id])) {
            $newQty = $cart[$id]['quantity'] + $qty;
            if ($newQty > $product->quantity) {
                return back()->with('error', 'Cannot add more items. Stock limit exceeded.');
            }
            $cart[$id]['quantity'] = $newQty;
        } else {
            $cart[$id] = [
                'product_id' => $product->id,
                'title' => $product->title,
                'price' => $activePrice,
                'quantity' => $qty,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart successfully!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.view')->with('success', 'Product removed from cart successfully.');
    }
}
