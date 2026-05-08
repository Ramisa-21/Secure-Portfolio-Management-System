@extends('layouts.admin') 

@section('content')
<div style="margin-bottom:20px;">

    <a href="{{ route('admin.dashboard') }}"
       style="
            display:inline-block;
            padding:10px 18px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:8px;
            font-weight:bold;
       ">
        ← Home
    </a>

</div>
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #000; 
        color: #fff; 
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .search-container {
        text-align: center;
        background-color: #111; 
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.2);
        width: 400px;
    }

    .search-container h2 {
        margin-bottom: 20px;
    }

    .search-container input[type="text"] {
        width: 80%;
        padding: 10px;
        margin-bottom: 20px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
    }

    .search-container button {
        padding: 10px 20px;
        background-color: #3498db; 
        border: none;
        border-radius: 5px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-container button:hover {
        background-color: #2980b9; 
    }

    
    .search-container input[type="text"]:focus {
        outline: none;
        box-shadow: 0 0 5px #3498db;
    }
</style>

<div class="search-container">
    <h2>Search Users</h2>

    @if(session('error'))
        <p style="color: #e74c3c;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('admin.users.search.result') }}" method="GET">
        @csrf
        <input type="text" name="name" placeholder="Enter user name" required>
        <br>
        <button type="submit">Search</button>
    </form>
</div>
@endsection
