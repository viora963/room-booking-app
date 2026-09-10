<?php
/*
    Fichier : pages/statistiques.php
    Rôle    : afficher des statistiques sur les réservations.
    - Admin : statistiques globales
    - Client : statistiques personnelles
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$isAdmin = ($_SESSION["role"] === "admin");
$userId  = $_SESSION["id"];

// Total réservations
if ($isAdmin) {
    $total = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
} else {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ?");
    $stmt->execute([$userId]);
    $total = $stmt->fetchColumn();
}

// Salle la plus réservée
if ($isAdmin) {
    $stmt = $pdo->query("
        SELECT s.nom, COUNT(*) AS total
        FROM reservations r
        JOIN salles s ON r.salle_id = s.id
        WHERE r.statut = 'confirmee'
        GROUP BY s.id
        ORDER BY total DESC
        LIMIT 1
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT s.nom, COUNT(*) AS total
        FROM reservations r
        JOIN salles s ON r.salle_id = s.id
        WHERE r.utilisateur_id = ?
        GROUP BY s.id
        ORDER BY total DESC
        LIMIT 1
    ");
    $stmt->execute([$userId]);
}
$salleTendance = $stmt->fetch();

// Heure la plus demandée
if ($isAdmin) {
    $stmt = $pdo->query("
        SELECT HOUR(heure_debut) AS heure, COUNT(*) AS total
        FROM reservations
        WHERE statut = 'confirmee'
        GROUP BY HOUR(heure_debut)
        ORDER BY total DESC
        LIMIT 1
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT HOUR(heure_debut) AS heure, COUNT(*) AS total
        FROM reservations
        WHERE utilisateur_id = ?
        GROUP BY HOUR(heure_debut)
        ORDER BY total DESC
        LIMIT 1
    ");
    $stmt->execute([$userId]);
}
$heureTendance = $stmt->fetch();

// Répartition par statut (pour graphique simple en CSS)
if ($isAdmin) {
    $repartition = $pdo->query("
        SELECT statut, COUNT(*) AS total
        FROM reservations
        GROUP BY statut
    ")->fetchAll();
} else {
    $stmt = $pdo->prepare("
        SELECT statut, COUNT(*) AS total
        FROM reservations
        WHERE utilisateur_id = ?
        GROUP BY statut
    ");
    $stmt->execute([$userId]);
    $repartition = $stmt->fetchAll();
}

// Pour l'admin : top utilisateurs
$topUsers = [];
if ($isAdmin) {
    $topUsers = $pdo->query("
        SELECT u.nom, u.email, u.type_client, COUNT(r.id) AS total
        FROM reservations r
        JOIN utilisateurs u ON r.utilisateur_id = u.id
        GROUP BY u.id
        ORDER BY total DESC
        LIMIT 10
    ")->fetchAll();
}

$pageTitle    = "Statistiques";
$pageHeading  = "📊 Statistiques";
$pageSubtitle = $isAdmin ? "Vue globale" : "Vos statistiques personnelles";

require_once "../includes/header.php";
?>

<section class="stats-grid">

    <div class="stat-card">
        <h3>Total réservations</h3>
        <p><?= (int)$total ?></p>
        <small><?= $isAdmin ? "toutes confondues" : "vos réservations" ?></small>
    </div>

    <div class="stat-card">
        <h3>Salle tendance</h3>
        <p><?= $salleTendance ? htmlspecialchars($salleTendance["nom"]) : "—" ?></p>
        <small>
            <?= $salleTendance ? (int)$salleTendance["total"] . " réservation(s)" : "Aucune donnée" ?>
        </small>
    </div>

    <div class="stat-card">
        <h3>Heure tendance</h3>
        <p>
            <?php if ($heureTendance): ?>
                <?= (int)$heureTendance["heure"] ?>h - <?= (int)$heureTendance["heure"] + 1 ?>h
            <?php else: ?>
                —
            <?php endif; ?>
        </p>
        <small>
            <?= $heureTendance ? (int)$heureTendance["total"] . " réservation(s)" : "Aucune donnée" ?>
        </small>
    </div>

</section>

<!-- Répartition par statut -->
<?php if (!empty($repartition)): ?>
<h3 class="section-title">📈 Répartition par statut</h3>
<section class="card">

    <?php
        $couleurs = [
            "en_attente" => "#f59e0b",
            "confirmee"  => "#16a34a",
            "refusee"    => "#dc2626",
            "annulee"    => "#6b7280",
        ];
        $labels = [
            "en_attente" => "En attente",
            "confirmee"  => "Confirmées",
            "refusee"    => "Refusées",
            "annulee"    => "Annulées",
        ];
        $totalRep = array_sum(array_column($repartition, 'total'));
    ?>

    <?php foreach ($repartition as $r): ?>
        <?php
            $pct = $totalRep > 0 ? round($r["total"] * 100 / $totalRep, 1) : 0;
            $color = $couleurs[$r["statut"]] ?? "#999";
        ?>
        <div class="bar-row">
            <div class="bar-label">
                <strong><?= htmlspecialchars($labels[$r["statut"]] ?? $r["statut"]) ?></strong>
                <span><?= (int)$r["total"] ?> (<?= $pct ?>%)</span>
            </div>
            <div class="bar-bg">
                <div class="bar-fill" style="width: <?= $pct ?>%; background-color: <?= $color ?>;"></div>
            </div>
        </div>
    <?php endforeach; ?>

</section>
<?php endif; ?>

<!-- Top utilisateurs (admin uniquement) -->
<?php if ($isAdmin && !empty($topUsers)): ?>
<h3 class="section-title">🏆 Top utilisateurs</h3>
<section class="card">
    <table>
        <thead>
            <tr>
                <th>Rang</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Type</th>
                <th>Réservations</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($topUsers as $i => $u): ?>
            <tr>
                <td>
                    <?php if ($i === 0): ?>🥇<?php elseif ($i === 1): ?>🥈<?php elseif ($i === 2): ?>🥉<?php else: ?><?= $i + 1 ?><?php endif; ?>
                </td>
                <td><strong><?= htmlspecialchars($u["nom"]) ?></strong></td>
                <td><?= htmlspecialchars($u["email"]) ?></td>
                <td>
                    <?php
                        $tLabels = ["prof" => "👨‍🏫 Prof", "etudiant" => "🎓 Étudiant", "autre" => "Autre"];
                        echo htmlspecialchars($tLabels[$u["type_client"]] ?? "—");
                    ?>
                </td>
                <td><strong><?= (int)$u["total"] ?></strong></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php endif; ?>

<?php require_once "../includes/footer.php"; ?>
