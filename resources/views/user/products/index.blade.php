@extends('user.layout')

@section('title', 'Home')

@section('hero')
<section class="slider_section">
   <div class="slider_bg_box">
      <img src="{{ asset('famms/images/slider-bg.jpg') }}" alt="">
   </div>
   <div id="customCarousel1" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
         @for($i = 0; $i < 3; $i++)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
               <div class="container">
                  <div class="row">
                     <div class="col-md-7 col-lg-6">
                        <div class="detail-box">
                           <h1><span>Sale 20% Off</span><br>On Everything</h1>
                           <p>Explicabo esse amet tempora quibusdam laudantium, laborum eaque magnam fugiat hic? Esse dicta aliquid error repudiandae earum suscipit fugiat molestias, veniam, vel architecto veritatis delectus repellat modi impedit sequi.</p>
                           <div class="btn-box">
                              <a href="#products" class="btn1">Shop Now</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         @endfor
      </div>
      <div class="container">
         <ol class="carousel-indicators">
            <li data-target="#customCarousel1" data-slide-to="0" class="active"></li>
            <li data-target="#customCarousel1" data-slide-to="1"></li>
            <li data-target="#customCarousel1" data-slide-to="2"></li>
         </ol>
      </div>
   </div>
</section>
@endsection

@section('content')
<section class="why_section layout_padding" id="why">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Why Shop With Us</h2>
      </div>
      <div class="row">
         <div class="col-md-4">
            <div class="box">
               <div class="img-box"><i class="fa fa-truck fa-3x" aria-hidden="true"></i></div>
               <div class="detail-box"><h5>Fast Delivery</h5><p>variations of passages of Lorem Ipsum available</p></div>
            </div>
         </div>
         <div class="col-md-4">
            <div class="box">
               <div class="img-box"><i class="fa fa-free-code-camp fa-3x" aria-hidden="true"></i></div>
               <div class="detail-box"><h5>Free Shiping</h5><p>variations of passages of Lorem Ipsum available</p></div>
            </div>
         </div>
         <div class="col-md-4">
            <div class="box">
               <div class="img-box"><i class="fa fa-star fa-3x" aria-hidden="true"></i></div>
               <div class="detail-box"><h5>Best Quality</h5><p>variations of passages of Lorem Ipsum available</p></div>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="arrival_section">
   <div class="container">
      <div class="box">
         <div class="arrival_bg_box">
            <img src="{{ asset('famms/images/arrival-bg.png') }}" alt="">
         </div>
         <div class="row">
            <div class="col-md-6 ml-auto">
               <div class="heading_container remove_line_bt">
                  <h2>#NewArrivals</h2>
               </div>
               <p style="margin-top: 20px;margin-bottom: 30px;">Vitae fugiat laboriosam officia perferendis provident aliquid voluptatibus dolorem, fugit ullam sit earum id eaque nisi hic? Tenetur commodi, nisi rem vel, ea eaque ab ipsa, autem similique ex unde!</p>
               <a href="#products">Shop Now</a>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="product_section layout_padding" id="products">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Our <span>products</span></h2>
      </div>
      <div class="mb-4 text-center">
         <a href="{{ route('products.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-danger' : 'btn-outline-danger' }}">All Products</a>
         @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->category_name]) }}" class="btn btn-sm {{ request('category') === $cat->category_name ? 'btn-danger' : 'btn-outline-danger' }}">{{ $cat->category_name }}</a>
         @endforeach
      </div>
      <div class="row">
         @forelse($products as $product)
            @php
               $fallback = 'famms/images/p' . (($loop->iteration - 1) % 12 + 1) . '.png';
               $image = $product->image && file_exists(public_path('products/' . $product->image)) ? asset('products/' . $product->image) : asset($fallback);
               $price = $product->discount_price ?: $product->price;
            @endphp
            <div class="col-sm-6 col-md-4 col-lg-4">
               <div class="box">
                  <div class="option_container">
                     <div class="options">
                        @if($product->quantity > 0)
                           <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline-cart-form">
                              @csrf
                              <input type="hidden" name="quantity" value="1">
                              <button type="submit" class="option1">Add To Cart</button>
                           </form>
                           <form action="{{ route('cart.add', $product->id) }}" method="POST" class="inline-cart-form">
                              @csrf
                              <input type="hidden" name="quantity" value="1">
                              <button type="submit" class="option2">Buy Now</button>
                           </form>
                        @else
                           <a href="#" class="option1">Out of Stock</a>
                        @endif
                     </div>
                  </div>
                  <div class="img-box">
                     <img src="{{ $image }}" alt="{{ $product->title }}">
                  </div>
                  <div class="detail-box">
                     <h5>{{ \Illuminate\Support\Str::limit($product->title, 28) }}</h5>
                     <h6>${{ number_format($price, 2) }}</h6>
                  </div>
               </div>
            </div>
         @empty
            <div class="col-12 text-center">
               <h5>No products found</h5>
               <p>Check back later for new arrivals.</p>
            </div>
         @endforelse
      </div>
      <div class="btn-box">
         <a href="{{ route('products.index') }}">View All products</a>
      </div>
   </div>
</section>

<section class="subscribe_section">
   <div class="container-fuild">
      <div class="box">
         <div class="row">
            <div class="col-md-6 offset-md-3">
               <div class="subscribe_form">
                  <div class="heading_container heading_center">
                     <h3>Subscribe To Get Discount Offers</h3>
                  </div>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor</p>
                  <form>
                     <input type="email" placeholder="Enter your email">
                     <button>subscribe</button>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<section class="client_section layout_padding" id="testimonial">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Customer's Testimonial</h2>
      </div>
      <div id="carouselExample3Controls" class="carousel slide" data-ride="carousel">
         <div class="carousel-inner">
            @for($i = 0; $i < 3; $i++)
               <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                  <div class="box col-lg-10 mx-auto">
                     <div class="img_container">
                        <div class="img-box">
                           <div class="img_box-inner">
                              <img src="{{ asset('famms/images/client.jpg') }}" alt="">
                           </div>
                        </div>
                     </div>
                     <div class="detail-box">
                        <h5>Anna Trevor</h5>
                        <h6>Customer</h6>
                        <p>Dignissimos reprehenderit repellendus nobis error quibusdam? Atque animi sint unde quis reprehenderit, et, perspiciatis, debitis totam est deserunt eius officiis ipsum ducimus ad labore modi voluptatibus accusantium sapiente nam! Quaerat.</p>
                     </div>
                  </div>
               </div>
            @endfor
         </div>
         <div class="carousel_btn_box">
            <a class="carousel-control-prev" href="#carouselExample3Controls" role="button" data-slide="prev">
            <i class="fa fa-long-arrow-left" aria-hidden="true"></i>
            <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExample3Controls" role="button" data-slide="next">
            <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
            <span class="sr-only">Next</span>
            </a>
         </div>
      </div>
   </div>
</section>
@endsection
