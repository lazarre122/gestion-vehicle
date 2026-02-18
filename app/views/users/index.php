<?php include '../layout.php'; ?>

<h2>Liste des utilisateurs</h2>
<a href="create.php" class="btn btn-success mb-2">Ajouter Utilisateur</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['nom'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                <a href="delete.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../layout_footer.php'; ?>
