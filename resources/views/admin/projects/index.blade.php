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
    body {
        background-color: #000; 
        color: #fff; 
    }

    a {
        color: #1E90FF; 
    }

    table {
        color: #fff; 
        border-color: #fff; 
    }

    th, td {
        border: 1px solid #fff; 
    }

    
    a:hover {
        color: #ffcc00;
    }
    .delete-btn {
        background-color: red;
        color: #fff; 
        border: none;
        padding: 5px 10px;
        cursor: pointer;
        border-radius: 4px;
    }

    .delete-btn:hover {
        background-color: darkred;
    }
    
</style>
<h2>Manage Projects</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>User</th>
        <th>Actions</th>
    </tr>
    @foreach($projects as $project)
    <tr>
        <td>{{ $project->id }}</td>
        <td>{{ $project->title }}</td>
        <td>{{ $project->user->name }}</td>
        <td>
        <a href="{{ route('admin.projects.edit', $project->id) }}" style="color:blue; margin-right:10px;">
            Edit
        </a>

        <form action="{{ route('admin.projects.delete', $project->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button style="background:red; color:white; border:none; padding:5px 10px; border-radius:5px;">
                Delete
            </button>
        </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $projects->links() }}
@endsection
