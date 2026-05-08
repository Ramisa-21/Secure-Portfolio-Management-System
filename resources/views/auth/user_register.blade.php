@extends('layouts.app')

@section('body-class', 'user-register')

@section('content')
<!-- Register page -->
<div class="register-page" style="background-image: url('{{ asset('images/adminlogin.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height:100vh; display:flex; justify-content:center; align-items:center;">
    <form method="POST" action="{{ route('user.register.submit') }}" class="register-form">
        @csrf
        <h2>Register</h2>

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit">Register</button>
        <a href="{{ route('user.login') }}">Already have an account? Login</a>
    </form>
</div>
@endsection

