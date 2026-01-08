<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetroGames</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header style="background: #222; color: #fff; padding: 1rem;">
        <h1>RetroGames</h1>
        <nav>
            <a href="{{ route('games.index') }}" style="color: #fff; margin-right: 1rem;">Lista de Juegos</a>
        </nav>
    </header>
    <main style="padding: 2rem;">
        @yield('content')
    </main>
    <footer style="background: #222; color: #fff; text-align: center; padding: 1rem;">
        Proyecto RetroGames &copy; 2026
    </footer>
</body>
</html>
