<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Plat;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Remplit la base avec des données de démonstration
    public function run(): void
    {
        foreach (['Entrées', 'Plats', 'Desserts', 'Boissons'] as $position => $nom) {
            Categorie::firstOrCreate(['nom' => $nom], ['ordre' => $position + 1]);
        }

        // nom, description, prix, disponible, catégorie
        $plats = [
            ['Carpaccio de bœuf', "Copeaux de parmesan, roquette, huile d'olive.", 85, true, 'Entrées'],
            ['Velouté de saison', 'Légumes de saison, crème fraîche.', 60, true, 'Entrées'],
            ['Filet de bœuf', "Beurre maître d'hôtel, pommes grenaille.", 195, true, 'Plats'],
            ["Tajine d'agneau", 'Pruneaux, amandes, semoule fine.', 170, false, 'Plats'],
            ['Risotto aux champignons', 'Riz arborio, cèpes, parmesan.', 140, true, 'Plats'],
            ['Fondant au chocolat', 'Cœur coulant, glace vanille.', 70, true, 'Desserts'],
            ['Tarte au citron', 'Meringue légère, zeste confit.', 65, true, 'Desserts'],
            ['Thé à la menthe', 'Thé vert, menthe fraîche.', 30, true, 'Boissons'],
        ];

        foreach ($plats as [$nom, $description, $prix, $disponible, $categorie]) {
            Plat::firstOrCreate(
                ['nom' => $nom, 'categorie_id' => Categorie::where('nom', $categorie)->value('id')],
                ['description' => $description, 'prix' => $prix, 'disponible' => $disponible]
            );
        }

        // Comptes de démonstration (à changer avant une mise en production)
        User::updateOrCreate(
            ['email' => 'admin@diamantblanc.ma'],
            ['name' => 'Admin Diamant', 'password' => 'Admin@2026', 'role' => 'Administrateur']
        );

        User::updateOrCreate(
            ['email' => 'staff@diamantblanc.ma'],
            ['name' => 'Staff Diamant', 'password' => 'Staff@2026', 'role' => 'Personnel']
        );
    }
}
