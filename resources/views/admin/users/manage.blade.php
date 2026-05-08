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


<div class="manage-users-container" 
     style="background-color: #000; color: #fff; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px;">
    
    <div style="width: 20%; max-width: 1500px; margin: 0 auto;">

        <h1 class="text-3xl font-bold mb-8 text-white text-center">Manage Users</h1>

        <table class="users-table w-full text-white border-collapse" 
               style="border: 1px solid #444; font-size: 16px;">
            <thead>
                <tr style="background-color: #111; height: 50px;">
                    <th class="p-4 border border-gray-700">ID</th>
                    <th class="p-4 border border-gray-700">Name</th>
                    <th class="p-4 border border-gray-700">Email</th>
                    <th class="p-4 border border-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="background-color: #222; height: 60px;">
                    <td class="p-4 border border-gray-700">{{ $user->id }}</td>
                    <td class="p-4 border border-gray-700">{{ $user->name }}</td>
                    <td class="p-4 border border-gray-700">{{ $user->email }}</td>
                    <td class="p-4 border border-gray-700 flex gap-3 justify-center">
                        
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" 
                              onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
