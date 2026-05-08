@extends('layouts.app')

@section('body-class', 'admin-login')

@section('content')
<!-- Admin login -->
<div class="admin-login-page" style="background-image: url('{{ asset('images/adminlogin.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; min-height:100vh; display:flex; justify-content:center; align-items:center;">
    <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-login-form">
        @csrf
        <h2>Admin Login</h2>

        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>
</div>
@endsection
