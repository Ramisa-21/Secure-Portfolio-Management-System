<div class="container mt-5">

    <div style="background:#000; color:#fff; padding:30px; border-radius:15px; max-width:700px; margin:auto;">

        <!-- TITLE -->
        <h2 style="color:#00d4ff; margin-bottom:15px;">
            {{ $project->title }}
        </h2>

        <!-- DESCRIPTION -->
        <p style="color:#ccc; margin-bottom:10px;">
            {{ $project->description }}
        </p>

        <!-- TECHNOLOGY -->
        <p style="color:#aaa;">
            <strong>Technologies:</strong> {{ $project->technology_tags }}
        </p>

        <!-- IMAGE -->
        @if($project->image)
            <div style="margin-top:20px;">
                <img src="{{ asset('storage/' . $project->image) }}" 
                     style="width:100%; height:auto; border-radius:10px; display:block;">
            </div>
        @endif

        <!-- BUTTONS -->
        <div style="margin-top:20px;">

            @if($project->github_link)
                <a href="{{ $project->github_link }}" target="_blank"
                   style="display:inline-block; padding:10px 15px; background:#007bff; color:white; border-radius:6px; text-decoration:none;">
                    View on GitHub
                </a>
            @endif

            @if($project->live_demo_link)
                <a href="{{ $project->live_demo_link }}" target="_blank"
                   style="display:inline-block; padding:10px 15px; background:#28a745; color:white; border-radius:6px; text-decoration:none; margin-left:10px;">
                    Live Demo
                </a>
            @endif

        </div>

    </div>

</div>