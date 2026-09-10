<?php
/**
 * Tableau de bord administrateur.
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAdmin();

$stats = [
    'users'        => UserModel::count(),
    'rooms'        => RoomModel::count(),
    'reservations' => ReservationModel::count(),
    'pending'      => ReservationModel::countPending(),
];

$pageTitle   = 'Tableau de bord';
$currentPage = 'dashboard';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Bienvenue, <?= e(Auth::name()) ?> 👋</h2>
        <p class="subtitle">Vue d'ensemble de l'activité de RoomBook</p>
    </div>
</div>

<!-- Statistiques principales -->
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="stat-label">Utilisateurs</div>
            <div class="stat-value"><?= e($stats['users']) ?></div>
        </div>
    </div>
    <div class="stat-card info">
        <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
        <div>
            <div class="stat-label">Salles</div>
            <div class="stat-value"><?= e($stats['rooms']) ?></div>
        </div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
        <div>
            <div class="stat-label">Réservations</div>
            <div class="stat-value"><?= e($stats['reservations']) ?></div>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div>
            <div class="stat-label">En attente</div>
            <div class="stat-value"><?= e($stats['pending']) ?></div>
        </div>
    </div>
</div>

<!-- Accès rapides -->
<div class="card-rb">
    <h5 class="mb-3"><i class="bi bi-lightning-charge me-2 text-warning"></i>Accès rapides</h5>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="<?= asset('admin/reservations.php') ?>" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-calendar-check me-2"></i>Gérer les réservations
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= asset('admin/rooms.php') ?>" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-door-open me-2"></i>Gérer les salles
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= asset('admin/users.php') ?>" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-people me-2"></i>Gérer les utilisateurs
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
