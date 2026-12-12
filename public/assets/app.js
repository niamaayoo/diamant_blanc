// Ouvre une fenêtre modale à partir de son identifiant
function ouvrirModale(id) {
    document.getElementById(id).classList.add('open');
}

// Ferme une fenêtre modale
function fermerModale(id) {
    document.getElementById(id).classList.remove('open');
}

// Remplit la fenêtre de modification avec les données du plat, puis l'ouvre
function ouvrirModaleModification(id, nom, description, prix, categorie, disponible) {
    document.getElementById('formulaireModification').action = '/admin/plats/' + id;
    document.getElementById('modifId').value = id;
    document.getElementById('modifNom').value = nom ?? '';
    document.getElementById('modifDescription').value = description ?? '';
    document.getElementById('modifPrix').value = prix ?? '';
    document.getElementById('modifCategorie').value = categorie ?? '';
    document.getElementById('modifDisponible').checked = Boolean(disponible);

    ouvrirModale('modaleModification');
}

// Un clic en dehors de la fenêtre la ferme
document.querySelectorAll('.modal').forEach(function (modale) {
    modale.addEventListener('click', function (evenement) {
        if (evenement.target === modale) {
            modale.classList.remove('open');
        }
    });
});
