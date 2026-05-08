@extends('layouts.app')

@section('body-class', 'dashboard-page') 
@section('content')
<div class="edit-profile-container">
    <h2>Edit Personal Details</h2>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="edit-section">
            <h3>Personal Info</h3>
            <ul>
                <li>Name: <input type="text" name="name" value="{{ $user->name }}" placeholder="Name"></li>
                <li>Email: <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" readonly></li>
                <li>Phone: <input type="text" name="contact_phone" value="{{ $user->contact_phone }}" placeholder="Phone"></li>
                
        </div>

        <div class="edit-section">
            <h3>About</h3>
            <textarea name="bio" placeholder="About">{{ $user->bio }}</textarea>
        </div>

        <div class="edit-section">
            <h3>Profile Picture</h3>
            <img src="{{ asset($user->profile_picture) }}" alt="Profile Picture" style="width:150px; height:150px; border-radius:50%; object-fit:cover;">
            <input type="file" name="profile_picture">
        </div>

        <div class="edit-section">
            <button type="submit">Update Profile</button>
        </div>
    </form>

    <!-- Change Password -->
    <form method="POST" action="{{ route('profile.password') }}" style="margin-top:15px;">
        @csrf
        <h3>Change Password</h3>
        <input type="password" name="current_password" placeholder="Current Password" required>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm New Password" required>
        <button type="submit">Change Password</button>
    </form>
</div>
@endsection
