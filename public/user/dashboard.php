<?php
/**
 * Tableau de bord utilisateur (professeur / étudiant).
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireUser();

// Compteurs personnels
$reservations    = ReservationModel::byUser(Auth::id());
$totalReservations = count($reservations);
$pending         = array_filter($reservations, fn($r) => $r['statut'] === 'en_attente');
$confirmed       = array_filter($reservations, fn($r) => $r['statut'] === 'confirmee');
$availableRooms  = count(RoomModel::available());

$pageTitle   = 'Tableau de bord';
$currentPage = 'dashboard';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Bienvenue, <?= e(Auth::name()) ?> 👋</h2>
        <p class="subtitle">Voici un résumé de vos réservations.</p>
    </div>
    <a href="<?= asset('user/available_rooms.php') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Réserver une salle
    </a>
</div>

<div class="stats-grid">
    <div class="stat-card primary">
        <div class="stat-icon"><i class="bi bi-calendar-event-fill"></i></div>
        <div>
            <div class="stat-label">Mes réservations</div>
            <div class="stat-value"><?= $totalReservations ?></div>
        </div>
    </div>
    <div class="stat-card success">
        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
            <div class="stat-label">Confirmées</div>
            <div class="stat-value"><?= count($confirmed) ?></div>
        </div>
    </div>
    <div class="stat-card warning">
        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
        <div>
            <div class="stat-label">En attente</div>
            <div class="stat-value"><?= count($pending) ?></div>
        </div>
    </div>
    <div class="stat-card info">
        <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
        <div>
            <div class="stat-label">Salles disponibles</div>
            <div class="stat-value"><?= $availableRooms ?></div>
        </div>
    </div>
</div>

<!-- Prochaines réservations -->
<div class="card-rb">
    <h5 class="mb-3"><i class="bi bi-calendar2-week me-2 text-primary"></i>Prochaines réservations</h5>

    <?php
    $upcoming = array_filter($reservations, function ($r) {
        return $r['statut'] !== 'annulee'
            && strtotime($r['date_reservation']) >= strtotime(date('Y-m-d'));
    });
    $upcoming = array_slice(array_reverse($upcoming), 0, 5);
    ?>

    <?php if (empty($upcoming)): ?>
        <div class="text-center text-muted py-4">
            <i class="bi bi-inbox display-5"></i>
            <p class="mt-2 mb-0">Aucune réservation à venir.</p>
            <a href="<?= asset('user/available_rooms.php') ?>" class="btn btn-sm btn-primary mt-3">
                Réserver une salle maintenant
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table-rb">
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Date</th>
                        <th>Créneau</th>
                        <th>Motif</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upcoming as $r): ?>
                        <tr>
                            <td><strong><?= e($r['room_name']) ?></strong></td>
                            <td><?= e(formatDateFr($r['date_reservation'])) ?></td>
                            <td><i class="bi bi-clock text-muted me-1"></i><?= e(formatTime($r['heure_debut'])) ?> – <?= e(formatTime($r['heure_fin'])) ?></td>
                            <td><?= e(mb_substr($r['motif'], 0, 50)) ?><?= mb_strlen($r['motif']) > 50 ? '…' : '' ?></td>
                            <td><?= statusBadge($r['statut']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
