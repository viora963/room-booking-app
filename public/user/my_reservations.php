<?php
/**
 * Page utilisateur — Mes réservations
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireUser();

$pageTitle   = 'Mes réservations';
$currentPage = 'my_reservations';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Mes réservations</h2>
        <p class="subtitle">Historique et statut de vos demandes.</p>
    </div>
    <a href="<?= asset('user/available_rooms.php') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle réservation
    </a>
</div>

<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchResa" class="form-control" placeholder="Rechercher (salle, motif)…">
        </div>
        <span class="text-muted small" id="resaTableInfo"></span>
    </div>

    <div class="table-responsive">
        <table class="table-rb">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Salle</th>
                    <th>Date</th>
                    <th>Créneau</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="resaTableBody">
                <tr><td colspan="7" class="table-empty">
                    <i class="bi bi-hourglass-split"></i>Chargement…
                </td></tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span></span>
        <div id="resaPagination" class="pagination-rb"></div>
    </div>
</div>

<script>
(() => {
    const statusBadges = {
        en_attente: '<span class="badge bg-warning text-dark">En attente</span>',
        confirmee:  '<span class="badge bg-success">Confirmée</span>',
        annulee:    '<span class="badge bg-danger">Annulée</span>',
    };

    const table = new RB.DataTable({
        tbody:       '#resaTableBody',
        searchInput: '#searchResa',
        pagination:  '#resaPagination',
        info:        '#resaTableInfo',
        perPage:     8,
        colCount:    7,
        emptyMsg:    "Vous n'avez encore aucune réservation.",
        renderRow: (r) => {
            const cancelBtn = (r.statut === 'en_attente' || r.statut === 'confirmee')
                ? `<button class="btn btn-sm btn-outline-danger" data-cancel="${r.id}" title="Annuler">
                       <i class="bi bi-x-circle"></i> Annuler
                   </button>`
                : '<span class="text-muted small">—</span>';
            return `
            <tr>
                <td class="text-muted">#${RB.escapeHtml(r.id)}</td>
                <td><strong>${RB.escapeHtml(r.room_name)}</strong></td>
                <td>${RB.formatDate(r.date_reservation)}</td>
                <td><i class="bi bi-clock text-muted me-1"></i>${RB.formatTime(r.heure_debut)} – ${RB.formatTime(r.heure_fin)}</td>
                <td>${RB.escapeHtml(r.motif)}</td>
                <td>${statusBadges[r.statut] || RB.escapeHtml(r.statut)}</td>
                <td class="text-end">${cancelBtn}</td>
            </tr>`;
        },
        filterRow: (r, q) =>
            (r.room_name || '').toLowerCase().includes(q) ||
            (r.motif || '').toLowerCase().includes(q) ||
            (r.statut || '').toLowerCase().includes(q),
    });

    async function load() {
        const res = await RB.apiGet('reservations.php', { action: 'list' });
        if (res.success) table.setData(res.data);
        else RB.toast(res.message || 'Erreur', 'error');
    }

    function doCancel(id) {
        RB.confirm('Annuler cette réservation ?', async () => {
            const res = await RB.apiPost('reservations.php', { action: 'cancel' }, { id });
            if (res.success) { RB.toast(res.message, 'success'); load(); }
            else             { RB.toast(res.message || 'Erreur', 'error'); }
        });
    }

    document.getElementById('resaTableBody').addEventListener('click', (e) => {
        const cancel = e.target.closest('[data-cancel]');
        if (cancel) doCancel(cancel.dataset.cancel);
    });

    load();
})();
</script>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
