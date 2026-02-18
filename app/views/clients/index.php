<?php include '../layout.php'; ?>

<h2>Liste des clients</h2>
<a href="create.php" class="btn btn-success mb-2">Ajouter Client</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Adresse</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['nom'] ?></td>
            <td><?= $c['prenom'] ?></td>
            <td><?= $c['telephone'] ?></td>
            <td><?= $c['email'] ?></td>
            <td><?= $c['adresse'] ?></td>
            <td>
                <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../layout_footer.php'; ?>
