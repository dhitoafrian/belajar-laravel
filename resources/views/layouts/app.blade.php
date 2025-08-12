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

    <script>
        // Kalau mau, bisa pindahin JS sini juga
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
