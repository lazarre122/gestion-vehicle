<?php include '../layout.php'; ?>

<h2>Modifier Véhicule</h2>

<form action="" method="POST">
    <input type="hidden" name="id" value="<?= $vehicule['id'] ?>">
    <div class="mb-3">
        <label>Marque</label>
        <input type="text" name="marque" value="<?= $vehicule['marque'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Modèle</label>
        <input type="text" name="modele" value="<?= $vehicule['modele'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Année</label>
        <input type="number" name="annee" value="<?= $vehicule['annee'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Immatriculation</label>
        <input type="text" name="immatriculation" value="<?= $vehicule['immatriculation'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Couleur</label>
        <input type="text" name="couleur" value="<?= $vehicule['couleur'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Prix/Jour</label>
        <input type="number" step="0.01" name="prix_jour" value="<?= $vehicule['prix_jour'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Statut</label>
        <select name="statut" class="form-control">
            <option value="disponible" <?= $vehicule['statut']=='disponible'?'selected':'' ?>>Disponible</option>
            <option value="loué" <?= $vehicule['statut']=='loué'?'selected':'' ?>>Loué</option>
            <option value="maintenance" <?= $vehicule['statut']=='maintenance'?'selected':'' ?>>Maintenance</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Modifier</button>
</form>

<?php include '../layout_footer.php'; ?>
