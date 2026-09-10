<?php
/*
    Fichier : pages/salles.php
    Rôle    : afficher la liste des salles.
    - Tous les utilisateurs peuvent consulter les salles
    - L'admin peut ajouter, modifier, supprimer
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$isAdmin = ($_SESSION["role"] === "admin");

$salles = $pdo->query("SELECT * FROM salles ORDER BY nom")->fetchAll();

$pageTitle    = "Salles";
$pageHeading  = "RoomBook";
$pageSubtitle = "Salles disponibles";

require_once "../includes/header.php";
?>

<section class="card">

    <div class="card-header">
        <h2>🏛️ Liste des salles</h2>
        <?php if ($isAdmin): ?>
            <a href="salle_create.php" class="btn-submit" style="text-decoration:none; padding:10px 16px; display:inline-block;">
                + Ajouter une salle
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <?php if ($_GET["success"] === "ajout"): ?>
            <div class="alert alert-success">✅ Salle ajoutée avec succès.</div>
        <?php elseif ($_GET["success"] === "modification"): ?>
            <div class="alert alert-success">✅ Salle modifiée avec succès.</div>
        <?php elseif ($_GET["success"] === "suppression"): ?>
            <div class="alert alert-success">✅ Salle supprimée avec succès.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="rooms-grid">
        <?php foreach ($salles as $s): ?>
            <?php
                $icons = ["cours" => "📚", "tp" => "💻", "reunion" => "🤝", "amphi" => "🎤"];
                $icon  = $icons[$s["type_salle"]] ?? "🚪";
            ?>
            <div class="room-card">
                <div class="room-icon"><?= $icon ?></div>
                <h3><?= htmlspecialchars($s["nom"]) ?></h3>
                <p class="room-location">📍 <?= htmlspecialchars($s["localisation"] ?? "—") ?></p>
                <p class="room-capacity">👥 Capacité : <strong><?= (int)$s["capacite"] ?></strong> personnes</p>
                <p class="room-type">Type : <span class="badge confirmee"><?= htmlspecialchars(ucfirst($s["type_salle"])) ?></span></p>
                <?php if (!empty($s["equipements"])): ?>
                    <p class="room-equip">🔧 <?= htmlspecialchars($s["equipements"]) ?></p>
                <?php endif; ?>

                <div class="room-actions">
                    <a href="create.php" class="btn btn-edit">Réserver</a>
                    <?php if ($isAdmin): ?>
                        <a href="salle_edit.php?id=<?= (int)$s["id"] ?>" class="btn btn-secondary">Modifier</a>
                        <form method="POST" action="../actions/salle_delete.php"
                              onsubmit="return confirm('Supprimer cette salle ? Toutes les réservations associées seront supprimées.');"
                              style="display:inline;">
                            <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</section>

<?php require_once "../includes/footer.php"; ?>
