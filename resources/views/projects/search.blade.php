@extends('layouts.app')

@section('content')
    <div class="dashboard">
        <h2>Search Results</h2>

        <div class="projects">
            @if($projects->isEmpty())
                <p>No projects found.</p>
            @else
                @foreach ($projects as $project)

                    <div class="project-card">
                        <h4>{{ $project->title }}</h4>
                        <p>{{ $project->description }}</p>
                        <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>

                        <a href="{{ route('project.show', $project->id) }}" style="display:block;">
                            <img src="{{ asset('storage/' . $project->image) }}" 
                                style="width:100%; max-height:220px; object-fit:cover; cursor:pointer;">
                        </a>

                        <a href="{{ route('project.show', $project->id) }}" style="color:cyan; display:block; margin-top:10px;">
                            👉 View Project
                        </a>

                        <br><br>

                        <a href="{{ route('project.show', $project->id) }}">View Details</a>
                        <a href="{{ $project->github_link }}" target="_blank">GitHub</a>
                        <a href="{{ $project->live_demo_link }}" target="_blank">Live Demo</a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
