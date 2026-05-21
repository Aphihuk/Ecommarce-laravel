@extends('user.layout')

@section('title', 'Login')

@push('styles')
<style>
   .auth-box { max-width: 520px; margin: 0 auto; background: #f7f8f9; padding: 40px; }
   .auth-box .form-control { border-radius: 0; min-height: 48px; }
   .auth-action { background: #f7444e; border: 1px solid #f7444e; color: #fff; padding: 12px 35px; width: 100%; }
   .auth-action:hover { background: transparent; color: #f7444e; }
</style>
@endpush

@section('content')
<section class="inner-page-section">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Log<span>in</span></h2>
      </div>
      <div class="auth-box">
         @if($errors->any())
            <div class="alert alert-danger">
               @foreach ($errors->all() as $error)
                  <div>{{ $error }}</div>
               @endforeach
            </div>
         @endif
         @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
         @endif
         @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
         @endif
         <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="form-group">
               <label for="email">Email Address</label>
               <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
               <label for="password">Password</label>
               <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="auth-action">Sign In</button>
         </form>
         <p class="text-center mt-4 mb-0">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
      </div>
   </div>
</section>
@endsection
