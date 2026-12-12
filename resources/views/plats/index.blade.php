@extends('layouts.bo')
@section('title', 'Gestion du menu')
@section('content')
<header class="top">
    <small>ADMINISTRATION</small>
    <h1>Gestion du menu</h1>
    <p>
        {{ $isAdmin
            ? 'Ajoutez, modifiez et gérez les plats.'
            : 'Gérez la disponibilité des plats.' }}
    </p>
</header>
<section class="card">
    @if(session('ok'))
        <div class="flash ok">
            <strong>✓ Succès</strong>
            <p>{{ session('ok') }}</p>
        </div>
    @endif
    @if(session('err'))
        <div class="flash err">
            <strong>✕ Erreur</strong>
            <p>{{ session('err') }}</p>
        </div>
    @endif
    @if($errors->any())
        <div class="flash err">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul>
                @foreach($errors->all() as $err_msg)
                    <li>{{ $err_msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if($isAdmin)
        <button type="button" class="btn primary" onclick="openModal('addModal')">
            + Ajouter un plat
        </button>
    @endif
    <form method="GET" action="{{ route('menu.index') }}" class="bar">
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Rechercher un plat..."
        >
        <select name="cat">
            <option value="">Toutes les catégories</option>
            @foreach($cats as $cat_item)
                <option value="{{ $cat_item->id }}" {{ $cat == $cat_item->id ? 'selected' : '' }}>
                    {{ $cat_item->nom }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn primary">Rechercher</button>
        <a href="{{ route('menu.index') }}" class="btn ghost">Réinitialiser</a>
    </form>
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
                        @if($isAdmin)
                            <th>Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($plats as $dish)
                        <tr>
                            <td>
                                @if($dish->photo)
                                    <img
                                        class="thumb"
                                        src="{{ asset('uploads/plats/' . $dish->photo) }}"
                                        alt="{{ $dish->nom }}"
                                    >
                                @else
                                    <span class="thumb">
                                        {{ mb_strtoupper(mb_substr($dish->nom, 0, 1)) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $dish->nom }}</strong>
                                <p class="muted">{{ $dish->description }}</p>
                            </td>
                            <td>{{ $dish->categorie->nom ?? 'Sans catégorie' }}</td>
                            <td>{{ $dish->prix_format }}</td>
                            <td>
                                <form method="POST" action="{{ route('plats.toggle', $dish) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="btn {{ $dish->disponible ? 'available' : 'unavailable' }}"
                                    >
                                        {{ $dish->disponible ? 'Disponible' : 'Indisponible' }}
                                    </button>
                                </form>
                            </td>
                            @if($isAdmin)
                                <td class="actions">
                                    <button
                                        type="button"
                                        class="btn ghost"
                                        onclick="openEditModal(
                                            {{ $dish->id }},
                                            {{ Js::from($dish->nom) }},
                                            {{ Js::from($dish->description) }},
                                            {{ Js::from($dish->prix_input) }},
                                            {{ Js::from($dish->categorie_id) }},
                                            {{ Js::from((bool) $dish->disponible) }}
                                        )"
                                    >
                                        Modifier
                                    </button>
                                    <form
                                        method="POST"
                                        action="{{ route('plats.destroy', $dish) }}"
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
@if($isAdmin)
    <div class="modal" id="addModal">
        <div class="dlg">
            <h2>Ajouter un plat</h2>
            <form method="POST" action="{{ route('plats.store') }}" enctype="multipart/form-data">
                @csrf
                <label for="nom">Nom du plat</label>
                <input
                    id="nom"
                    type="text"
                    name="nom"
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
                    @foreach($cats as $cat_item)
                        <option
                            value="{{ $cat_item->id }}"
                            {{ old('categorie_id') == $cat_item->id ? 'selected' : '' }}
                        >
                            {{ $cat_item->nom }}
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
                        {{ old('disponible', '1') == '1' ? 'checked' : '' }}
                    >
                    Disponible
                </label>
                <div class="foot">
                    <button type="button" class="btn ghost" onclick="closeModal('addModal')">
                        Annuler
                    </button>
                    <button type="submit" class="btn primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
    <div class="modal" id="editModal">
        <div class="dlg">
            <h2>Modifier un plat</h2>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <label for="editNom">Nom du plat</label>
                <input type="text" name="nom" id="editNom" required>
                <label for="editDescription">Description</label>
                <textarea name="description" id="editDescription"></textarea>
                <label for="editPrix">Prix (DH)</label>
                <input type="number" name="prix" id="editPrix" step="0.01" min="0" required>
                <label for="editCategorie">Catégorie</label>
                <select name="categorie_id" id="editCategorie" required>
                    @foreach($cats as $cat_item)
                        <option value="{{ $cat_item->id }}">{{ $cat_item->nom }}</option>
                    @endforeach
                </select>
                <label for="editPhoto">Nouvelle photo</label>
                <input type="file" name="photo" id="editPhoto" accept="image/*">
                <label class="check-label">
                    <input type="checkbox" name="disponible" id="editDisponible" value="1">
                    Disponible
                </label>
                <div class="foot">
                    <button type="button" class="btn ghost" onclick="closeModal('editModal')">
                        Annuler
                    </button>
                    <button type="submit" class="btn primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
@endif
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('show');
    }

    function openEditModal(id, name, description, price, categoryId, isAvailable) {
        document.getElementById('editNom').value = name;
        document.getElementById('editDescription').value = description ? description : '';
        document.getElementById('editPrix').value = price;
        document.getElementById('editCategorie').value = categoryId;
        document.getElementById('editDisponible').checked = Boolean(isAvailable);
        document.getElementById('editForm').action = '/plats/' + id;
        openModal('editModal');
    }

    document.querySelectorAll('.modal').forEach(function(m) {
        m.addEventListener('click', function(e) {
            if (e.target === m) {
                m.classList.remove('show');
            }
        });
    });

    @if($errors->any() && session('form_type') === 'add')
        openModal('addModal');
    @endif
    @if($errors->any() && session('form_type') === 'edit')
        openEditModal(
            {{ session('edit_id') }},
            {{ Js::from(old('nom')) }},
            {{ Js::from(old('description')) }},
            {{ Js::from(old('prix')) }},
            {{ Js::from(old('categorie_id')) }},
            {{ Js::from((bool) old('disponible', false)) }}
        );
    @endif
</script>
@endsection