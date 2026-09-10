<?php
/**
 * Page utilisateur — Salles disponibles
 * Affiche les salles sous forme de cartes avec un bouton "Réserver"
 * qui ouvre un modal de formulaire de réservation (AJAX).
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireUser();

$rooms = RoomModel::available();

$pageTitle   = 'Salles disponibles';
$currentPage = 'available_rooms';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Salles disponibles</h2>
        <p class="subtitle">Choisissez une salle et réservez votre créneau.</p>
    </div>
    <div class="search-box" style="max-width: 280px;">
        <i class="bi bi-search"></i>
        <input type="text" id="searchRoom" class="form-control" placeholder="Rechercher…">
    </div>
</div>

<?php if (empty($rooms)): ?>
    <div class="card-rb text-center py-5">
        <i class="bi bi-door-closed display-4 text-muted"></i>
        <p class="mt-3 mb-0 text-muted">Aucune salle disponible pour le moment.</p>
    </div>
<?php else: ?>
    <div class="rooms-grid" id="roomsGrid">
        <?php foreach ($rooms as $r): ?>
            <div class="room-card" data-search="<?= e(strtolower($r['nom'] . ' ' . roomTypeLabel($r['type']))) ?>">
                <div class="room-icon"><i class="bi bi-door-open-fill"></i></div>
                <h5><?= e($r['nom']) ?></h5>
                <div class="room-meta">
                    <span><i class="bi bi-people"></i> <?= e($r['capacite']) ?> places</span>
                    <span><i class="bi bi-tag"></i> <?= e(roomTypeLabel($r['type'])) ?></span>
                </div>
                <button class="btn btn-primary w-100 btn-reserve"
                        data-id="<?= e($r['id']) ?>"
                        data-nom="<?= e($r['nom']) ?>">
                    <i class="bi bi-calendar-plus me-1"></i>Réserver
                </button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Modal de réservation -->
<div class="modal fade" id="reserveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="reserveForm" novalidate>
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-calendar-plus text-primary me-2"></i>Réserver — <span id="reserveRoomName"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="reserveRoomId" name="room_id">

                <div class="mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="reserveDate" name="date_reservation"
                           required min="<?= date('Y-m-d') ?>">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Heure de début <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="reserveHeureDebut" name="heure_debut" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Heure de fin <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="reserveHeureFin" name="heure_fin" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Motif <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="reserveMotif" name="motif" rows="3"
                              required placeholder="Cours, TP, réunion, présentation…"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Confirmer la réservation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // ---- Recherche en direct sur les cartes ----
    const search = document.getElementById('searchRoom');
    search?.addEventListener('input', () => {
        const q = search.value.toLowerCase().trim();
        document.querySelectorAll('#roomsGrid .room-card').forEach(card => {
            card.style.display = card.dataset.search.includes(q) ? '' : 'none';
        });
    });

    // ---- Modal de réservation ----
    const modalEl = document.getElementById('reserveModal');
    const modal   = new bootstrap.Modal(modalEl);
    const form    = document.getElementById('reserveForm');

    document.querySelectorAll('.btn-reserve').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('reserveRoomId').value = btn.dataset.id;
            document.getElementById('reserveRoomName').textContent = btn.dataset.nom;
            form.reset();
            document.getElementById('reserveRoomId').value = btn.dataset.id;
            modal.show();
        });
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            room_id:          document.getElementById('reserveRoomId').value,
            date_reservation: document.getElementById('reserveDate').value,
            heure_debut:      document.getElementById('reserveHeureDebut').value,
            heure_fin:        document.getElementById('reserveHeureFin').value,
            motif:            document.getElementById('reserveMotif').value.trim(),
        };
        const res = await RB.apiPost('reservations.php', { action: 'create' }, data);
        if (res.success) {
            modal.hide();
            RB.toast(res.message, 'success');
            setTimeout(() => {
                window.location.href = '<?= asset("user/my_reservations.php") ?>';
            }, 1200);
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    });
})();
</script>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
