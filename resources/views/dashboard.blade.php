@extends('layouts.app')

@section('body-class', 'dashboard-page')

@section('content')
<div class="dashboard">
    <!-- Search Bar -->
    <div class="dashboard-search">
        <form method="GET" action="{{ route('dashboard.search') }}">
            <input type="text" name="query" placeholder="Search Users, Projects, Blogs...">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Left Sidebar -->
    <aside class="left-rail">
        <!-- Top-Left Buttons -->
        <div class="dashboard-buttons">
            <button id="editProfileBtn" class="top-left-btn">Edit Personal Details</button>
            
            <button class="top-left-btn" id="viewPublicProfileBtn" style="margin-top:10px;">View Public Profile</button>
        </div>

        <!-- Checklist Section -->
        <div class="checklist-section">
            <h3>My Checklists</h3>
            <ul class="checklist-items">
                @foreach($checklists as $item)
                    <li class="check-item">
                        <input
                            id="chk{{ $item->id }}"
                            type="checkbox"
                            class="checklist-item"
                            data-id="{{ $item->id }}"
                            {{ $item->completed ? 'checked' : '' }}>
                        <label for="chk{{ $item->id }}">{{ $item->item }}</label>
                    </li>
                @endforeach
            </ul>
            <!-- + New Checklist Card -->
            <div class="checklist-card" id="newChecklistCard">
                <h4>+ New Checklist</h4>
            </div>
        </div>
    </aside>
    
    <!-- Projects + Blogs -->

    <div class="panels-row">
        <!-- Projects Section -->
        <div class="projects-section">
            <h3>My Projects</h3>
            @foreach ($projects as $project)
                <div class="project-card">
                    <h4>{{ $project->title }}</h4>
                    <p>{{ $project->description }}</p>
                    <p><strong>Technologies:</strong> {{ $project->technology_tags }}</p>

                    @if($project->image)
                        <a href="{{ route('project.show', $project->id) }}">
                            <img src="{{ asset('storage/' . $project->image) }}" 
                            style="width:100%; cursor:pointer;">
                        </a>

                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-success">
                            👉 View Project
                        </a>
                                                                @endif

                    @if($project->github_link)
                        <a href="{{ $project->github_link }}" target="_blank">View on GitHub</a>
                    @endif
                    @if($project->live_demo_link)
                        <a href="{{ $project->live_demo_link }}" target="_blank">Live Demo</a>
                    @endif

                    <!-- ✅ ADD THIS -->
                    <a href="{{ route('project.edit', $project->id) }}" 
                        style="display:block; margin-top:8px; color:#4ea8ff;">
                             Edit Project
                    </a>
                    
                </div>
            @endforeach

            <!-- + New Project Card -->
            <div class="project-card new-project-card" id="newProjectCard">
                <h4>+ New Project</h4>
            </div>
        </div>

        <!-- Blogs Section -->
        <div class="blogs-section">
            <h3>Your Blogs</h3>
            @foreach($blogs as $blog)
                <div class="blog-card">
                    <h4>{{ $blog->title }}</h4>
                    <p>{{ \Illuminate\Support\Str::limit($blog->content ?? $blog->body, 100) }}</p>
                    <p><strong>Category:</strong> {{ $blog->category ?? 'N/A' }}</p>

                    @if(!empty($blog->image))
                        <img src="{{ asset('storage/'.$blog->image) }}"
                             alt="Blog Image" style="width:100%; border-radius:8px; margin-bottom:8px;">
                    @endif

                    @if(!empty($blog->external_link))
                        <a href="{{ $blog->external_link }}" target="_blank">External Link</a>
                    @endif

                    <!-- ✅ ADD THIS -->
                    <a href="{{ route('blog.edit', $blog->id) }}" 
                    style="display:block; margin-top:8px; color:#4ea8ff;">
                    ✏️ Edit Blog
                    </a>

                </div>
            @endforeach

            <!-- + New Blog Card -->
            <div class="blog-card new-blog-card" id="newBlogCard">
                <h4>+ New Blog</h4>
            </div>
        </div>
    </div>
    
    <!-- Sidebar (Profile) -->
    <div class="dashboard-sidebar">
        <div class="profile-panel">
            @if($user->profile_picture)
            <img
                src="{{ asset('storage/'.$user->profile_picture) }}?v={{ optional($user->updated_at)->timestamp }}"
                alt="{{ $user->name }}"
                style="width:120px;height:120px;border-radius:50%;object-fit:cover;"
            >
            @else
            <img src="{{ asset('images/default-avatar.png') }}"
                style="width:120px;height:120px;border-radius:50%;object-fit:cover;">
            @endif
            <p>{{ $user->name }}</p>
            
            <div class="contact-label">Contact Details</div>
            <div class="separator"></div>
            <div class="contact-details">
                <p>Email: {{ $user->email }}</p>
            </div>

            <div class="about-label">About</div>
            <div class="separator"></div>
            <div class="bio">{{ $user->bio }}</div>

            <div class="skills-label">Skills</div>
            <div class="separator"></div>
            <div class="skills">{{ $user->skills }}</div>

            <div class="experience-label">Experience</div>
            <div class="separator"></div>
            <div class="experience">{{ $user->experience }}</div>
        

        <!-- View All Messages Button -->
        <form action="{{ route('messages.inbox') }}" method="GET" style="margin-top:2px;">
            <button type="submit"
                style="display:inline-block;padding:10px 18px;border:none;border-radius:8px;background:#553cff;color:#fff;font-weight:600;cursor:pointer;">
                View All Messages
            </button>
        </form>
        </div>

    </div>
</div>

<!-- Edit Profile Form -->
<div class="edit-profile-panel" id="editProfileForm" style="display:none;">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        <h3>Edit Profile</h3>
        <input type="text" name="name" value="{{ $user->name }}" placeholder="Name">
        <input type="text" name="contact_phone" value="{{ $user->phone }}" placeholder="Phone">
        <textarea name="bio" placeholder="Bio">{{ $user->bio }}</textarea>
        <textarea name="skills" placeholder="Skills">{{ $user->skills }}</textarea>
        <textarea name="experience" placeholder="Experience">{{ $user->experience }}</textarea>
        <label>Profile Picture</label>
        <input type="file" name="profile_picture">
        <button type="submit">Update Profile</button>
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

<!-- Logout Button -->
<div class="logout-btn-wrap">
    <form method="POST" action="{{ route('user.logout') }}">
        @csrf
        <button class="logout-btn" type="submit">Logout</button>
    </form>
</div>

<!-- Toggle Form Script -->
<script>
    const editBtn = document.getElementById('editProfileBtn');
    const formPanel = document.getElementById('editProfileForm');

    editBtn.addEventListener('click', function(event) {
        event.preventDefault();
        if(formPanel.style.display === "none") {
            formPanel.style.display = "block";
            editBtn.textContent = "Close Edit Form";
        } else {
            formPanel.style.display = "none";
            editBtn.textContent = "Edit Personal Details";
        }
    });

    const viewPublicProfileBtn = document.getElementById('viewPublicProfileBtn');
    viewPublicProfileBtn.addEventListener('click', function() {
        window.location.href = "{{ route('profile.public', $user->id) }}";
    });
</script>

<!-- New Project Modal -->
<div class="modal-overlay" id="newProjectModal" style="display:none;">
    <div class="modal-content">
        <h3>Upload New Project</h3>
        <form method="POST" action="{{ route('projects.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="title" placeholder="Project Title" required>
            <textarea name="description" placeholder="Project Description" required></textarea>
            <input type="text" name="technology_tags" placeholder="Technologies (comma separated)" required>
            <input type="file" name="image" required>
            <input type="url" name="github_link" placeholder="GitHub Link">
            <input type="url" name="live_demo_link" placeholder="Live Demo Link">
            <button type="submit">Upload Project</button>
        </form>
        <button id="closeModalBtn">Close</button>
    </div>
</div>
<script>
    
    const newProjectCard = document.getElementById('newProjectCard');
    const newProjectModal = document.getElementById('newProjectModal');
    const closeModalBtn = document.getElementById('closeModalBtn');

    newProjectCard.addEventListener('click', function() {
        newProjectModal.style.display = 'block';
    });

    closeModalBtn.addEventListener('click', function() {
        newProjectModal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if(e.target === newProjectModal) {
            newProjectModal.style.display = 'none';
        }
    });
</script>

<!-- New Blog Modal -->
<div class="modal-overlay" id="newBlogModal" style="display:none;">
    <div class="modal-content">
        <h3>Upload New Blog</h3>
        <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="title" placeholder="Blog Title" required>
            <textarea name="content" placeholder="Blog Content" required></textarea>
            <input type="text" name="category" placeholder="Category (e.g., Design, Tech)" required>
            <input type="file" name="image">
            <input type="url" name="external_link" placeholder="External Link (optional)">
            <button type="submit">Upload Blog</button>
        </form>
        <button id="closeBlogModalBtn">Close</button>
    </div>
</div>
<script>
    
    const newBlogCard = document.getElementById('newBlogCard');
    const newBlogModal = document.getElementById('newBlogModal');
    const closeBlogModalBtn = document.getElementById('closeBlogModalBtn');

    newBlogCard.addEventListener('click', function() {
        newBlogModal.style.display = 'flex';
    });

    closeBlogModalBtn.addEventListener('click', function() {
        newBlogModal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if(e.target === newBlogModal) {
            newBlogModal.style.display = 'none';
        }
    });
</script>

<!-- New Checklist Modal -->
<div class="modal-overlay" id="newChecklistModal" style="display:none;">
    <div class="modal-content">
        <h3>Upload New Checklist</h3>
        <form method="POST" action="{{ route('checklists.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="text" name="item" placeholder=" New checklist Item" required>
            <input type="checkbox" name="completed" value="1">
            <button type="submit">Add Checklist</button>
        </form>
        <button id="closeChecklistModalBtn">Close</button>
    </div>
</div>
<script>
    
    const newChecklistCard = document.getElementById('newChecklistCard');
    const newChecklistModal = document.getElementById('newChecklistModal');
    const closeChecklistModalBtn = document.getElementById('closeChecklistModalBtn');

    newChecklistCard.addEventListener('click', function() {
        newChecklistModal.style.display = 'flex';
    });

    closeChecklistModalBtn.addEventListener('click', function() {
        newChecklistModal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if(e.target === newChecklistModal) {
            newChecklistModal.style.display = 'none';
        }
    });
</script>

<!-- Checklist -->
<script>
    document.querySelectorAll('.checklist-item').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const itemId = this.dataset.id;
            const completed = this.checked ? 1 : 0;

            fetch(`/checklist/update/${itemId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ completed })
            });
        });
    });
</script>

@endsection
