@extends('user.layout')

@section('title', 'Checkout')

@push('styles')
<style>
   .checkout-box { background: #f7f8f9; padding: 35px; }
   .checkout-box .form-control { border-radius: 0; min-height: 48px; }
   .checkout-box textarea.form-control { min-height: 120px; }
   .order-review { background: #002c3e; color: #fff; padding: 35px; }
   .order-review h4, .order-review strong { color: #fff; }
   .order-review .line { border-top: 1px solid rgba(255,255,255,.2); padding-top: 18px; margin-top: 18px; }
   .famms-action { background: #f7444e; border: 1px solid #f7444e; color: #fff; padding: 12px 35px; display: inline-block; }
   .famms-action:hover { background: transparent; color: #f7444e; text-decoration: none; }
</style>
@endpush

@section('content')
<section class="inner-page-section">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Check<span>out</span></h2>
      </div>
      <div class="row">
         <div class="col-lg-7">
            <div class="checkout-box">
               @if($errors->any())
                  <div class="alert alert-danger">
                     @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                     @endforeach
                  </div>
               @endif
               <form action="{{ route('checkout.store') }}" method="POST">
                  @csrf
                  <div class="form-group">
                     <label>Full Name</label>
                     <input type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                     <label>Email</label>
                     <input type="email" name="email" value="{{ old('email', Auth::user()->email ?? '') }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                     <label>Phone</label>
                     <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                     <label>Shipping Address</label>
                     <textarea name="address" rows="4" class="form-control" required>{{ old('address') }}</textarea>
                  </div>
                  <button type="submit" class="famms-action">Place Order</button>
               </form>
            </div>
         </div>
         <div class="col-lg-5">
            <div class="order-review">
               <h4>Review Items</h4>
               @foreach($cart as $item)
                  <div class="d-flex justify-content-between mt-3">
                     <span>{{ $item['title'] }} x {{ $item['quantity'] }}</span>
                     <strong>${{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
                  </div>
               @endforeach
               <div class="d-flex justify-content-between line">
                  <span>Total</span>
                  <strong>${{ number_format($totalPrice, 2) }}</strong>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
