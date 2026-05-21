<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="{{ asset('famms/images/favicon.png') }}" type="">
      <title>@yield('title', 'Famms') - Famms</title>
      <link rel="stylesheet" type="text/css" href="{{ asset('famms/css/bootstrap.css') }}" />
      <link href="{{ asset('famms/css/font-awesome.min.css') }}" rel="stylesheet" />
      <link href="{{ asset('famms/css/style.css') }}" rel="stylesheet" />
      <link href="{{ asset('famms/css/responsive.css') }}" rel="stylesheet" />
      <style>
         .alert-shop { margin: 20px auto 0; max-width: 1140px; border-radius: 0; }
         .nav-cart-link { position: relative; }
         .cart-count {
            position: absolute;
            top: 6px;
            right: -5px;
            background: #f7444e;
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
         }
         .inline-cart-form { margin: 0; }
         .inline-cart-form button {
            border: 0;
            cursor: pointer;
            display: inline-block;
            text-align: center;
         }
         .product_section .options button {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            width: 165px;
            text-align: center;
            transition: all .3s;
            margin: 5px 0;
            background: transparent;
         }
         .inner-page-section { padding: 70px 0; }
      </style>
      @stack('styles')
   </head>
   <body>
      <div class="hero_area">
         <header class="header_section">
            <div class="container">
               <nav class="navbar navbar-expand-lg custom_nav-container">
                  <a class="navbar-brand" href="{{ route('products.index') }}"><img width="250" src="{{ asset('famms/images/logo.png') }}" alt="Famms" /></a>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class=""> </span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav">
                        <li class="nav-item {{ request()->routeIs('products.index') ? 'active' : '' }}">
                           <a class="nav-link" href="{{ route('products.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                           <a class="nav-link" href="{{ route('products.index') }}#products">Products</a>
                        </li>
                        <li class="nav-item">
                           <a class="nav-link nav-cart-link" href="{{ route('cart.view') }}">
                              <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                              @php
                                 $cart = session()->get('cart', []);
                                 $cartCount = array_sum(array_column($cart, 'quantity'));
                              @endphp
                              @if($cartCount > 0)
                                 <span class="cart-count">{{ $cartCount }}</span>
                              @endif
                           </a>
                        </li>
                        @auth
                           @if(Auth::user()->role === 'admin')
                              <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                           @endif
                           <li class="nav-item">
                              <form action="{{ route('logout') }}" method="POST" class="form-inline">
                                 @csrf
                                 <button class="btn my-2 my-sm-0 nav_search-btn" type="submit">Logout</button>
                              </form>
                           </li>
                        @else
                           <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                           <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                        @endauth
                        <form class="form-inline" action="{{ route('products.index') }}" method="GET">
                           <button class="btn my-2 my-sm-0 nav_search-btn" type="submit">
                           <i class="fa fa-search" aria-hidden="true"></i>
                           </button>
                        </form>
                     </ul>
                  </div>
               </nav>
            </div>
         </header>
         @yield('hero')
      </div>

      @if(session('success'))
         <div class="alert alert-success alert-shop">{{ session('success') }}</div>
      @endif
      @if(session('error'))
         <div class="alert alert-danger alert-shop">{{ session('error') }}</div>
      @endif

      @yield('content')

      <footer>
         <div class="container">
            <div class="row">
               <div class="col-md-4">
                  <div class="full">
                     <div class="logo_footer">
                        <a href="{{ route('products.index') }}"><img width="210" src="{{ asset('famms/images/logo.png') }}" alt="Famms" /></a>
                     </div>
                     <div class="information_f">
                        <p><strong>ADDRESS:</strong> 28 White tower, Street Name New York City, USA</p>
                        <p><strong>TELEPHONE:</strong> +91 987 654 3210</p>
                        <p><strong>EMAIL:</strong> yourmain@gmail.com</p>
                     </div>
                  </div>
               </div>
               <div class="col-md-8">
                  <div class="row">
                     <div class="col-md-7">
                        <div class="row">
                           <div class="col-md-6">
                              <div class="widget_menu">
                                 <h3>Menu</h3>
                                 <ul>
                                    <li><a href="{{ route('products.index') }}">Home</a></li>
                                    <li><a href="{{ route('products.index') }}#why">About</a></li>
                                    <li><a href="{{ route('products.index') }}#why">Services</a></li>
                                    <li><a href="{{ route('products.index') }}#testimonial">Testimonial</a></li>
                                    <li><a href="{{ route('products.index') }}#products">Products</a></li>
                                    <li><a href="{{ route('cart.view') }}">Cart</a></li>
                                 </ul>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="widget_menu">
                                 <h3>Account</h3>
                                 <ul>
                                    <li><a href="{{ route('cart.view') }}">Shopping</a></li>
                                    <li><a href="{{ route('checkout.show') }}">Checkout</a></li>
                                    <li><a href="{{ route('login') }}">Login</a></li>
                                    <li><a href="{{ route('register') }}">Register</a></li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-5">
                        <div class="widget_menu">
                           <h3>Newsletter</h3>
                           <div class="information_f">
                              <p>Subscribe by our newsletter and get update protidin.</p>
                           </div>
                           <div class="form_sub">
                              <form>
                                 <fieldset>
                                    <div class="field">
                                       <input type="email" placeholder="Enter Your Mail" name="email" />
                                       <input type="submit" value="Subscribe" />
                                    </div>
                                 </fieldset>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </footer>
      <div class="cpy_">
         <p class="mx-auto">&copy; 2021 All Rights Reserved By <a href="https://html.design/">Free Html Templates</a><br>
            Distributed By <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
         </p>
      </div>
      <script src="{{ asset('famms/js/jquery-3.4.1.min.js') }}"></script>
      <script src="{{ asset('famms/js/popper.min.js') }}"></script>
      <script src="{{ asset('famms/js/bootstrap.js') }}"></script>
      <script src="{{ asset('famms/js/custom.js') }}"></script>
      @stack('scripts')
   </body>
</html>
