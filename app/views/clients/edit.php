<?php include '../layout.php'; ?>

<h2>Modifier Client</h2>

<form action="" method="POST">
    <input type="hidden" name="id" value="<?= $client['id'] ?>">
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= $client['nom'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" value="<?= $client['prenom'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= $client['telephone'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="<?= $client['email'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>Adresse</label>
        <textarea name="adresse" class="form-control"><?= $client['adresse'] ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Modifier</button>
</form>

<?php include '../layout_footer.php'; ?>
