@extends('layouts.app')

@section('body-class', 'user-login')

@section('content')
<!-- Login page -->
<div class="login-page" style="background-image: url('{{ asset('images/adminlogin.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height:100vh; display:flex; justify-content:center; align-items:center;">
    <form method="POST" action="{{ route('user.login.submit') }}" class="login-form">
        @csrf
        <h2>Login</h2>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
        <a href="{{ route('user.register') }}">Don't have an account? Register</a>
    </form>
</div>
@endsection
