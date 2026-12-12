<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Affiche la page de connexion
    public function afficher()
    {
        return view('auth.connexion');
    }

    // Vérifie les identifiants et ouvre la session
    public function connecter(Request $requete)
    {
        $courriel = trim($requete->input('courriel', ''));
        $motDePasse = $requete->input('mot_de_passe', '');

        if (empty($courriel) || empty($motDePasse)) {
            return back()->withInput(['courriel' => $courriel])
                ->with('erreur_connexion', 'Ce champ est obligatoire.');
        }

        if (!filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
            return back()->withInput(['courriel' => $courriel])
                ->with('erreur_connexion', 'Indiquez une adresse e-mail valide.');
        }

        $utilisateur = User::where('email', $courriel)->first();

        // Même message pour un e-mail inconnu ou un mauvais mot de passe
        if ($utilisateur === null || !Hash::check($motDePasse, $utilisateur->password)) {
            return back()->withInput(['courriel' => $courriel])
                ->with('erreur_connexion', 'Adresse e-mail ou mot de passe incorrect.');
        }

        if ($utilisateur->statut === 'Suspendu') {
            return back()->withInput(['courriel' => $courriel])
                ->with('erreur_connexion', 'Votre compte est suspendu. Contactez le restaurant.');
        }

        Auth::login($utilisateur);
        $requete->session()->regenerate();

        // Les clients n'ont pas accès au back-office
        if ($utilisateur->role === 'Client') {
            return redirect()->intended('/');
        }

        return redirect()->intended(route('menu.liste'));
    }

    // Ferme la session
    public function deconnecter(Request $requete)
    {
        Auth::logout();

        $requete->session()->invalidate();
        $requete->session()->regenerateToken();

        return redirect()->route('accueil');
    }
}
