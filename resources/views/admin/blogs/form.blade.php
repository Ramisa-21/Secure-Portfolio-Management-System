@extends('layouts.admin')

@section('content')
<div class="dashboard" style="background-color: #000; color: #fff; min-height: 100vh; padding: 40px; display: flex; flex-direction: column; align-items: center;">
    
    <h2 style="text-align: center; margin-bottom: 30px;">{{ isset($blog) ? 'Edit Blog' : 'Create Blog' }}</h2>
    
    <a href="{{ route('admin.blogs') }}" class="btn btn-secondary mb-4" style="background-color: #555; color: #fff; padding: 8px 16px; border-radius: 5px; text-decoration: none; margin-bottom: 20px;">Back to Blogs</a>

    @if(session('success'))
        <p style="color:green; margin-bottom: 20px;">{{ session('success') }}</p>
    @endif

    <div class="blog-form-container" style="background-color: #111; padding: 30px; border-radius: 10px; max-width: 600px; width: 100%;">
        <form action="{{ isset($blog) ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}" method="POST">
            @csrf
            @if(isset($blog))
                @method('PUT')
            @endif

            <div class="mb-6" style="margin-bottom: 20px;">
                <label class="block font-medium mb-2">Title</label>
                <input type="text" name="title" value="{{ $blog->title ?? '' }}" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #fff; background-color: #222; color: #fff;" required>
            </div>
            <div class="mb-6" style="margin-bottom: 20px";>
                <label class="block font-medium mb-2">Category</label>
                <input type="text" name="category" value="{{ old('category', $blog->category ?? '') }}" class="w-full border rounded p-2">
            </div>


            <div class="mb-6" style="margin-bottom: 20px;">
                <label class="block font-medium mb-2">Content</label>
                <textarea name="content"  style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #fff; background-color: #222; color: #fff; min-height: 150px;" required>{{ old('content', $blog->content ?? '') }}</textarea>
            </div>

            <button type="submit" style="background-color: #3498DB; color: #fff; padding: 10px 20px; border-radius: 5px; border: none; cursor: pointer; transition: 0.3s;">
                {{ isset($blog) ? 'Update Blog' : 'Create Blog' }}
            </button>
        </form>
    </div>
    
</div>
@endsection
