<?php
/*
    Fichier : pages/edit.php
    Rôle    : modifier une réservation existante.
    - L'admin peut tout modifier
    - Un client ne peut modifier que ses propres réservations
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

// Récupérer la réservation
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    header("Location: index.php");
    exit;
}

// Vérifier le droit de modification
$isAdmin = ($_SESSION["role"] === "admin");
if (!$isAdmin && $reservation["utilisateur_id"] != $_SESSION["id"]) {
    header("Location: index.php");
    exit;
}

$salles = $pdo->query("SELECT * FROM salles ORDER BY nom")->fetchAll();

$pageTitle    = "Modifier la réservation";
$pageHeading  = "Modifier la réservation";
$pageSubtitle = "Modifier les informations existantes";

require_once "../includes/header.php";
?>

<section class="card">

    <?php if (isset($_GET["error"])): ?>
        <?php if ($_GET["error"] === "heure"): ?>
            <div class="alert alert-error">⚠️ L'heure de début doit être inférieure à l'heure de fin.</div>
        <?php elseif ($_GET["error"] === "conflit"): ?>
            <div class="alert alert-error">⚠️ Cette salle est déjà réservée dans ce créneau.</div>
        <?php elseif ($_GET["error"] === "statut"): ?>
            <div class="alert alert-error">⚠️ Le statut choisi est invalide.</div>
        <?php elseif ($_GET["error"] === "vide"): ?>
            <div class="alert alert-error">⚠️ Tous les champs obligatoires doivent être remplis.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="../actions/update.php" method="POST" class="form">

        <input type="hidden" name="id" value="<?= (int)$reservation["id"] ?>">

        <label>Salle</label>
        <select name="salle_id" required>
            <?php foreach ($salles as $salle): ?>
                <option value="<?= (int)$salle["id"] ?>"
                    <?= $salle["id"] == $reservation["salle_id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($salle["nom"]) ?>
                    (<?= htmlspecialchars($salle["localisation"] ?? "") ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date de réservation</label>
        <input type="date" name="date_reservation"
               value="<?= htmlspecialchars($reservation["date_reservation"]) ?>" required>

        <div class="form-row">
            <div>
                <label>Heure de début</label>
                <input type="time" name="heure_debut"
                       value="<?= htmlspecialchars(substr($reservation["heure_debut"], 0, 5)) ?>" required>
            </div>
            <div>
                <label>Heure de fin</label>
                <input type="time" name="heure_fin"
                       value="<?= htmlspecialchars(substr($reservation["heure_fin"], 0, 5)) ?>" required>
            </div>
        </div>

        <label>Responsable</label>
        <input type="text" name="responsable"
               value="<?= htmlspecialchars($reservation["responsable"]) ?>" required>

        <label>Motif</label>
        <textarea name="motif"><?= htmlspecialchars($reservation["motif"] ?? "") ?></textarea>

        <?php if ($isAdmin): ?>
            <label>Statut</label>
            <select name="statut" required>
                <option value="en_attente" <?= $reservation["statut"] === "en_attente" ? "selected" : "" ?>>En attente</option>
                <option value="confirmee"  <?= $reservation["statut"] === "confirmee"  ? "selected" : "" ?>>Confirmée</option>
                <option value="refusee"    <?= $reservation["statut"] === "refusee"    ? "selected" : "" ?>>Refusée</option>
                <option value="annulee"    <?= $reservation["statut"] === "annulee"    ? "selected" : "" ?>>Annulée</option>
            </select>
        <?php else: ?>
            <input type="hidden" name="statut" value="<?= htmlspecialchars($reservation["statut"]) ?>">
            <div class="alert alert-info">
                ℹ️ Statut actuel : <strong><?= htmlspecialchars($reservation["statut"]) ?></strong> (modifiable uniquement par un administrateur)
            </div>
        <?php endif; ?>

        <div class="form-buttons">
            <a href="index.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer les modifications</button>
        </div>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
