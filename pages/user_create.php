<?php
/*
    Fichier : pages/user_create.php
    Rôle    : créer un utilisateur (admin uniquement).
*/

require_once "../auth/guard_admin.php";
require_once "../config/database.php";

$pageTitle    = "Ajouter un utilisateur";
$pageHeading  = "Nouvel utilisateur";
$pageSubtitle = "Ajouter un compte au système";

require_once "../includes/header.php";
?>

<section class="card">

    <?php if (isset($_GET["error"])): ?>
        <?php if ($_GET["error"] === "vide"): ?>
            <div class="alert alert-error">⚠️ Tous les champs obligatoires doivent être remplis.</div>
        <?php elseif ($_GET["error"] === "email"): ?>
            <div class="alert alert-error">⚠️ Email invalide ou déjà utilisé.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="../actions/user_store.php" method="POST" class="form">

        <label>Nom complet</label>
        <input type="text" name="nom" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required minlength="4">

        <label>Rôle</label>
        <select name="role" id="roleSelect" required onchange="toggleTypeField()">
            <option value="client" selected>Client</option>
            <option value="admin">Administrateur</option>
        </select>

        <div id="typeField">
            <label>Type de client</label>
            <select name="type_client">
                <option value="etudiant">🎓 Étudiant</option>
                <option value="prof">👨‍🏫 Professeur</option>
                <option value="autre">Autre</option>
            </select>
        </div>

        <label>Département</label>
        <input type="text" name="departement" placeholder="Ex: Informatique">

        <label>Téléphone</label>
        <input type="text" name="telephone" placeholder="Ex: 0612345678">

        <div class="form-buttons">
            <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Créer l'utilisateur</button>
        </div>

    </form>

</section>

<script>
function toggleTypeField() {
    var role = document.getElementById("roleSelect").value;
    document.getElementById("typeField").style.display = (role === "client") ? "block" : "none";
}
</script>

<?php require_once "../includes/footer.php"; ?>
