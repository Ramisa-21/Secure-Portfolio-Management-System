<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillStacker</title>

    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="@yield('body-class')">

    <header>
        
    </header>

   
    @yield('content')

    <footer>
        <p>&copy; 2025 SkillStacker</p>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
