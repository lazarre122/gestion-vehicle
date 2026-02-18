<?php include '../layout.php'; ?>

<h2>Ajouter un client</h2>

<form action="" method="POST">
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" class="form-control">
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="telephone" class="form-control">
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>Adresse</label>
        <textarea name="adresse" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Ajouter</button>
</form>

<?php include '../layout_footer.php'; ?>
