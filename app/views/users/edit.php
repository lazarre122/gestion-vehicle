<?php include '../layout.php'; ?>

<h2>Modifier Utilisateur</h2>

<form action="" method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= $user['nom'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rôle</label>
        <select name="role" class="form-control">
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="agent" <?= $user['role']=='agent'?'selected':'' ?>>Agent</option>
            <option value="client" <?= $user['role']=='client'?'selected':'' ?>>Client</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Modifier</button>
</form>

<?php include '../layout_footer.php'; ?>
