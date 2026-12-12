@extends('layouts.bo')
@section('titre', 'Gestion du menu')
@section('contenu')
<header class="top">
    <small>ADMINISTRATION</small>
    <h1>Gestion du menu</h1>
    <p>
        {{ $estAdmin
            ? 'Ajoutez, modifiez et gérez les plats.'
            : 'Gérez la disponibilité des plats.' }}
    </p>
</header>

<section class="card">
    {{-- Messages de succès et d'erreur --}}
    @if(session('succes'))
        <div class="flash ok">
            <strong>✓ Succès</strong>
            <p>{{ session('succes') }}</p>
        </div>
    @endif
    @if(session('erreur'))
        <div class="flash err">
            <strong>✕ Erreur</strong>
            <p>{{ session('erreur') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div class="flash err">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $messageErreur)
                    <li>{{ $messageErreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($estAdmin)
        <button type="button" class="btn primary" onclick="ouvrirModale('modaleAjout')">
            + Ajouter un plat
        </button>
    @endif

    {{-- Recherche et filtre par catégorie --}}
    <form method="GET" action="{{ route('menu.liste') }}" class="bar">
        <input
            type="search"
            name="recherche"
            value="{{ $recherche }}"
            placeholder="Rechercher un plat..."
        >
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" {{ $categorieId == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn primary">Rechercher</button>
        <a href="{{ route('menu.liste') }}" class="btn ghost">Réinitialiser</a>
    </form>

    {{-- Tableau des plats --}}
    @if($plats->isEmpty())
        <p class="empty">Aucun plat trouvé.</p>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Disponibilité</th>
                        @if($estAdmin)
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($plats as $plat)
                        <tr>
                            <td>
                                @if($plat->photo)
                                    <img
                                        class="thumb"
                                        src="{{ asset('uploads/plats/' . $plat->photo) }}"
                                        alt="{{ $plat->nom }}"
                                    >
                                @else
                                    <span class="thumb">
                                        {{ mb_strtoupper(mb_substr($plat->nom, 0, 1)) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $plat->nom }}</strong>
                                <p class="muted">{{ $plat->description }}</p>
                            </td>
                            <td>{{ $plat->categorie->nom ?? 'Sans catégorie' }}</td>
                            <td>{{ $plat->prix_formate }}</td>
                            <td>
                                <form method="POST" action="{{ route('plats.disponibilite', $plat) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn {{ $plat->disponible ? 'available' : 'unavailable' }}"
                                    >
                                        {{ $plat->disponible ? 'Disponible' : 'Indisponible' }}
                                    </button>
                                </form>
                            </td>
                            @if($estAdmin)
                                <td class="actions">
                                    <button
                                        type="button"
                                        class="btn ghost"
                                        onclick="ouvrirModaleModification(
                                            {{ $plat->id }},
                                            {{ Js::from($plat->nom) }},
                                            {{ Js::from($plat->description) }},
                                            {{ Js::from($plat->prix_saisie) }},
                                            {{ Js::from($plat->categorie_id) }},
                                            {{ Js::from((bool) $plat->disponible) }}
                                        )"
                                    >
                                        Modifier
                                    </button>
                                    <form
                                        method="POST"
                                        action="{{ route('plats.supprimer', $plat) }}"
                                        onsubmit="return confirm('Voulez-vous supprimer ce plat ?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn danger">Supprimer</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

@if($estAdmin)
    {{-- Fenêtre d'ajout --}}
    <div class="modal" id="modaleAjout">
        <div class="dlg">
            <h2>Ajouter un plat</h2>
            <form method="POST" action="{{ route('plats.enregistrer') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type_formulaire" value="ajout">

                <label for="nom">Nom du plat</label>
                <input
                    id="nom"
                    type="text"
                    name="nom"
                    maxlength="60"
                    value="{{ old('nom') }}"
                    class="@error('nom') is-invalid @enderror"
                    required
                >
                @error('nom')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    maxlength="150"
                    class="@error('description') is-invalid @enderror"
                >{{ old('description') }}</textarea>
                @error('description')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label for="prix">Prix (DH)</label>
                <input
                    id="prix"
                    type="number"
                    name="prix"
                    value="{{ old('prix') }}"
                    step="0.01"
                    min="0"
                    class="@error('prix') is-invalid @enderror"
                    required
                >
                @error('prix')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label for="categorie_id">Catégorie</label>
                <select
                    id="categorie_id"
                    name="categorie_id"
                    class="@error('categorie_id') is-invalid @enderror"
                    required
                >
                    <option value="">Choisir une catégorie</option>
                    @foreach($categories as $categorie)
                        <option
                            value="{{ $categorie->id }}"
                            {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}
                        >
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label for="photo">Photo</label>
                <input
                    id="photo"
                    type="file"
                    name="photo"
                    accept="image/*"
                    class="@error('photo') is-invalid @enderror"
                >
                @error('photo')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <label class="check-label">
                    <input
                        type="checkbox"
                        name="disponible"
                        value="1"
                        {{ old('type_formulaire') === 'ajout' ? (old('disponible') ? 'checked' : '') : 'checked' }}
                    >
                    Disponible
                </label>

                <div class="foot">
                    <button type="button" class="btn ghost" onclick="fermerModale('modaleAjout')">
                        Annuler
                    </button>
                    <button type="submit" class="btn primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Fenêtre de modification --}}
    <div class="modal" id="modaleModification">
        <div class="dlg">
            <h2>Modifier un plat</h2>
            <form method="POST" id="formulaireModification" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="type_formulaire" value="modification">
                <input type="hidden" name="id_modification" id="modifId">

                <label for="modifNom">Nom du plat</label>
                <input type="text" name="nom" id="modifNom" maxlength="60" required>

                <label for="modifDescription">Description</label>
                <textarea name="description" id="modifDescription" maxlength="150"></textarea>

                <label for="modifPrix">Prix (DH)</label>
                <input type="number" name="prix" id="modifPrix" step="0.01" min="0" required>

                <label for="modifCategorie">Catégorie</label>
                <select name="categorie_id" id="modifCategorie" required>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                    @endforeach
                </select>

                <label for="modifPhoto">Nouvelle photo</label>
                <input type="file" name="photo" id="modifPhoto" accept="image/*">

                <label class="check-label">
                    <input type="checkbox" name="disponible" id="modifDisponible" value="1">
                    Disponible
                </label>

                <div class="foot">
                    <button type="button" class="btn ghost" onclick="fermerModale('modaleModification')">
                        Annuler
                    </button>
                    <button type="submit" class="btn primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
@endif

@if($estAdmin && $errors->any())
<script>
    // Après une erreur de validation, on rouvre la bonne fenêtre
    // (les fonctions viennent de app.js, chargé en fin de page)
    window.addEventListener('DOMContentLoaded', function () {
        @if(old('type_formulaire') === 'ajout')
            ouvrirModale('modaleAjout');
        @elseif(old('type_formulaire') === 'modification' && old('id_modification'))
            ouvrirModaleModification(
                {{ (int) old('id_modification') }},
                {{ Js::from(old('nom')) }},
                {{ Js::from(old('description')) }},
                {{ Js::from(old('prix')) }},
                {{ Js::from(old('categorie_id')) }},
                {{ Js::from((bool) old('disponible', false)) }}
            );
        @endif
    });
</script>
@endif
@endsection
