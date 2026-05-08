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
        margin-left:12px;
        cursor: pointer;
        border-radius: 4px;
    }

    .delete-btn:hover {
        background-color: darkred;
    }
    
    .page-title {
        text-align: center;
        margin-bottom: 20px; 
    }

    table {
        margin-top: 50px; 
        width: 100%;
        border-collapse: collapse;
    }


</style>

<h2 class="page-title"> Manage Blog Posts </h2>
<!-- <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Create New Blog</a> -->

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Actions</th>
    </tr>
    @foreach($blogs as $blog)
    <tr>
        <td>{{ $blog->id }}</td>
        <td>{{ $blog->title }}</td>
        <td>{{ $blog->user->name ?? 'Admin' }}</td>
        <td>
            <a href="{{ route('admin.blogs.edit', $blog->id) }}" 
            class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
            Edit
            </a>

            <form action="{{ route('admin.blogs.delete', $blog->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn"
                        onclick="return confirm('Are you sure you want to delete this blog?');" 
                        class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                    Delete
                </button>
            </form>

        </td>
    </tr>
    @endforeach
</table>

{{ $blogs->links() }}
@endsection
