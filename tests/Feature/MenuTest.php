<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Plat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    // Crée un utilisateur avec le rôle demandé
    private function creerUtilisateur(string $role, string $statut = 'Actif'): User
    {
        return User::create([
            'name' => $role,
            'email' => strtolower($role) . '@test.ma',
            'password' => 'Secret@123',
            'role' => $role,
            'statut' => $statut,
        ]);
    }

    // Crée un plat (et sa catégorie) pour les tests
    private function creerPlat(array $valeurs = []): Plat
    {
        $categorie = Categorie::firstOrCreate(['nom' => 'Plats'], ['ordre' => 1]);

        return Plat::create($valeurs + [
            'nom' => 'Tajine',
            'description' => 'Agneau',
            'prix' => 100,
            'disponible' => true,
            'categorie_id' => $categorie->id,
        ]);
    }

    public function test_la_page_de_connexion_s_affiche(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $this->get('/menu')->assertRedirect('/');
    }

    public function test_connexion_refusee_avec_un_mauvais_mot_de_passe(): void
    {
        $this->creerUtilisateur('Personnel');

        $this->post('/connexion', ['courriel' => 'personnel@test.ma', 'mot_de_passe' => 'faux'])
            ->assertSessionHas('erreur_connexion');

        $this->assertGuest();
    }

    public function test_un_compte_suspendu_ne_peut_pas_se_connecter(): void
    {
        $this->creerUtilisateur('Personnel', 'Suspendu');

        $this->post('/connexion', ['courriel' => 'personnel@test.ma', 'mot_de_passe' => 'Secret@123'])
            ->assertSessionHas('erreur_connexion');

        $this->assertGuest();
    }

    public function test_le_personnel_se_connecte_et_voit_le_menu(): void
    {
        $this->creerUtilisateur('Personnel');

        $this->post('/connexion', ['courriel' => 'personnel@test.ma', 'mot_de_passe' => 'Secret@123'])
            ->assertRedirect(route('menu.liste'));

        $this->get('/menu')->assertOk();
    }

    public function test_un_client_n_a_pas_acces_au_menu(): void
    {
        $this->actingAs($this->creerUtilisateur('Client'))
            ->get('/menu')
            ->assertOk();
    }

    public function test_le_personnel_peut_changer_la_disponibilite_mais_pas_creer(): void
    {
        $plat = $this->creerPlat();
        $personnel = $this->creerUtilisateur('Personnel');

        $this->actingAs($personnel)
            ->patch(route('plats.disponibilite', $plat))
            ->assertRedirect();
        $this->assertFalse($plat->fresh()->disponible);

        $this->actingAs($personnel)->post(route('plats.enregistrer'), [])->assertForbidden();
        $this->actingAs($personnel)->delete(route('plats.supprimer', $plat))->assertForbidden();
    }

    public function test_l_admin_peut_creer_un_plat_sans_description(): void
    {
        $categorie = Categorie::create(['nom' => 'Entrées', 'ordre' => 1]);

        $this->actingAs($this->creerUtilisateur('Administrateur'))
            ->post(route('plats.enregistrer'), [
                'nom' => 'Salade',
                'prix' => 45,
                'categorie_id' => $categorie->id,
            ])
            ->assertRedirect(route('menu.liste'));

        $this->assertDatabaseHas('plats', ['nom' => 'Salade']);
    }

    public function test_un_nom_en_double_dans_la_meme_categorie_est_refuse(): void
    {
        $plat = $this->creerPlat();

        $this->actingAs($this->creerUtilisateur('Administrateur'))
            ->post(route('plats.enregistrer'), [
                'nom' => 'Tajine',
                'prix' => 90,
                'categorie_id' => $plat->categorie_id,
            ])
            ->assertSessionHasErrors('nom');
    }

    public function test_un_nom_trop_long_est_refuse(): void
    {
        $plat = $this->creerPlat();

        $this->actingAs($this->creerUtilisateur('Administrateur'))
            ->post(route('plats.enregistrer'), [
                'nom' => str_repeat('a', 61),
                'prix' => 90,
                'categorie_id' => $plat->categorie_id,
            ])
            ->assertSessionHasErrors('nom');
    }

    public function test_l_admin_peut_modifier_et_supprimer_un_plat(): void
    {
        $plat = $this->creerPlat();
        $admin = $this->creerUtilisateur('Administrateur');

        $this->actingAs($admin)
            ->put(route('plats.mettre_a_jour', $plat), [
                'nom' => 'Tajine poulet',
                'prix' => 120,
                'categorie_id' => $plat->categorie_id,
                'description' => '',
            ])
            ->assertRedirect(route('menu.liste'));

        $this->assertDatabaseHas('plats', ['id' => $plat->id, 'nom' => 'Tajine poulet']);

        $this->actingAs($admin)
            ->delete(route('plats.supprimer', $plat))
            ->assertRedirect(route('menu.liste'));

        $this->assertDatabaseMissing('plats', ['id' => $plat->id]);
    }

    public function test_deconnexion(): void
    {
        $this->actingAs($this->creerUtilisateur('Personnel'))
            ->post('/deconnexion')
            ->assertRedirect(route('accueil'));

        $this->assertGuest();
    }
}
