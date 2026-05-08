

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
    
    <div class="admin-dashboard">
        
        <div class="content-wrapper">
           
            @yield('content')
        </div>
    </div>

    
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
