<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Les colonnes « email » et « password » gardent leur nom : Laravel les utilise pour l'authentification
#[Fillable(['name', 'email', 'password', 'role', 'statut'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // le mot de passe est haché automatiquement
        ];
    }

    // Vrai si l'utilisateur est administrateur
    public function estAdmin(): bool
    {
        return $this->role === 'Administrateur';
    }
}
