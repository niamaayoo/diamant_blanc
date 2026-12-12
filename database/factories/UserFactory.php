<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    // Mot de passe commun à tous les utilisateurs générés
    protected static ?string $motDePasse;

    // Valeurs par défaut d'un utilisateur de test
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$motDePasse ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    // Utilisateur dont l'e-mail n'est pas vérifié
    public function nonVerifie(): static
    {
        return $this->state(fn (array $attributs) => [
            'email_verified_at' => null,
        ]);
    }
}
