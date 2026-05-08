@extends('layouts.admin') 
@section('content')
<div style="background-color: #000; min-height: 100vh; color: #fff; padding: 40px;">
    <!-- Page Title -->
    <h1 style="text-align: center; margin-bottom: 40px;">Manage Resources</h1>

    <!-- New Resource Form -->
    <div style="margin-bottom: 30px; text-align: center;">
        <form action="{{ route('admin.resource.add') }}" method="POST" style="display: inline-block; text-align: left;">
            @csrf
            <div style="margin-bottom: 10px;">
                <label for="title">Resource Title:</label><br>
                <input type="text" name="title" id="title" required style="padding: 5px; width: 300px;">
            </div>
            <div style="margin-bottom: 10px;">
                <label for="link">Resource Link:</label><br>
                <input type="url" name="link" id="link" required style="padding: 5px; width: 300px;">
            </div>
            <button type="submit" style="background-color: #2ecc71; color: #fff; border: none; padding: 8px 20px; cursor: pointer;">
                Add Resource
            </button>
        </form>
    </div>
    <!-- Resource Table -->
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #fff;">
                <th style="text-align: left; padding: 10px;">Title</th>
                <th style="text-align: left; padding: 10px;">Link</th>
                <th style="text-align: center; padding: 10px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resources as $index => $resource)
            <tr style="border-bottom: 1px solid #555;">
                <td style="padding: 10px;">{{ $resource['title'] ?? $resource['name'] }}</td>
                <td style="padding: 10px;">
                    <a href="{{ $resource['link'] }}" target="_blank" style="color: #fff; text-decoration: underline;">
                        {{ $resource['link'] }}
                    </a>
                </td>
                <td style="padding: 10px; text-align: center;">
                    <!-- Update Button -->
                    <form action="{{ route('admin.resource.update', $index) }}" method="POST" style="display: inline-block;">
                        @csrf
                        <button type="submit" style="background-color: #3498db; color: #fff; border: none; padding: 6px 12px; cursor: pointer;">
                            Update
                        </button>
                    </form>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.resource.delete', $index) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #e74c3c; color: #fff; border: none; padding: 6px 12px; cursor: pointer;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
