@extends('user.layout')

@section('title', 'Cart')

@push('styles')
<style>
   .cart-table img { width: 80px; height: 80px; object-fit: contain; background: #f7f8f9; }
   .cart-table th { border-top: 0; color: #002c3e; }
   .cart-summary { background: #f7f8f9; padding: 30px; }
   .cart-summary .total-line { border-top: 1px solid #ddd; padding-top: 20px; margin-top: 20px; }
   .famms-action { background: #f7444e; border: 1px solid #f7444e; color: #fff; padding: 10px 30px; display: inline-block; }
   .famms-action:hover { background: transparent; color: #f7444e; text-decoration: none; }
</style>
@endpush

@section('content')
<section class="inner-page-section">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Shopping <span>Cart</span></h2>
      </div>
      <div class="row">
         <div class="col-lg-8">
            <div class="table-responsive">
               <table class="table cart-table">
                  <thead>
                     <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th></th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse($cart as $id => $item)
                        @php
                           $image = !empty($item['image']) && file_exists(public_path('products/' . $item['image'])) ? asset('products/' . $item['image']) : asset('famms/images/p1.png');
                        @endphp
                        <tr>
                           <td>
                              <div class="d-flex align-items-center">
                                 <img src="{{ $image }}" alt="{{ $item['title'] }}" class="mr-3">
                                 <strong>{{ $item['title'] }}</strong>
                              </div>
                           </td>
                           <td>${{ number_format($item['price'], 2) }}</td>
                           <td>{{ $item['quantity'] }}</td>
                           <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                           <td>
                              <form action="{{ route('cart.remove', $id) }}" method="POST">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                              </form>
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="5" class="text-center py-5">
                              <h5>Your cart is empty</h5>
                              <p>Add products before checking out.</p>
                              <a href="{{ route('products.index') }}" class="famms-action">Browse Products</a>
                           </td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
         <div class="col-lg-4">
            <div class="cart-summary">
               <h4>Order Summary</h4>
               <div class="d-flex justify-content-between mt-4">
                  <span>Items</span>
                  <strong>{{ array_sum(array_column($cart, 'quantity')) }}</strong>
               </div>
               <div class="d-flex justify-content-between total-line">
                  <span>Total</span>
                  <strong>${{ number_format($totalPrice, 2) }}</strong>
               </div>
               @if(!empty($cart))
                  <a href="{{ route('checkout.show') }}" class="famms-action mt-4">Checkout</a>
               @endif
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
