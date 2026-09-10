<?php
/**
 * Barre latérale + top bar.
 * Variables attendues : $currentPage (clé pour l'item actif)
 */
$currentPage = $currentPage ?? '';
$role        = Auth::role();
?>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-building-fill-check"></i>
        <span><?= e(APP_NAME) ?></span>
    </div>

    <nav class="sidebar-nav">
        <?php if ($role === 'admin'): ?>
            <a href="<?= asset('admin/dashboard.php') ?>"     class="<?= $currentPage === 'dashboard'    ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="<?= asset('admin/reservations.php') ?>"  class="<?= $currentPage === 'reservations' ? 'active' : '' ?>">
                <i class="bi bi-calendar-check"></i> Réservations
            </a>
            <a href="<?= asset('admin/rooms.php') ?>"         class="<?= $currentPage === 'rooms'        ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i> Salles
            </a>
            <a href="<?= asset('admin/users.php') ?>"         class="<?= $currentPage === 'users'        ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
        <?php else: ?>
            <a href="<?= asset('user/dashboard.php') ?>"            class="<?= $currentPage === 'dashboard'        ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>
            <a href="<?= asset('user/available_rooms.php') ?>"      class="<?= $currentPage === 'available_rooms'  ? 'active' : '' ?>">
                <i class="bi bi-door-open"></i> Salles disponibles
            </a>
            <a href="<?= asset('user/my_reservations.php') ?>"      class="<?= $currentPage === 'my_reservations'  ? 'active' : '' ?>">
                <i class="bi bi-calendar-check"></i> Mes réservations
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= asset('logout.php') ?>" class="logout-link">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>
</aside>

<!-- Contenu principal -->
<main class="main-content">

    <!-- Top bar -->
    <header class="topbar">
        <button class="btn btn-link sidebar-toggle d-lg-none" id="sidebarToggle" aria-label="Menu">
            <i class="bi bi-list fs-3"></i>
        </button>
        <h1 class="topbar-title"><?= e($pageTitle ?? APP_NAME) ?></h1>

        <div class="topbar-user dropdown">
            <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar"><?= e(strtoupper(substr(Auth::name(), 0, 1))) ?></div>
                <div class="d-none d-md-block text-start">
                    <div class="fw-semibold lh-1"><?= e(Auth::name()) ?></div>
                    <small class="text-muted"><?= e(ucfirst(Auth::role())) ?></small>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text small text-muted"><?= e($_SESSION['email'] ?? '') ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?= asset('logout.php') ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                    </a>
                </li>
            </ul>
        </div>
    </header>

    <!-- Zone de contenu -->
    <div class="page-content">
