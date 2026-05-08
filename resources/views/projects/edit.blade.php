@extends('layouts.admin')

@section('content')
<div style="background:black; color:white; padding:40px; min-height:100vh;">

    <h2>Edit Project</h2>

    <form action="{{ route('project.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ $project->title }}" required>

        <label>Description</label>
        <textarea name="description" required>{{ $project->description }}</textarea>

        <button type="submit">Update Project</button>
    </form>

</div>
@endsection