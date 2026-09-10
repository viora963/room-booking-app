<?php
/*
    Fichier : pages/salle_edit.php
    Rôle    : modifier une salle (admin uniquement).
*/

require_once "../auth/guard_admin.php";
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $pdo->prepare("SELECT * FROM salles WHERE id = ?");
$stmt->execute([$id]);
$salle = $stmt->fetch();

if (!$salle) {
    header("Location: salles.php");
    exit;
}

$pageTitle    = "Modifier la salle";
$pageHeading  = "Modifier la salle";
$pageSubtitle = htmlspecialchars($salle["nom"]);

require_once "../includes/header.php";
?>

<section class="card">

    <?php if (isset($_GET["error"]) && $_GET["error"] === "vide"): ?>
        <div class="alert alert-error">⚠️ Tous les champs obligatoires doivent être remplis.</div>
    <?php endif; ?>

    <form action="../actions/salle_update.php" method="POST" class="form">

        <input type="hidden" name="id" value="<?= (int)$salle["id"] ?>">

        <label>Nom de la salle</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($salle["nom"]) ?>" required>

        <label>Capacité</label>
        <input type="number" name="capacite" min="1" max="500"
               value="<?= (int)$salle["capacite"] ?>" required>

        <label>Localisation</label>
        <input type="text" name="localisation" value="<?= htmlspecialchars($salle["localisation"] ?? '') ?>">

        <label>Type de salle</label>
        <select name="type_salle" required>
            <?php foreach (["cours" => "📚 Salle de cours", "tp" => "💻 Salle de TP",
                            "reunion" => "🤝 Salle de réunion", "amphi" => "🎤 Amphithéâtre"] as $val => $label): ?>
                <option value="<?= $val ?>" <?= $salle["type_salle"] === $val ? "selected" : "" ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Équipements</label>
        <textarea name="equipements"><?= htmlspecialchars($salle["equipements"] ?? '') ?></textarea>

        <div class="form-buttons">
            <a href="salles.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer</button>
        </div>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
