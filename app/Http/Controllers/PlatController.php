<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PlatController extends Controller
{
    // Messages d'erreur communs à l'ajout et à la modification
    private function messages(): array
    {
        return [
            'nom.required' => 'Le nom du plat est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 60 caractères.',
            'nom.unique' => 'Ce plat existe déjà dans cette catégorie.',
            'description.max' => 'La description ne doit pas dépasser 150 caractères.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix doit être positif.',
            'prix.max' => 'Le prix est trop élevé.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'Formats acceptés : JPG, JPEG, PNG et WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }

    // Règles de validation (le nom doit être unique dans sa catégorie)
    private function regles(Request $requete, ?Plat $plat = null): array
    {
        $regleNom = Rule::unique('plats', 'nom')
            ->where('categorie_id', $requete->input('categorie_id'));

        if ($plat) {
            $regleNom->ignore($plat->id); // on ignore le plat en cours de modification
        }

        return [
            'nom' => ['required', 'string', 'max:60', $regleNom],
            'description' => 'nullable|string|max:150',
            'prix' => 'required|numeric|min:0|max:999999.99',
            'categorie_id' => 'required|exists:categories,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'disponible' => 'nullable|boolean',
        ];
    }

    // Enregistre la photo envoyée dans public/uploads/plats et renvoie son nom
    private function enregistrerPhoto(Request $requete): string
    {
        $dossier = public_path('uploads/plats');

        if (!file_exists($dossier)) {
            mkdir($dossier, 0755, true);
        }

        $image = $requete->file('photo');
        $nomPhoto = $image->hashName();
        $image->move($dossier, $nomPhoto);

        return $nomPhoto;
    }

    // Supprime une photo du disque si elle existe
    private function supprimerPhoto(?string $nomPhoto): void
    {
        if (!$nomPhoto) {
            return;
        }

        $chemin = public_path('uploads/plats/' . $nomPhoto);

        if (file_exists($chemin)) {
            unlink($chemin);
        }
    }

    // Liste des plats avec recherche par nom et filtre par catégorie
    public function liste(Request $requete)
    {
        $recherche = $requete->input('recherche');
        $categorieId = $requete->input('categorie');

        $requetePlats = Plat::with('categorie');

        if ($categorieId) {
            $requetePlats->where('categorie_id', $categorieId);
        }

        if ($recherche) {
            $requetePlats->where('nom', 'like', '%' . $recherche . '%');
        }

        return view('plats.liste', [
            'plats' => $requetePlats->orderBy('nom')->get(),
            'categories' => Categorie::orderBy('ordre')->get(),
            'recherche' => $recherche,
            'categorieId' => $categorieId,
            'estAdmin' => $requete->user()->estAdmin(),
        ]);
    }

    // Ajoute un nouveau plat
    public function enregistrer(Request $requete)
    {
        $donnees = $requete->validate($this->regles($requete), $this->messages());

        try {
            $nomPhoto = $requete->hasFile('photo') ? $this->enregistrerPhoto($requete) : null;

            Plat::create([
                'nom' => $donnees['nom'],
                'description' => $donnees['description'] ?? null,
                'prix' => $donnees['prix'],
                'categorie_id' => $donnees['categorie_id'],
                'photo' => $nomPhoto,
                'disponible' => $requete->boolean('disponible'),
            ]);

            return redirect()->route('menu.liste')
                ->with('succes', 'Plat ajouté avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur ajout plat : ' . $exception->getMessage());

            return back()->withInput()
                ->with('erreur', 'Une erreur est survenue lors de l’ajout du plat.');
        }
    }

    // Page de modification d'un plat
    public function modifier(Plat $plat)
    {
        return view('plats.modifier', [
            'plat' => $plat,
            'categories' => Categorie::orderBy('ordre')->get(),
        ]);
    }

    // Enregistre les modifications d'un plat
    public function mettreAJour(Request $requete, Plat $plat)
    {
        $donnees = $requete->validate($this->regles($requete, $plat), $this->messages());

        try {
            $donnees['disponible'] = $requete->boolean('disponible');

            if ($requete->hasFile('photo')) {
                $this->supprimerPhoto($plat->photo); // on remplace l'ancienne photo
                $donnees['photo'] = $this->enregistrerPhoto($requete);
            }

            $plat->update($donnees);

            return redirect()->route('menu.liste')
                ->with('succes', 'Plat modifié avec succès !');
        } catch (\Exception $exception) {
            Log::error('Erreur modification plat : ' . $exception->getMessage());

            return back()->withInput()
                ->with('erreur', 'Erreur lors de la modification du plat.');
        }
    }

    // Supprime un plat et sa photo
    public function supprimer(Plat $plat)
    {
        try {
            $this->supprimerPhoto($plat->photo);
            $plat->delete();

            return redirect()->route('menu.liste')
                ->with('succes', 'Plat supprimé avec succès.');
        } catch (\Exception $exception) {
            Log::error('Erreur suppression plat : ' . $exception->getMessage());

            return back()->with('erreur', 'Erreur lors de la suppression du plat.');
        }
    }

    // Passe un plat de « Disponible » à « Indisponible » (et inversement)
    public function basculerDisponibilite(Plat $plat)
    {
        try {
            $plat->update(['disponible' => !$plat->disponible]);

            return back()->with('succes', 'Disponibilité modifiée.');
        } catch (\Exception $exception) {
            Log::error('Erreur disponibilité plat : ' . $exception->getMessage());

            return back()->with('erreur', 'Erreur lors du changement de disponibilité.');
        }
    }
}
