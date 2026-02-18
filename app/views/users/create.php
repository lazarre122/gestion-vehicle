<?php include '../layout.php'; ?>

<h2>Ajouter un utilisateur</h2>

<form action="" method="POST">
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rôle</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="agent" selected>Agent</option>
            <option value="client">Client</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>

<?php include '../layout_footer.php'; ?>
