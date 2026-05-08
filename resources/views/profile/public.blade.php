@extends('layouts.app')

@section('content')

<div style="max-width:1100px; margin:auto; padding:20px;">

    <!-- ================= USER INFO ================= -->
    <div style="background:#111; padding:20px; border-radius:10px; margin-bottom:20px; text-align:center;">
        
        @if($user->profile_picture)
            <img src="{{ asset('storage/'.$user->profile_picture) }}"
                 style="width:100px; height:100px; border-radius:50%; object-fit:cover;">
        @endif

        <h2 style="margin-top:10px; color:white;">{{ $user->name }}</h2>
        <p>{{ $user->email }}</p>

        <p><strong>About:</strong> {{ $user->bio }}</p>
        <p><strong>Skills:</strong> {{ $user->skills }}</p>
        <p><strong>Experience:</strong> {{ $user->experience }}</p>

    </div>

    <!-- ================= PROJECTS ================= -->
    <div style="margin-bottom:30px;">
        <h3>Projects</h3>

        @forelse($projects as $project)
            <div style="background:#1e1e1e; padding:15px; border-radius:10px; margin-bottom:20px;">

                <h4>{{ $project->title }}</h4>
                <p>{{ $project->description }}</p>
                <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>

                @if($project->image)
                    <img src="{{ asset('storage/'.$project->image) }}"
                         style="width:100%; max-height:300px; object-fit:cover; border-radius:10px; display:block;point-events:none;">
                @endif

                <!-- ✅ FIXED BUTTONS -->
                <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap; position:relative; z-index:5;">

                    @if($project->github_link)
                        <a href="{{ $project->github_link }}" target="_blank"
                           style="padding:6px 12px; background:#222; color:#4ea8ff; border-radius:6px; text-decoration:none;">
                            View on GitHub
                        </a>
                    @endif

                    @if($project->live_demo_link)
                        <a href="{{ $project->live_demo_link }}" target="_blank"
                           style="padding:6px 12px; background:#222; color:#4ea8ff; border-radius:6px; text-decoration:none;">
                            Live Demo
                        </a>
                    @endif

                </div>

            </div>
        @empty
            <p>No projects found.</p>
        @endforelse
    </div>

    <!-- ================= BLOGS ================= -->
    <div>
        <h3>Blogs</h3>

        @forelse($blogs as $blog)
            <div style="background:#1e1e1e; padding:15px; border-radius:10px; margin-bottom:20px; position:relative;">

                <h4>{{ $blog->title }}</h4>

                <p>{{ $blog->content }}</p>

                <p><strong>Category:</strong> {{ $blog->category }}</p>

                @if($blog->image)
                    <img src="{{ asset('storage/'.$blog->image) }}"
                        style="width:100%; max-height:300px; object-fit:cover; border-radius:10px; display:block;">
                @endif

                <!-- ✅ FIXED BLOG BUTTON -->
                @if($blog->external_link)
                    <a href="{{ $blog->external_link }}" target="_blank"
                    style="display:inline-block; margin-top:10px; padding:6px 12px; background:#222; color:#4ea8ff; border-radius:6px; text-decoration:none; position:relative; z-index:2;">
                        Read More About This Blog
                    </a>
                @endif

            </div>
        @empty
            <p>No blogs found.</p>
        @endforelse
    </div>

</div>

@endsection