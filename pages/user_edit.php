<?php
/*
    Fichier : pages/user_edit.php
    Rôle    : modifier un utilisateur (admin uniquement).
*/

require_once "../auth/guard_admin.php";
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$u = $stmt->fetch();

if (!$u) {
    header("Location: utilisateurs.php");
    exit;
}

$pageTitle    = "Modifier l'utilisateur";
$pageHeading  = "Modifier l'utilisateur";
$pageSubtitle = htmlspecialchars($u["nom"]);

require_once "../includes/header.php";
?>

<section class="card">

    <?php if (isset($_GET["error"])): ?>
        <div class="alert alert-error">⚠️ Erreur lors de la modification.</div>
    <?php endif; ?>

    <form action="../actions/user_update.php" method="POST" class="form">

        <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">

        <label>Nom complet</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($u["nom"]) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($u["email"]) ?>" required>

        <label>Nouveau mot de passe <span class="muted">(laisser vide pour ne pas changer)</span></label>
        <input type="password" name="mot_de_passe" minlength="4">

        <label>Rôle</label>
        <select name="role" required>
            <option value="client" <?= $u["role"] === "client" ? "selected" : "" ?>>Client</option>
            <option value="admin"  <?= $u["role"] === "admin"  ? "selected" : "" ?>>Administrateur</option>
        </select>

        <label>Type de client</label>
        <select name="type_client">
            <option value="etudiant" <?= $u["type_client"] === "etudiant" ? "selected" : "" ?>>🎓 Étudiant</option>
            <option value="prof"     <?= $u["type_client"] === "prof"     ? "selected" : "" ?>>👨‍🏫 Professeur</option>
            <option value="autre"    <?= $u["type_client"] === "autre"    ? "selected" : "" ?>>Autre</option>
        </select>

        <label>Département</label>
        <input type="text" name="departement" value="<?= htmlspecialchars($u["departement"] ?? '') ?>">

        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= htmlspecialchars($u["telephone"] ?? '') ?>">

        <div class="form-buttons">
            <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer</button>
        </div>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
