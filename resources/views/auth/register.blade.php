@extends('user.layout')

@section('title', 'Register')

@push('styles')
<style>
   .auth-box { max-width: 560px; margin: 0 auto; background: #f7f8f9; padding: 40px; }
   .auth-box .form-control { border-radius: 0; min-height: 48px; }
   .auth-action { background: #f7444e; border: 1px solid #f7444e; color: #fff; padding: 12px 35px; width: 100%; }
   .auth-action:hover { background: transparent; color: #f7444e; }
</style>
@endpush

@section('content')
<section class="inner-page-section">
   <div class="container">
      <div class="heading_container heading_center">
         <h2>Regis<span>ter</span></h2>
      </div>
      <div class="auth-box">
         @if($errors->any())
            <div class="alert alert-danger">
               @foreach ($errors->all() as $error)
                  <div>{{ $error }}</div>
               @endforeach
            </div>
         @endif
         <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
               <label for="name">Full Name</label>
               <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
               <label for="email">Email Address</label>
               <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
               <label for="password">Password</label>
               <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="form-group">
               <label for="password_confirmation">Confirm Password</label>
               <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="auth-action">Sign Up</button>
         </form>
         <p class="text-center mt-4 mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
      </div>
   </div>
</section>
@endsection
