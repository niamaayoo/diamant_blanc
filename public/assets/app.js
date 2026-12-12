
function openModal(id) {
    document.getElementById(id).classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

function openEditModal(id, nom, description, prix, categorie, disponible) {
    document.getElementById('editForm').action = '/admin/plats/' + id;

    document.getElementById('editNom').value = nom;
    document.getElementById('editDescription').value = description ?? '';
    document.getElementById('editPrix').value = prix;
    document.getElementById('editCategorie').value = categorie;
    document.getElementById('editDisponible').checked = disponible;

    openModal('editModal');
}
