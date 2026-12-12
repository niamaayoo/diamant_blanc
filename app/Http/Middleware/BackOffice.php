<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BackOffice
{
    /**
     * Protège les pages du back-office.
     * Niveau « personnel » (par défaut) : Personnel ou Administrateur.
     * Niveau « admin » : Administrateur uniquement.
     */
    public function handle(Request $requete, Closure $suivant, string $niveau = 'personnel'): Response
    {
        $utilisateur = $requete->user();

        if (!$utilisateur) {
            return redirect()->guest(route('accueil'));
        }

        if (!in_array($utilisateur->role, ['Personnel', 'Administrateur'], true)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($niveau === 'admin' && !$utilisateur->estAdmin()) {
            abort(403, 'Accès non autorisé.');
        }

        return $suivant($requete);
    }
}
