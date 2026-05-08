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
<div class="flex justify-center items-center min-h-screen bg-black">
    <div class="w-full max-w-md p-6 bg-gray-900 rounded-lg">
        <h2 class="text-white text-center text-2xl mb-4">Download User Portfolio</h2>

        @if(session('error'))
            <p class="text-red-500 text-center mb-4">{{ session('error') }}</p>
        @endif
        <body class="admin-users-download">
            <form action="{{ route('admin.users.download.submit') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-white mb-2">Enter User Name</label>
                    <input type="text" name="name" id="name" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-white" required>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Download Portfolio</button>
            </form>
        </div>
    </div>
</div>
@endsection
