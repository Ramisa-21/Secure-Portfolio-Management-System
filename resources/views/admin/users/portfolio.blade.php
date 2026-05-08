<!DOCTYPE html>
<html>
<head>
    <title>{{ $userData->name }} Portfolio</title>
    <style>
        body { font-family: Arial, sans-serif; color: #000; }
        h1 { text-align: center; }
        .section { margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>{{ $userData->name }} Portfolio</h1>

    <div class="section">
        <strong>Email:</strong> {{ $userData->email }}
    </div>

    <div class="section">
        <strong>Blogs:</strong>
        <ul>
            @foreach($userData->blogs as $blog)
                <li>{{ $blog->title }}</li>
            @endforeach
        </ul>
    </div>

    <div class="section">
        <strong>Projects:</strong>
        <ul>
            @foreach($userData->projects as $project)
                <li>{{ $project->title }}</li>
            @endforeach
        </ul>
    </div>
</body>
</html>
