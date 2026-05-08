@extends('layouts.app')

@section('content')
<div style="
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#2f4154;
">

    <div style="
        width:350px;
        background:#3b4f63;
        padding:30px;
        border-radius:10px;
        box-shadow:0 4px 15px rgba(0,0,0,0.3);
    ">

        <h2 style="text-align:center; margin-bottom:20px;">Edit Blog</h2>

        <form method="POST" action="{{ route('blog.update', $blog->id) }}">
            @csrf
            @method('PUT')

            <!-- Title -->
            <input 
                type="text" 
                name="title" 
                value="{{ $blog->title }}"
                style="
                    width:100%;
                    padding:10px;
                    margin-bottom:10px;
                    border-radius:5px;
                    border:none;
                "
            >

            <!-- Category -->
            <input 
                type="text" 
                name="category" 
                value="{{ $blog->category }}"
                style="
                    width:100%;
                    padding:10px;
                    margin-bottom:10px;
                    border-radius:5px;
                    border:none;
                "
            >

            <!-- Content -->
            <textarea 
                name="content"
                style="
                    width:100%;
                    height:100px;
                    padding:10px;
                    margin-bottom:15px;
                    border-radius:5px;
                    border:none;
                "
            >{{ $blog->content }}</textarea>

            <!-- Button -->
            <button 
                style="
                    width:100%;
                    padding:10px;
                    background:#1e78d7;
                    color:white;
                    border:none;
                    border-radius:5px;
                    cursor:pointer;
                "
            >
                Update
            </button>

        </form>

    </div>

</div>
@endsection