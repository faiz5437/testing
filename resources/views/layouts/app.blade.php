<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Profile')</title>
    @yield('meta')
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Outfit:wght@400;700&display=swap" rel="stylesheet">

    @stack('styles')
</head>
<body>
    @yield('content')

    <footer>
        <div class="container">
            <p>&copy; {{ date('Y') }} @yield('footer_name'). Built with Laravel 12.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
