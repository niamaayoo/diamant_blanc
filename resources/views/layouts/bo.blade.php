
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - Diamant Blanc</title>

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>

<body class="bo">

    <aside class="side">
        <div class="logo">
            DIAMANT<br>BLANC
        </div>

        <nav>
            <a href="{{ route('menu.index') }}">Gestion du menu</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        </nav>
    </aside>

    <main>
        @yield('content')
    </main>

    <script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
