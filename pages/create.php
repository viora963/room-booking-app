<?php
/*
    Fichier : pages/create.php
    Rôle    : formulaire d'ajout d'une réservation.
    - Un client crée toujours en statut "en_attente"
    - L'admin peut choisir le statut
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$stmt   = $pdo->query("SELECT * FROM salles ORDER BY nom");
$salles = $stmt->fetchAll();

$pageTitle    = "Nouvelle réservation";
$pageHeading  = "Nouvelle réservation";
$pageSubtitle = "Réserver une salle";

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
        <?php elseif ($_GET["error"] === "date"): ?>
            <div class="alert alert-error">⚠️ La date doit être aujourd'hui ou dans le futur.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="../actions/store.php" method="POST" class="form">

        <label>Salle</label>
        <select name="salle_id" required>
            <option value="">-- Choisir une salle --</option>
            <?php foreach ($salles as $salle): ?>
                <option value="<?= (int)$salle["id"] ?>">
                    <?= htmlspecialchars($salle["nom"]) ?>
                    (capacité <?= (int)$salle["capacite"] ?> —
                    <?= htmlspecialchars($salle["localisation"] ?? "") ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label>Date de réservation</label>
        <input type="date" name="date_reservation" min="<?= date('Y-m-d') ?>" required>

        <div class="form-row">
            <div>
                <label>Heure de début</label>
                <input type="time" name="heure_debut" required>
            </div>
            <div>
                <label>Heure de fin</label>
                <input type="time" name="heure_fin" required>
            </div>
        </div>

        <label>Responsable</label>
        <input type="text" name="responsable"
               value="<?= htmlspecialchars($_SESSION["nom"]) ?>" required>

        <label>Motif</label>
        <textarea name="motif" placeholder="Cours, TP, réunion, conférence..."></textarea>

        <?php if ($_SESSION["role"] === "admin"): ?>
            <label>Statut</label>
            <select name="statut" required>
                <option value="en_attente">En attente</option>
                <option value="confirmee" selected>Confirmée</option>
                <option value="refusee">Refusée</option>
                <option value="annulee">Annulée</option>
            </select>
        <?php else: ?>
            <input type="hidden" name="statut" value="en_attente">
            <div class="alert alert-info">
                ℹ️ Votre réservation sera soumise en attente de validation par un administrateur.
            </div>
        <?php endif; ?>

        <div class="form-buttons">
            <a href="index.php" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn-submit">💾 Enregistrer</button>
        </div>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
