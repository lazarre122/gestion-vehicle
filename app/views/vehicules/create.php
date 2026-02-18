<?php include '../layout.php'; ?>

<h2>Ajouter un véhicule</h2>

<form action="" method="POST">
    <div class="mb-3">
        <label>Utilisateur Responsable</label>
        <input type="number" name="user_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Marque</label>
        <input type="text" name="marque" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Modèle</label>
        <input type="text" name="modele" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Année</label>
        <input type="number" name="annee" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Immatriculation</label>
        <input type="text" name="immatriculation" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Couleur</label>
        <input type="text" name="couleur" class="form-control">
    </div>
    <div class="mb-3">
        <label>Prix/Jour</label>
        <input type="number" step="0.01" name="prix_jour" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>

<?php include '../layout_footer.php'; ?>
