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
<div class="dashboard-container">

    <h2>Admin Profile</h2>

    <div class="stats-box">

        <p>
            <strong>Name:</strong>
            {{ $admin->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $admin->email }}
        </p>

        <p>
            <strong>Phone:</strong>
            {{ $admin->contact_phone }}
        </p>

    </div>

</div>

@endsection