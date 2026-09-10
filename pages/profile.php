<?php
/*
    Fichier : pages/profile.php
    Rôle    : afficher et modifier le profil de l'utilisateur connecté.
    L'affichage s'adapte au type d'utilisateur :
        - Admin     → fiche administrateur + statistiques globales
        - Professeur → fiche prof + ses cours/réservations
        - Étudiant  → fiche étudiant + ses réservations
*/

require_once "../auth/guard.php";
require_once "../config/database.php";

$userId = $_SESSION["id"];

// Récupérer les infos complètes de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: ../auth/logout.php");
    exit;
}

// Statistiques personnelles
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(statut = 'confirmee')  AS confirmees,
        SUM(statut = 'en_attente') AS attente,
        SUM(statut = 'refusee')    AS refusees,
        SUM(statut = 'annulee')    AS annulees
    FROM reservations WHERE utilisateur_id = ?
");
$stmt->execute([$userId]);
$stats = $stmt->fetch();

// Pour l'admin : stats globales en plus
$globalStats = null;
if ($user["role"] === "admin") {
    $globalStats = [
        "total_users"   => $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn(),
        "total_profs"   => $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE type_client='prof'")->fetchColumn(),
        "total_etu"     => $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE type_client='etudiant'")->fetchColumn(),
        "total_salles"  => $pdo->query("SELECT COUNT(*) FROM salles")->fetchColumn(),
        "total_resa"    => $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn(),
        "en_attente"    => $pdo->query("SELECT COUNT(*) FROM reservations WHERE statut='en_attente'")->fetchColumn(),
    ];
}

// Dernières réservations de l'utilisateur
$stmt = $pdo->prepare("
    SELECT r.*, s.nom AS nom_salle
    FROM reservations r
    INNER JOIN salles s ON r.salle_id = s.id
    WHERE r.utilisateur_id = ?
    ORDER BY r.date_reservation DESC, r.heure_debut DESC
    LIMIT 5
");
$stmt->execute([$userId]);
$dernieres = $stmt->fetchAll();

// Définition du profil affiché
if ($user["role"] === "admin") {
    $profileIcon  = "👨‍💼";
    $profileLabel = "Administrateur";
    $profileColor = "admin";
} elseif ($user["type_client"] === "prof") {
    $profileIcon  = "👨‍🏫";
    $profileLabel = "Professeur";
    $profileColor = "prof";
} else {
    $profileIcon  = "🎓";
    $profileLabel = "Étudiant";
    $profileColor = "etudiant";
}

$pageTitle    = "Mon profil";
$pageHeading  = "Mon profil";
$pageSubtitle = "Gérer mes informations personnelles";

require_once "../includes/header.php";
?>

<?php if (isset($_GET["success"])): ?>
    <?php if ($_GET["success"] === "profile"): ?>
        <div class="alert alert-success">✅ Profil mis à jour avec succès.</div>
    <?php elseif ($_GET["success"] === "password"): ?>
        <div class="alert alert-success">✅ Mot de passe modifié avec succès.</div>
    <?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET["error"])): ?>
    <?php if ($_GET["error"] === "password"): ?>
        <div class="alert alert-error">⚠️ Mot de passe actuel incorrect ou nouveau mot de passe invalide.</div>
    <?php elseif ($_GET["error"] === "email"): ?>
        <div class="alert alert-error">⚠️ Cet email est déjà utilisé par un autre compte.</div>
    <?php elseif ($_GET["error"] === "vide"): ?>
        <div class="alert alert-error">⚠️ Tous les champs obligatoires doivent être remplis.</div>
    <?php endif; ?>
<?php endif; ?>

<!-- ============ EN-TÊTE DU PROFIL ============ -->
<section class="profile-banner profile-<?= $profileColor ?>">
    <div class="profile-avatar"><?= $profileIcon ?></div>
    <div class="profile-info">
        <h2><?= htmlspecialchars($user["nom"]) ?></h2>
        <p class="profile-role"><?= $profileLabel ?></p>
        <p class="profile-email">📧 <?= htmlspecialchars($user["email"]) ?></p>
        <?php if (!empty($user["departement"])): ?>
            <p class="profile-meta">🏢 <?= htmlspecialchars($user["departement"]) ?></p>
        <?php endif; ?>
        <?php if (!empty($user["telephone"])): ?>
            <p class="profile-meta">📞 <?= htmlspecialchars($user["telephone"]) ?></p>
        <?php endif; ?>
        <p class="profile-meta">
            📅 Membre depuis le <?= htmlspecialchars(date("d/m/Y", strtotime($user["cree_le"]))) ?>
        </p>
    </div>
</section>

<!-- ============ STATISTIQUES ============ -->
<?php if ($user["role"] === "admin" && $globalStats): ?>
    <h3 class="section-title">📊 Statistiques globales</h3>
    <section class="stats-grid">
        <div class="stat-card">
            <h3>Utilisateurs</h3>
            <p><?= (int)$globalStats["total_users"] ?></p>
            <small><?= (int)$globalStats["total_profs"] ?> profs, <?= (int)$globalStats["total_etu"] ?> étudiants</small>
        </div>
        <div class="stat-card">
            <h3>Salles</h3>
            <p><?= (int)$globalStats["total_salles"] ?></p>
            <small>salles disponibles</small>
        </div>
        <div class="stat-card">
            <h3>Réservations</h3>
            <p><?= (int)$globalStats["total_resa"] ?></p>
            <small><?= (int)$globalStats["en_attente"] ?> en attente</small>
        </div>
    </section>
<?php else: ?>
    <h3 class="section-title">📊 Mes statistiques</h3>
    <section class="stats-grid">
        <div class="stat-card">
            <h3>Total</h3>
            <p><?= (int)$stats["total"] ?></p>
            <small>réservations</small>
        </div>
        <div class="stat-card">
            <h3>Confirmées</h3>
            <p style="color:#166534;"><?= (int)$stats["confirmees"] ?></p>
            <small>validées par l'admin</small>
        </div>
        <div class="stat-card">
            <h3>En attente</h3>
            <p style="color:#92400e;"><?= (int)$stats["attente"] ?></p>
            <small>en cours de validation</small>
        </div>
        <div class="stat-card">
            <h3>Refusées/Annulées</h3>
            <p style="color:#991b1b;"><?= (int)$stats["refusees"] + (int)$stats["annulees"] ?></p>
            <small><?= (int)$stats["refusees"] ?> refusées, <?= (int)$stats["annulees"] ?> annulées</small>
        </div>
    </section>
<?php endif; ?>

<!-- ============ DERNIÈRES RÉSERVATIONS ============ -->
<?php if (!empty($dernieres)): ?>
    <h3 class="section-title">🗂️ Mes dernières réservations</h3>
    <section class="card">
        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Salle</th>
                    <th>Date</th>
                    <th>Horaire</th>
                    <th>Motif</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($dernieres as $r): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r["nom_salle"]) ?></strong></td>
                    <td><?= htmlspecialchars(date("d/m/Y", strtotime($r["date_reservation"]))) ?></td>
                    <td><?= htmlspecialchars(substr($r["heure_debut"], 0, 5)) ?> → <?= htmlspecialchars(substr($r["heure_fin"], 0, 5)) ?></td>
                    <td><?= htmlspecialchars($r["motif"] ?? "—") ?></td>
                    <td><span class="badge <?= htmlspecialchars($r["statut"]) ?>"><?= htmlspecialchars($r["statut"]) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <p style="text-align:center; margin-top:15px;">
            <a href="index.php" class="btn btn-edit" style="text-decoration:none;">Voir toutes mes réservations</a>
        </p>
    </section>
<?php endif; ?>

<!-- ============ FORMULAIRE DE MODIFICATION ============ -->
<h3 class="section-title">✏️ Modifier mes informations</h3>
<section class="card">

    <form action="../actions/profile_update.php" method="POST" class="form">

        <label>Nom complet</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($user["nom"]) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" required>

        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= htmlspecialchars($user["telephone"] ?? '') ?>">

        <label>Département</label>
        <input type="text" name="departement" value="<?= htmlspecialchars($user["departement"] ?? '') ?>">

        <label>Bio / À propos de moi</label>
        <textarea name="bio" placeholder="Quelques mots sur vous..."><?= htmlspecialchars($user["bio"] ?? '') ?></textarea>

        <button type="submit" class="btn-submit">💾 Mettre à jour mon profil</button>

    </form>

</section>

<!-- ============ CHANGER MOT DE PASSE ============ -->
<h3 class="section-title">🔒 Changer mon mot de passe</h3>
<section class="card">

    <form action="../actions/password_update.php" method="POST" class="form">

        <label>Mot de passe actuel</label>
        <input type="password" name="ancien" required>

        <label>Nouveau mot de passe</label>
        <input type="password" name="nouveau" required minlength="4">

        <label>Confirmer le nouveau mot de passe</label>
        <input type="password" name="confirmation" required minlength="4">

        <button type="submit" class="btn-submit">🔐 Changer mon mot de passe</button>

    </form>

</section>

<?php require_once "../includes/footer.php"; ?>
