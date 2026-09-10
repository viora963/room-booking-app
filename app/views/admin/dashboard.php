<?php
require_once "../../core/auth.php";
requireAdmin();

require_once "../../controllers/AdminController.php";

$admin = new AdminController();

$totalUsers = $admin->countUsers();
$totalRooms = $admin->countRooms();
$totalReservations = $admin->countReservations();
$pendingReservations = $admin->countPendingReservations();

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
?>

<div class="card">
    <h2>Dashboard administrateur</h2>
    <p>Vue générale de RoomBook.</p>
</div>

<div class="card">
    <h3>Utilisateurs</h3>
    <p><?= $totalUsers ?></p>
</div>

<div class="card">
    <h3>Salles</h3>
    <p><?= $totalRooms ?></p>
</div>

<div class="card">
    <h3>Réservations</h3>
    <p><?= $totalReservations ?></p>
</div>

<div class="card">
    <h3>Demandes en attente</h3>
    <p><?= $pendingReservations ?></p>
</div>

<?php require_once "../layouts/footer.php"; ?>