<?php
require_once "../../core/auth.php";
requireAdmin();

require_once "../../core/helpers.php";
require_once "../../controllers/ReservationController.php";

$reservationController = new ReservationController();

if (isset($_GET["confirm"])) {
    $reservationController->changeStatus($_GET["confirm"], "confirmee");
    header("Location: reservations.php");
    exit;
}

if (isset($_GET["cancel"])) {
    $reservationController->changeStatus($_GET["cancel"], "annulee");
    header("Location: reservations.php");
    exit;
}

if (isset($_GET["delete"])) {
    $reservationController->deleteReservation($_GET["delete"]);
    header("Location: reservations.php");
    exit;
}

$reservations = $reservationController->getAllReservations();

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="card">
    <h2>Gestion des réservations</h2>
</div>

<table>
    <thead>
        <tr>
            <th>Salle</th>
            <th>Utilisateur</th>
            <th>Date</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($reservations as $reservation) : ?>
            <tr>
                <td><?= htmlspecialchars($reservation["room_name"]) ?></td>
                <td><?= htmlspecialchars($reservation["user_name"]) ?></td>
                <td><?= formatDateFr($reservation["date_reservation"]) ?></td>
                <td><?= formatTime($reservation["heure_debut"]) ?></td>
                <td><?= formatTime($reservation["heure_fin"]) ?></td>
                <td><?= htmlspecialchars($reservation["motif"]) ?></td>
                <td><?= showStatusBadge($reservation["statut"]) ?></td>
                <td>
                    <a class="btn btn-add" href="?confirm=<?= $reservation["id"] ?>">Confirmer</a>
                    <a class="btn btn-edit" href="?cancel=<?= $reservation["id"] ?>">Annuler</a>
                    <a class="btn btn-delete" href="?delete=<?= $reservation["id"] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once "../layouts/footer.php"; ?>