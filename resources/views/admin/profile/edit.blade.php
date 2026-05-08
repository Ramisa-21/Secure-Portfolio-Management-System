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

<div style="
    min-height:100vh;
    background:#0f172a;
    padding:40px;
    color:white;
">

    <div style="
        max-width:700px;
        margin:auto;
        background:#111827;
        padding:40px;
        border-radius:16px;
        box-shadow:0 0 25px rgba(0,0,0,0.4);
    ">

        <h1 style="
            font-size:32px;
            margin-bottom:30px;
            text-align:center;
            font-weight:bold;
        ">
            Edit Admin Profile
        </h1>

        <form action="{{ route('admin.profile.update') }}" method="POST">

            @csrf

            <!-- NAME -->
            <div style="margin-bottom:25px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:bold;
                    font-size:18px;
                ">
                    Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ $admin->name }}"
                    style="
                        width:100%;
                        padding:14px;
                        border-radius:10px;
                        border:none;
                        background:#1f2937;
                        color:white;
                        font-size:16px;
                    "
                >

            </div>

            <!-- EMAIL -->
            <div style="margin-bottom:25px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:bold;
                    font-size:18px;
                ">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ $admin->email }}"
                    style="
                        width:100%;
                        padding:14px;
                        border-radius:10px;
                        border:none;
                        background:#1f2937;
                        color:white;
                        font-size:16px;
                    "
                >

            </div>

            <!-- PHONE -->
            <div style="margin-bottom:35px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:bold;
                    font-size:18px;
                ">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="contact_phone"
                    value="{{ $admin->contact_phone }}"
                    style="
                        width:100%;
                        padding:14px;
                        border-radius:10px;
                        border:none;
                        background:#1f2937;
                        color:white;
                        font-size:16px;
                    "
                >

            </div>

            <!-- BUTTON -->
            <div style="text-align:center;">

                <button
                    type="submit"
                    style="
                        background:#2563eb;
                        color:white;
                        padding:14px 40px;
                        border:none;
                        border-radius:10px;
                        font-size:18px;
                        font-weight:bold;
                        cursor:pointer;
                    "
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection