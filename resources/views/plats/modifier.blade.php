@extends('layouts.bo')

@section('titre', 'Modifier un plat')

@section('contenu')

<header class="top">
    <small>ADMINISTRATION</small>
    <h1>Modifier un plat</h1>
</header>

<section class="card">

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

    <form method="POST"
        action="{{ route('plats.mettre_a_jour', $plat) }}"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label for="nom">Nom du plat</label>
        <input type="text" id="nom" name="nom" maxlength="60"
            value="{{ old('nom', $plat->nom) }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="150">{{ old('description', $plat->description) }}</textarea>

        <label for="prix">Prix (DH)</label>
        <input type="number" id="prix" name="prix"
            value="{{ old('prix', $plat->prix_saisie) }}"
            step="0.01" min="0" required>

        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    @selected(old('categorie_id', $plat->categorie_id) == $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>

        @if($plat->photo)
            <label>Photo actuelle</label>
            <img src="{{ asset('uploads/plats/' . $plat->photo) }}"
                alt="{{ $plat->nom }}" width="120">
        @endif

        <label for="photo">Nouvelle photo</label>
        <input type="file" id="photo" name="photo" accept="image/*">

        <label class="check-label">
            <input type="checkbox" name="disponible" value="1"
                @checked(old('disponible', $plat->disponible))>
            Disponible
        </label>

        <div! class="foot">
            <a href="{{ route('menu.liste') }}" class="btn ghost">Annuler</a>
            <button type="submit" class="btn primary">Enregistrer</button>
        </div!>

    </form>

</section>

@endsection
