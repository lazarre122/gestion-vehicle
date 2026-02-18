<?php include '../layout.php'; ?>

<h2>Liste des véhicules</h2>
<a href="create.php" class="btn btn-success mb-2">Ajouter Véhicule</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Marque</th>
            <th>Modèle</th>
            <th>Année</th>
            <th>Immatriculation</th>
            <th>Couleur</th>
            <th>Prix/Jour</th>
            <th>Statut</th>
            <th>Responsable</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($vehicules as $v): ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= $v['marque'] ?></td>
            <td><?= $v['modele'] ?></td>
            <td><?= $v['annee'] ?></td>
            <td><?= $v['immatriculation'] ?></td>
            <td><?= $v['couleur'] ?></td>
            <td><?= $v['prix_jour'] ?> $</td>
            <td><?= $v['statut'] ?></td>
            <td><?= $v['responsable'] ?></td>
            <td>
                <a href="edit.php?id=<?= $v['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                <a href="delete.php?id=<?= $v['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../layout_footer.php'; ?>
