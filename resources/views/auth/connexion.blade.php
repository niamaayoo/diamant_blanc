<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Diamant Blanc</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="login">
    <form action="{{ route('connexion') }}" method="POST" class="card login-box">
        @csrf
        <h1>Connexion</h1>

        <label for="courriel">Adresse e-mail</label>
        <input type="email" id="courriel" name="courriel" value="{{ old('courriel') }}" placeholder="Entrez votre adresse e-mail" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="Entrez votre mot de passe" required>

        @if(session('erreur_connexion'))
            <div class="err">{{ session('erreur_connexion') }}</div>
        @endif

        <button type="submit" class="btn primary">Se connecter</button>
    </form>
</body>
</html>
