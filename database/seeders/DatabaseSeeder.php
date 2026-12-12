<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Plat;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    foreach (['Entrées', 'Plats', 'Desserts', 'Boissons'] as $i => $nom) {
        Categorie::firstOrCreate(['nom' => $nom], ['ordre' => $i + 1]);
    }
    foreach ([
        ['Carpaccio de bœuf', "Copeaux de parmesan, roquette, huile d'olive.", 85, 1, 'Entrées'],
        ['Velouté de saison', 'Légumes de saison, crème fraîche.', 60, 1, 'Entrées'],
        ['Filet de bœuf', "Beurre maître d'hôtel, pommes grenaille.", 195, 1, 'Plats'],
        ["Tajine d'agneau", 'Pruneaux, amandes, semoule fine.', 170, 0, 'Plats'],
        ['Risotto aux champignons', 'Riz arborio, cèpes, parmesan.', 140, 1, 'Plats'],
        ['Fondant au chocolat', 'Cœur coulant, glace vanille.', 70, 1, 'Desserts'],
        ['Tarte au citron', 'Meringue légère, zeste confit.', 65, 1, 'Desserts'],
        ['Thé à la menthe', 'Thé vert, menthe fraîche.', 30, 1, 'Boissons'],
    ] as [$nom, $desc, $prix, $dispo, $cat]) {
        Plat::firstOrCreate(
            ['nom' => $nom, 'categorie_id' => Categorie::where('nom', $cat)->value('id')],
            ['description' => $desc, 'prix' => $prix, 'disponible' => (bool) $dispo]
        );
    }
    User::updateOrCreate(['email' => 'admin@diamantblanc.ma'],
        ['name' => 'Admin Diamant', 'password' => 'Admin@2026', 'role' => 'Administrateur']);
    User::updateOrCreate(['email' => 'staff@diamantblanc.ma'],
        ['name' => 'Staff Diamant', 'password' => 'Staff@2026', 'role' => 'Personnel']);
}
}
