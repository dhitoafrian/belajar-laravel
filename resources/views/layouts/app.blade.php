<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Portfolio - Dhito Afrian')</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
    <div class="container">
        @yield('sidebar')
        @yield('main-content')
    </div>

    <script src="src/script.js"></script>
</body>
</html>
