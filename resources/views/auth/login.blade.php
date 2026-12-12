<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Diamant Blanc</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="login">
    <form action="{{ url('/login') }}" method="POST" class="card login-box">
        @csrf
        <h1>Connexion</h1>
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Entrez votre adresse e-mail" required>
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
        @if(session('login_error'))
            <div class="err">{{ session('login_error') }}</div>
        @endif
        @error('email')
            <div class="err">{{ $message }}</div>
        @enderror
        <button type="submit" class="btn primary">Se connecter</button>
    </form>
</body>
</html>
