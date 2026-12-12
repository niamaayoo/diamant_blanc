
@extends('layouts.bo')

@section('title', 'Modifier un plat')

@section('content')

<header class="top">
    <small>ADMINISTRATION</small>
    <h1>Modifier un plat</h1>
</header>

<section class="card">

    <form method="POST"
        action="{{ route('plats.update', $plat) }}"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Nom du plat</label>
        <input type="text" name="nom"
            value="{{ old('nom', $plat->nom) }}" required>

        <label>Description</label>
        <textarea name="description">{{ old('description', $plat->description) }}</textarea>

        <label>Prix (DH)</label>
        <input type="number" name="prix"
            value="{{ old('prix', $plat->prix) }}"
            step="0.01" min="0" required>

        <label>Catégorie</label>
        <select name="categorie_id" required>
            @foreach($cats as $categorie)
                <option value="{{ $categorie->id }}"
                    @selected(old('categorie_id', $plat->categorie_id) == $categorie->id)>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>

        <label>Photo actuelle</label>

        @if($plat->photo)
            <img src="{{ asset('uploads/plats/' . $plat->photo) }}"
                alt="{{ $plat->nom }}" width="120">
        @endif

        <label>Nouvelle photo</label>
        <input type="file" name="photo" accept="image/*">

        <label class="check-label">
            <input type="checkbox" name="disponible" value="1"
                @checked(old('disponible', $plat->disponible))>
            Disponible
        </label>

        <div class="foot">

            <a href="{{ route('menu.index') }}" class="btn ghost">
                Annuler
            </a>

            <button type="submit" class="btn primary">
                Enregistrer
            </button>

        </div>

    </form>

</section>

@endsection
