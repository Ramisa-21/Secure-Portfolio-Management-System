
@extends('layouts.app')

@section('body-class', 'dashboard-page')

@section('content')
<div class="dashboard">
    <!-- Profile Section -->
    <div class="profile-panel">
        <img src="{{ asset($user->profile_picture) }}" class="avatar" alt="Profile Picture">
        <div class="name">{{ $user->name }}</div>
        <div class="contact-details">
            <p>Email: {{ $user->email }}</p>
            <p>Phone: {{ $user->contact_phone }}</p>
        </div>
        <div class="bio">{{ $user->bio }}</div>
        <div class="skills">{{ $user->skills }}</div>
        <div class="experience">{{ $user->experience }}</div>
    </div>

    
    <div class="edit-profile-panel">
        
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    <h3>Edit Profile</h3>
    
    <input type="text" name="name" value="{{ $user->name }}" placeholder="Name">
    <input type="text" name="contact_phone" value="{{ $user->contact_phone }}" placeholder="Phone">
    <textarea name="bio" placeholder="Bio">{{ $user->bio }}</textarea>
    <input type="file" name="profile_picture" accept="image/*">

    <!-- Add new Skills and Experience -->
    <textarea name="skills" placeholder="Skills">{{ $user->skills }}</textarea>
    <textarea name="experience" placeholder="Experience">{{ $user->experience }}</textarea>

    <label>Profile Picture</label>
    <input type="file" name="profile_picture">
    
    <button type="submit">Update Profile</button>
</form>


        <!-- Change Password Form -->
        <form method="POST" action="{{ route('profile.password') }}" style="margin-top:15px;">
            @csrf
            <h3>Change Password</h3>
            <input type="password" name="current_password" placeholder="Current Password" required>
            <input type="password" name="password" placeholder="New Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
            <button type="submit">Change Password</button>
        </form>
    </div>

    <!-- Logout Button -->
    <div class="logout-btn-wrap">
        <form method="POST" action="{{ route('user.logout') }}">
            @csrf
            <button class="logout-btn" type="submit">Logout</button>
        </form>
    </div>
</div>
@endsection
