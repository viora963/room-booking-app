<?php
/**
 * Page admin — Gestion des réservations
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAdmin();

// Charger la liste des salles pour le select dans le modal
$rooms = RoomModel::all();

$pageTitle   = 'Gestion des réservations';
$currentPage = 'reservations';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Réservations</h2>
        <p class="subtitle">Validez, modifiez ou supprimez les demandes de réservation.</p>
    </div>
</div>

<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchResa" class="form-control" placeholder="Rechercher (utilisateur, salle, motif)…">
        </div>
        <div class="d-flex gap-2 align-items-center">
            <select id="filterStatut" class="form-select form-select-sm" style="width:auto">
                <option value="">Tous les statuts</option>
                <option value="en_attente">En attente</option>
                <option value="confirmee">Confirmées</option>
                <option value="annulee">Annulées</option>
            </select>
            <span class="text-muted small" id="resaTableInfo"></span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-rb">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Utilisateur</th>
                    <th>Salle</th>
                    <th>Date</th>
                    <th>Créneau</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="resaTableBody">
                <tr><td colspan="8" class="table-empty">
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

<!-- Modal édition -->
<div class="modal fade" id="resaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="resaForm" novalidate>
            <div class="modal-header">
                <h5 class="modal-title">Modifier la réservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="resaId" name="id">

                <div class="mb-3">
                    <label class="form-label">Salle <span class="text-danger">*</span></label>
                    <select class="form-select" id="resaRoom" name="room_id" required>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= e($r['id']) ?>"><?= e($r['nom']) ?> (capacité: <?= e($r['capacite']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="resaDate" name="date_reservation" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Heure de début <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="resaHeureDebut" name="heure_debut" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Heure de fin <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="resaHeureFin" name="heure_fin" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Motif <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="resaMotif" name="motif" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <select class="form-select" id="resaStatut" name="statut">
                        <option value="en_attente">En attente</option>
                        <option value="confirmee">Confirmée</option>
                        <option value="annulee">Annulée</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const statusBadges = {
        en_attente: '<span class="badge bg-warning text-dark">En attente</span>',
        confirmee:  '<span class="badge bg-success">Confirmée</span>',
        annulee:    '<span class="badge bg-danger">Annulée</span>',
    };

    let reservations = [];
    const filterEl = document.getElementById('filterStatut');

    const table = new RB.DataTable({
        tbody:       '#resaTableBody',
        searchInput: '#searchResa',
        pagination:  '#resaPagination',
        info:        '#resaTableInfo',
        perPage:     8,
        colCount:    8,
        emptyMsg:    'Aucune réservation trouvée.',
        renderRow: (r) => {
            // Actions disponibles selon le statut
            let quickActions = '';
            if (r.statut === 'en_attente') {
                quickActions = `
                    <button class="btn btn-sm btn-outline-success" data-status="confirmee" data-id="${r.id}" title="Confirmer">
                        <i class="bi bi-check2"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning" data-status="annulee" data-id="${r.id}" title="Annuler">
                        <i class="bi bi-x-lg"></i>
                    </button>`;
            }
            return `
            <tr>
                <td class="text-muted">#${RB.escapeHtml(r.id)}</td>
                <td><strong>${RB.escapeHtml(r.user_name)}</strong><br><small class="text-muted">${RB.escapeHtml(r.user_email)}</small></td>
                <td>${RB.escapeHtml(r.room_name)}</td>
                <td>${RB.formatDate(r.date_reservation)}</td>
                <td><i class="bi bi-clock text-muted me-1"></i>${RB.formatTime(r.heure_debut)} – ${RB.formatTime(r.heure_fin)}</td>
                <td><span title="${RB.escapeHtml(r.motif)}">${RB.escapeHtml(r.motif.substring(0, 30))}${r.motif.length > 30 ? '…' : ''}</span></td>
                <td>${statusBadges[r.statut] || RB.escapeHtml(r.statut)}</td>
                <td class="text-end">
                    <div class="action-btns">
                        ${quickActions}
                        <button class="btn btn-sm btn-outline-primary" data-edit="${r.id}" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" data-delete="${r.id}" title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>`;
        },
        filterRow: (r, q) =>
            r.user_name.toLowerCase().includes(q) ||
            r.user_email.toLowerCase().includes(q) ||
            r.room_name.toLowerCase().includes(q) ||
            (r.motif || '').toLowerCase().includes(q),
    });

    function applyFilter() {
        const s = filterEl.value;
        table.setData(s ? reservations.filter(r => r.statut === s) : reservations);
    }
    filterEl.addEventListener('change', applyFilter);

    async function load() {
        const res = await RB.apiGet('reservations.php', { action: 'list' });
        if (res.success) {
            reservations = res.data;
            applyFilter();
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    }

    // ---- Modal édition ----
    const modalEl = document.getElementById('resaModal');
    const modal   = new bootstrap.Modal(modalEl);
    const form    = document.getElementById('resaForm');

    function openEdit(id) {
        const r = reservations.find(x => x.id == id);
        if (!r) return;
        document.getElementById('resaId').value           = r.id;
        document.getElementById('resaRoom').value         = r.room_id;
        document.getElementById('resaDate').value         = r.date_reservation;
        document.getElementById('resaHeureDebut').value   = r.heure_debut.substring(0, 5);
        document.getElementById('resaHeureFin').value     = r.heure_fin.substring(0, 5);
        document.getElementById('resaMotif').value        = r.motif;
        document.getElementById('resaStatut').value       = r.statut;
        modal.show();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const data = {
            id:               document.getElementById('resaId').value,
            room_id:          document.getElementById('resaRoom').value,
            date_reservation: document.getElementById('resaDate').value,
            heure_debut:      document.getElementById('resaHeureDebut').value,
            heure_fin:        document.getElementById('resaHeureFin').value,
            motif:            document.getElementById('resaMotif').value.trim(),
            statut:           document.getElementById('resaStatut').value,
        };
        const res = await RB.apiPost('reservations.php', { action: 'update' }, data);
        if (res.success) {
            modal.hide();
            RB.toast(res.message, 'success');
            load();
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    });

    async function changeStatus(id, statut) {
        const res = await RB.apiPost('reservations.php', { action: 'change_status' }, { id, statut });
        if (res.success) { RB.toast(res.message, 'success'); load(); }
        else             { RB.toast(res.message || 'Erreur', 'error'); }
    }

    function doDelete(id) {
        RB.confirm('Supprimer définitivement cette réservation ?', async () => {
            const res = await RB.apiPost('reservations.php', { action: 'delete' }, { id });
            if (res.success) { RB.toast(res.message, 'success'); load(); }
            else             { RB.toast(res.message || 'Erreur', 'error'); }
        });
    }

    document.getElementById('resaTableBody').addEventListener('click', (e) => {
        const status = e.target.closest('[data-status]');
        if (status) return changeStatus(status.dataset.id, status.dataset.status);
        const edit   = e.target.closest('[data-edit]');
        if (edit)   return openEdit(edit.dataset.edit);
        const del    = e.target.closest('[data-delete]');
        if (del)    return doDelete(del.dataset.delete);
    });

    load();
})();
</script>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
