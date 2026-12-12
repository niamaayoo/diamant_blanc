<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Plat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PlatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');
        $categoryId = $request->input('cat');

        $query = Plat::with('categorie');

        if ($categoryId) {
            $query->where('categorie_id', $categoryId);
        }

        if ($search) {
            $query->where('nom', 'like', '%' . $search . '%');
        }

        $plats = $query->orderBy('nom')->get();

        return view('plats.index', [
            'plats' => $plats,
            'cats' => Categorie::orderBy('ordre')->get(),
            'q' => $search,
            'cat' => $categoryId,
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'disponible' => 'nullable|boolean',
        ], [
            'nom.required' => 'Le nom du plat est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix doit être positif.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'Formats acceptés : JPG, JPEG, PNG et WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        try {
            $photoName = null;

            if ($request->hasFile('photo')) {
                $folder = public_path('uploads/plats');

                if (!file_exists($folder)) {
                    mkdir($folder, 0755, true);
                }

                $image = $request->file('photo');
                $photoName = $image->hashName();
                $image->move($folder, $photoName);
            }

            Plat::create([
                'nom' => $validated['nom'],
                'description' => $validated['description'] ?? null,
                'prix' => $validated['prix'],
                'categorie_id' => $validated['categorie_id'],
                'photo' => $photoName,
                'disponible' => $request->boolean('disponible'),
            ]);

            return redirect()->route('menu.index')
                ->with('ok', 'Plat ajouté avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur ajout plat : ' . $e->getMessage());

            return back()->withInput()
                ->with('err', 'Une erreur est survenue lors de l’ajout du plat.');
        }
    }

    public function destroy(Plat $plat)
    {
        try {
            if ($plat->photo) {
                $path = public_path('uploads/plats/' . $plat->photo);

                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $plat->delete();

            return redirect()->route('menu.index')
                ->with('ok', 'Plat supprimé avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur suppression plat : ' . $e->getMessage());

            return back()->with('err', 'Erreur lors de la suppression du plat.');
        }
    }

    public function edit(Plat $plat)
    {
        return view('plats.edit', [
            'plat' => $plat,
            'cats' => Categorie::orderBy('ordre')->get(),
        ]);
    }

    public function update(Request $request, Plat $plat)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'disponible' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nom.required' => 'Le nom du plat est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.numeric' => 'Le prix doit être un nombre.',
            'prix.min' => 'Le prix doit être positif.',
            'categorie_id.required' => 'Veuillez choisir une catégorie.',
            'categorie_id.exists' => 'La catégorie sélectionnée est invalide.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'Formats acceptés : JPG, JPEG, PNG et WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        try {
            $validated['disponible'] = $request->boolean('disponible');

            if ($request->hasFile('photo')) {
                $folder = public_path('uploads/plats');

                if (!file_exists($folder)) {
                    mkdir($folder, 0755, true);
                }

                if ($plat->photo && file_exists($folder . '/' . $plat->photo)) {
                    unlink($folder . '/' . $plat->photo);
                }

                $image = $request->file('photo');
                $photoName = $image->hashName();
                $image->move($folder, $photoName);

                $validated['photo'] = $photoName;
            }

            $plat->update($validated);

            return redirect()->route('menu.index')
                ->with('ok', 'Plat modifié avec succès !');
        } catch (\Exception $e) {
            Log::error('Erreur modification plat : ' . $e->getMessage());

            return back()->withInput()
                ->with('err', 'Erreur lors de la modification du plat.');
        }
    }

    public function toggle(Plat $plat)
    {
        try {
            $plat->update([
                'disponible' => !$plat->disponible,
            ]);

            return back()->with('ok', 'Disponibilité modifiée.');
        } catch (\Exception $e) {
            Log::error('Erreur disponibilité plat : ' . $e->getMessage());

            return back()->with('err', 'Erreur lors du changement de disponibilité.');
        }
    }
}
