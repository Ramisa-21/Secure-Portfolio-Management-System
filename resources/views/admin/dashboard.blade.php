


@extends('layouts.admin')

@section('content')
<div class="dashboard-container">

    
    <div class="dashboard-welcome">
        <h2>Welcome to Admin Dashboard</h2>
    </div>

    
    <div class="dashboard-options">
        <a href="{{ route('admin.blogs') }}" 
           class="option-btn bg-blue-600">Manage Blogs</a>
        <a href="{{ route('admin.projects') }}" 
           class="option-btn bg-green-600">Manage Projects</a>
        <a href="{{ route('admin.users.search') }}" 
           class="option-btn bg-blue-600">View Public Profile</a>
        <a href="{{ route('admin.users.manage') }}" class="option-btn bg-purple-600">Manage User Profiles</a>
        <a href="{{ route('admin.users.download.form') }}" 
            class="option-btn bg-blue-600">Download User Portfolio</a>
        

        <a href="{{ route('admin.profile.view') }}" 
            class="option-btn bg-blue-600">View Profile</a>

        <a href="{{ route('admin.profile.edit') }}" 
            class="option-btn bg-blue-600">Edit Profile</a>

    </div>


    

    
    <div class="dashboard-main">
        
        <div class="admin-info-box">
            <h3>Admin Information</h3>
            <p><strong>Name:</strong> {{ auth()->guard('admin')->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->guard('admin')->user()->email }}</p>
            <p>
                <strong>Phone:</strong>
                {{ $admin->contact_phone }}
            </p>
            <form action="{{ route('admin.logout') }}" method="POST" style="margin-top: 15px;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>


        
        <div class="stats-box">
            <ul>
                <li><strong>Total Users:</strong> {{ $totalUsers }}</li>
                <li><strong>Total Projects:</strong> {{ $totalProjects }}</li>
                <li><strong>Total Blog Posts:</strong> {{ $totalBlogs }}</li>
            </ul>

            <h4>Latest Users:</h4>
            <ul>
                @foreach($latestUsers as $user)
                    <li>{{ $user->name }} ({{ $user->email }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
