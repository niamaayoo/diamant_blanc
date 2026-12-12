<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Connexion - Diamant Blanc</title>

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="login">

    <form method="POST" action="{{ url('/login') }}" class="card login-box">
        @csrf
        <h1>Connexion</h1>
        <label>Adresse e-mail
            <input type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </label>

        <label>
            Mot de passe
            <input
                type="password"
                name="password"
                required
            >
        </label>

        @if(session('login_error'))
            <div class="err">
                {{ session('login_error') }}
            </div>
        @endif

        @error('email')
            <div class="err">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn primary">
            Se connecter
        </button>
    </form>

</body>
</html>