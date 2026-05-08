@extends('layouts.app')

@section('body-class', 'dashboard-page')

@section('content')

<div class="dashboard" style="max-width:1200px; margin:auto; padding:20px;">

    <h2 style="margin-bottom:20px;">Search Results for "{{ $query }}"</h2>

    <div style="
        display:grid;
        grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
        gap:20px;
    ">

        <!-- ================= PROJECTS ================= -->
        <div>
            <h3>Projects</h3>

            @forelse($projects as $project)
                <div class="project-card" style="background:#1e1e1e; padding:15px; border-radius:10px; margin-bottom:15px;">
                    
                    <h4>{{ $project->title }}</h4>
                    <p>{{ $project->description }}</p>

                    <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>
                    <p><strong>Owner:</strong> {{ $project->user->name }}</p>

                    @if($project->image)
                        <img src="{{ asset($project->image) }}" style="width:100%; border-radius:8px;">
                    @endif

                    @if($project->github_link)
                        <a href="{{ $project->github_link }}" target="_blank">GitHub</a>
                    @endif

                    @if($project->live_demo_link)
                        <a href="{{ $project->live_demo_link }}" target="_blank">Live Demo</a>
                    @endif

                </div>
            @empty
                <p>No projects found.</p>
            @endforelse
        </div>

        <!-- ================= BLOGS ================= -->
        <div>
            <h3>Blogs</h3>

            @forelse($blogs as $blog)
                <div class="blog-card" style="background:#1e1e1e; padding:15px; border-radius:10px; margin-bottom:15px;">

                    <h4>{{ $blog->title }}</h4>

                    <p>{{ \Illuminate\Support\Str::limit($blog->content, 120) }}</p>

                    <p><strong>Category:</strong> {{ $blog->category }}</p>
                    <p><strong>Author:</strong> {{ $blog->user->name }}</p>

                    @if($blog->image)
                        <img src="{{ asset($blog->image) }}" style="width:100%; border-radius:8px;">
                    @endif

                    @if($blog->external_link)
                        <a href="{{ $blog->external_link }}" target="_blank">Read More</a>
                    @endif

                </div>
            @empty
                <p>No blogs found.</p>
            @endforelse
        </div>

        <!-- ================= USERS ================= -->
        <div>
            <h3>Users / Public Profiles</h3>

            @if($users->count() > 0)

                @foreach($users as $user)
                    <div class="user-card" 
                        style="background:#1e1e1e; padding:15px; border-radius:10px; position:relative;">

                        <!-- Profile Image -->
                        @if($user->profile_picture)
                            <img src="{{ asset('storage/'.$user->profile_picture) }}" 
                                 style="width:60px; height:60px; border-radius:50%; object-fit:cover;">
                        @endif

                        <!-- Name -->
                        <p>
                            <strong>Name:</strong> 
                            <span style="color:#4ea8ff; font-weight:bold;">
                                {{ $user->name }}
                            </span>
                        </p>

                        <!-- Email -->
                        <p><strong>Email:</strong> {{ $user->email }}</p>

                        <!-- Projects -->
                        <h4>Projects</h4>
                        @if($user->projects->isNotEmpty())
                            <ul>
                                @foreach($user->projects as $project)
                                    <li>{{ $project->title }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No projects</p>
                        @endif

                        <!-- Blogs -->
                        <h4>Blogs</h4>
                        @if($user->blogs->isNotEmpty())
                            <ul>
                                @foreach($user->blogs as $blog)
                                    <li>{{ $blog->title }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>No blogs</p>
                        @endif

                    
                        <div style="margin-top:10px;">
                            <a href="{{ route('profile.public', $user->id) }}" class="btn btn-primary">
                                View Profile
                            </a>

                            <button onclick="openCommentModal({{ $user->id }})" class="btn btn-secondary">
                                Comment
                            </button>
                        </div>

                    </div>
                @endforeach

            @else
                <p>No users found.</p>
            @endif
        </div>

    </div>
</div>

<!-- COMMENT MODAL -->
<div id="commentModal" 
     style="display:none; pointer-events:none; position:fixed; top:0; left:0; width:100%; height:100%; 
     background:rgba(0,0,0,0.7); z-index:9999;">

    <div style="background:#1e1e1e; padding:20px; width:400px; 
                margin:100px auto; border-radius:10px;">

        <h4 style="color:white;">Add Comment</h4>

        <form method="POST" action="{{ route('comment.store') }}">
            @csrf

            <!-- THIS WILL STORE WHICH USER YOU ARE COMMENTING -->
            <input type="hidden" name="user_id" id="commentUserId">

            <!-- COMMENT BOX -->
            <textarea name="content" required 
                      class="form-control" 
                      placeholder="Write your comment..."></textarea>

            <br>

            <button type="submit" class="btn btn-primary">Submit</button>
            <button type="button" onclick="closeModal()" class="btn btn-danger">Cancel</button>
        </form>

    </div>
</div>



<script>
function openCommentModal(userId) {
    document.getElementById('commentUserId').value = userId;

    let modal = document.getElementById('commentModal');
    modal.style.display = 'block';
    modal.style.pointerEvents = 'auto'; // ✅ enable only when open
}

function closeModal() {
    let modal = document.getElementById('commentModal');
    modal.style.display = 'none';
    modal.style.pointerEvents = 'none'; // ✅ disable blocking
}
</script>



@endsection