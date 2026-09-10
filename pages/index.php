<?php
/*
    Fichier : pages/index.php
    Rôle    : tableau de bord — liste des réservations.
    - Admin     : voit toutes les réservations + peut tout modifier
    - Client    : voit uniquement ses propres réservations
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$isAdmin = ($_SESSION["role"] === "admin");

if ($isAdmin) {
    $sql = "
        SELECT
            r.*,
            s.nom AS nom_salle,
            u.nom AS nom_utilisateur,
            u.type_client
        FROM reservations r
        INNER JOIN salles s        ON r.salle_id = s.id
        LEFT  JOIN utilisateurs u  ON r.utilisateur_id = u.id
        ORDER BY r.date_reservation DESC, r.heure_debut DESC
    ";
    $stmt = $pdo->query($sql);
} else {
    $sql = "
        SELECT
            r.*,
            s.nom AS nom_salle,
            u.nom AS nom_utilisateur,
            u.type_client
        FROM reservations r
        INNER JOIN salles s        ON r.salle_id = s.id
        LEFT  JOIN utilisateurs u  ON r.utilisateur_id = u.id
        WHERE r.utilisateur_id = ?
        ORDER BY r.date_reservation DESC, r.heure_debut DESC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION["id"]]);
}

$reservations = $stmt->fetchAll();

$pageTitle    = "Réservations";
$pageHeading  = "RoomBook";
$pageSubtitle = $isAdmin ? "Toutes les réservations" : "Vos réservations";

require_once "../includes/header.php";
?>

<section class="card">

    <div class="card-header">
        <h2><?= $isAdmin ? "Toutes les réservations" : "Mes réservations" ?></h2>
        <input type="text" id="searchInput" class="search-input" placeholder="🔍 Rechercher...">
    </div>

    <?php if (isset($_GET["success"])): ?>
        <?php if ($_GET["success"] === "ajout"): ?>
            <div class="alert alert-success">✅ Réservation ajoutée avec succès.</div>
        <?php elseif ($_GET["success"] === "modification"): ?>
            <div class="alert alert-success">✅ Réservation modifiée avec succès.</div>
        <?php elseif ($_GET["success"] === "suppression"): ?>
            <div class="alert alert-success">✅ Réservation supprimée avec succès.</div>
        <?php elseif ($_GET["success"] === "statut"): ?>
            <div class="alert alert-success">✅ Statut mis à jour avec succès.</div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <div class="empty-state">
            <p>Aucune réservation pour le moment.</p>
            <a href="create.php" class="btn-submit" style="display:inline-block; text-decoration:none;">
                + Créer ma première réservation
            </a>
        </div>
    <?php else: ?>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <?php if ($isAdmin): ?>
                    <th>Utilisateur</th>
                    <th>Type</th>
                <?php endif; ?>
                <th>Salle</th>
                <th>Date</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Responsable</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="reservationTable">
        <?php foreach ($reservations as $r): ?>
            <tr>
                <?php if ($isAdmin): ?>
                    <td><?= htmlspecialchars($r["nom_utilisateur"] ?? "—") ?></td>
                    <td>
                        <?php
                            $typeLabels = ["prof" => "👨‍🏫 Prof", "etudiant" => "🎓 Étudiant", "autre" => "Autre"];
                            echo htmlspecialchars($typeLabels[$r["type_client"]] ?? "—");
                        ?>
                    </td>
                <?php endif; ?>
                <td><strong><?= htmlspecialchars($r["nom_salle"]) ?></strong></td>
                <td><?= htmlspecialchars(date("d/m/Y", strtotime($r["date_reservation"]))) ?></td>
                <td><?= htmlspecialchars(substr($r["heure_debut"], 0, 5)) ?></td>
                <td><?= htmlspecialchars(substr($r["heure_fin"], 0, 5)) ?></td>
                <td><?= htmlspecialchars($r["responsable"]) ?></td>
                <td><?= htmlspecialchars($r["motif"] ?? "—") ?></td>
                <td>
                    <span class="badge <?= htmlspecialchars($r["statut"]) ?>">
                        <?php
                            $statutLabels = [
                                "en_attente" => "En attente",
                                "confirmee"  => "Confirmée",
                                "refusee"    => "Refusée",
                                "annulee"    => "Annulée",
                            ];
                            echo htmlspecialchars($statutLabels[$r["statut"]] ?? $r["statut"]);
                        ?>
                    </span>
                </td>
                <td>
                    <div class="actions">
                        <?php
                            $peutModifier = $isAdmin || $r["utilisateur_id"] == $_SESSION["id"];
                        ?>
                        <?php if ($peutModifier): ?>
                            <a href="edit.php?id=<?= (int)$r["id"] ?>" class="btn btn-edit">Modifier</a>

                            <form method="POST" action="../actions/delete.php"
                                  onsubmit="return confirm('Supprimer cette réservation ?');"
                                  style="display:inline;">
                                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <?php endif; ?>

</section>

<?php require_once "../includes/footer.php"; ?>
