<?php
/*
    Fichier : pages/salle_create.php
    Rôle    : formulaire d'ajout d'une salle (admin uniquement).
*/

require_once "../auth/guard_admin.php";
require_once "../config/database.php";

$pageTitle    = "Ajouter une salle";
$pageHeading  = "Nouvelle salle";
$pageSubtitle = "Ajouter une salle au catalogue";

require_once "../includes/header.php";
?>

<section class="card">

    <?php if (isset($_GET["error"]) && $_GET["error"] === "vide"): ?>
        <div class="alert alert-error">⚠️ Tous les champs obligatoires doivent être remplis.</div>
    <?php endif; ?>

    <form action="../actions/salle_store.php" method="POST" class="form">

        <label>Nom de la salle</label>
        <input type="text" name="nom" placeholder="Ex: Salle D" required>

        <label>Capacité (nombre de places)</label>
        <input type="number" name="capacite" min="1" max="500" placeholder="Ex: 30" required>

        <label>Localisation</label>
        <input type="text" name="localisation" placeholder="Ex: Bloc A, 1er étage">

        <label>Type de salle</label>
        <select name="type_salle" required>
            <option value="cours">📚 Salle de cours</option>
            <option value="tp">💻 Salle de TP</option>
            <option value="reunion">🤝 Salle de réunion</option>
            <option value="amphi">🎤 Amphithéâtre</option>
        </select>

        <label>Équipements</label>
        <textarea name="equipements" placeholder="Ex: Tableau, Projecteur, Climatisation"></textarea>

        <div class="form-buttons">
            <a href="salles.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer</button>
        </div>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
