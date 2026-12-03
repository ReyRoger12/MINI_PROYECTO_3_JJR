@props(['title'])

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <a class="brand" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
            @auth
                <nav aria-label="Menú principal">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button class="secondary" type="submit">Cerrar sesión</button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>
    <main class="page">
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
