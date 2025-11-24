<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header, footer { background: #f3f3f3; padding: 10px; }
        main { margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <h1>Mi Blog en Laravel</h1>
        <p>@yield('sidebar')</p>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 - Laravel DAW</p>
    </footer>
</body>
</html>
