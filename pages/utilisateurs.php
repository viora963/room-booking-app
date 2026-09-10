<?php
/*
    Fichier : pages/utilisateurs.php
    Rôle    : gérer les utilisateurs (admin uniquement).
*/

require_once "../auth/guard_admin.php";
require_once "../config/database.php";

$users = $pdo->query("
    SELECT u.*, COUNT(r.id) AS nb_reservations
    FROM utilisateurs u
    LEFT JOIN reservations r ON r.utilisateur_id = u.id
    GROUP BY u.id
    ORDER BY u.role, u.nom
")->fetchAll();

$pageTitle    = "Utilisateurs";
$pageHeading  = "RoomBook";
$pageSubtitle = "Gestion des utilisateurs";

require_once "../includes/header.php";
?>

<section class="card">

    <div class="card-header">
        <h2>👥 Liste des utilisateurs</h2>
        <a href="user_create.php" class="btn-submit" style="text-decoration:none; padding:10px 16px; display:inline-block;">
            + Ajouter un utilisateur
        </a>
    </div>

    <?php if (isset($_GET["success"])): ?>
        <?php if ($_GET["success"] === "ajout"): ?>
            <div class="alert alert-success">✅ Utilisateur ajouté.</div>
        <?php elseif ($_GET["success"] === "modification"): ?>
            <div class="alert alert-success">✅ Utilisateur modifié.</div>
        <?php elseif ($_GET["success"] === "suppression"): ?>
            <div class="alert alert-success">✅ Utilisateur supprimé.</div>
        <?php endif; ?>
    <?php endif; ?>

    <input type="text" id="searchInput" class="search-input" placeholder="🔍 Rechercher un utilisateur..." style="margin-bottom:15px;">

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Type</th>
                <th>Département</th>
                <th>Réservations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="reservationTable">
        <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= htmlspecialchars($u["nom"]) ?></strong></td>
                <td><?= htmlspecialchars($u["email"]) ?></td>
                <td>
                    <span class="badge <?= $u["role"] === "admin" ? "confirmee" : "en_attente" ?>">
                        <?= htmlspecialchars($u["role"]) ?>
                    </span>
                </td>
                <td>
                    <?php
                        $labels = ["prof" => "👨‍🏫 Professeur", "etudiant" => "🎓 Étudiant", "autre" => "Autre"];
                        echo htmlspecialchars($labels[$u["type_client"]] ?? "—");
                    ?>
                </td>
                <td><?= htmlspecialchars($u["departement"] ?? "—") ?></td>
                <td><?= (int)$u["nb_reservations"] ?></td>
                <td>
                    <div class="actions">
                        <a href="user_edit.php?id=<?= (int)$u["id"] ?>" class="btn btn-edit">Modifier</a>
                        <?php if ($u["id"] != $_SESSION["id"]): ?>
                            <form method="POST" action="../actions/user_delete.php"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?');"
                                  style="display:inline;">
                                <input type="hidden" name="id" value="<?= (int)$u["id"] ?>">
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        <?php else: ?>
                            <span class="muted">(vous)</span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

</section>

<?php require_once "../includes/footer.php"; ?>
