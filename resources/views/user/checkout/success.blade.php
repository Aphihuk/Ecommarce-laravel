@extends('user.layout')

@section('title', 'Order Complete')

@section('content')
<section class="inner-page-section">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Order <span>Complete</span></h2>
      </div>
      <div class="text-center">
         <i class="fa fa-check-circle" aria-hidden="true" style="font-size: 72px; color: #f7444e; margin-bottom: 25px;"></i>
         <h4>Order placed successfully</h4>
         <p>Thank you for your purchase. Your order is pending delivery confirmation.</p>
         <a href="{{ route('products.index') }}" style="display: inline-block; padding: 12px 40px; background: #f7444e; color: #fff; border: 1px solid #f7444e;">Back to Shop</a>
      </div>
   </div>
</section>
@endsection
