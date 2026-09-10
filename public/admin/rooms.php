<?php
/**
 * Page admin — Gestion des salles
 * ---------------------------------------------------------
 * 100% AJAX : la liste, l'ajout, la modification et la
 * suppression se font via /api/rooms.php (Fetch API).
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAdmin();

$pageTitle   = 'Gestion des salles';
$currentPage = 'rooms';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Salles</h2>
        <p class="subtitle">Ajoutez, modifiez ou supprimez les salles disponibles à la réservation.</p>
    </div>
    <button type="button" class="btn btn-primary" id="btnAddRoom">
        <i class="bi bi-plus-circle me-1"></i>Ajouter une salle
    </button>
</div>

<!-- Table -->
<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchRoom" class="form-control" placeholder="Rechercher une salle…">
        </div>
        <span class="text-muted small" id="roomTableInfo"></span>
    </div>

    <div class="table-responsive">
        <table class="table-rb">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Capacité</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="roomTableBody">
                <tr><td colspan="6" class="table-empty">
                    <i class="bi bi-hourglass-split"></i>Chargement…
                </td></tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span></span>
        <div id="roomPagination" class="pagination-rb"></div>
    </div>
</div>

<!-- Modal Ajouter / Modifier -->
<div class="modal fade" id="roomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="roomForm" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="roomModalTitle">Nouvelle salle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="roomId">

                <div class="mb-3">
                    <label for="roomNom" class="form-label">Nom de la salle <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="roomNom" name="nom" required maxlength="100">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="roomCapacite" class="form-label">Capacité <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="roomCapacite" name="capacite" required min="1" max="1000">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="roomType" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="roomType" name="type" required>
                            <option value="cours">Cours</option>
                            <option value="tp">TP</option>
                            <option value="reunion">Réunion</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="roomStatus" class="form-label">Statut</label>
                    <select class="form-select" id="roomStatus" name="status">
                        <option value="disponible">Disponible</option>
                        <option value="indisponible">Indisponible</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i><span id="roomSubmitText">Enregistrer</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    // ---- Labels et badges ---------------------------------
    const typeLabels = { cours: 'Cours', tp: 'TP', reunion: 'Réunion' };

    const renderStatus = (s) => s === 'disponible'
        ? '<span class="badge bg-success">Disponible</span>'
        : '<span class="badge bg-secondary">Indisponible</span>';

    // ---- Table dynamique ---------------------------------
    const table = new RB.DataTable({
        tbody:       '#roomTableBody',
        searchInput: '#searchRoom',
        pagination:  '#roomPagination',
        info:        '#roomTableInfo',
        perPage:     8,
        colCount:    6,
        emptyMsg:    'Aucune salle trouvée.',
        renderRow: (r) => `
            <tr>
                <td class="text-muted">#${RB.escapeHtml(r.id)}</td>
                <td><strong>${RB.escapeHtml(r.nom)}</strong></td>
                <td><i class="bi bi-people text-muted me-1"></i>${RB.escapeHtml(r.capacite)}</td>
                <td>${RB.escapeHtml(typeLabels[r.type] || r.type)}</td>
                <td>${renderStatus(r.status)}</td>
                <td class="text-end">
                    <div class="action-btns">
                        <button class="btn btn-sm btn-outline-primary" data-edit="${r.id}" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" data-delete="${r.id}" data-name="${RB.escapeHtml(r.nom)}" title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>`,
        filterRow: (r, q) =>
            r.nom.toLowerCase().includes(q) ||
            String(r.capacite).includes(q) ||
            (typeLabels[r.type] || r.type).toLowerCase().includes(q) ||
            r.status.includes(q),
    });

    let rooms = [];

    // ---- Charger la liste ---------------------------------
    async function load() {
        try {
            const res = await RB.apiGet('rooms.php', { action: 'list' });
            if (res.success) {
                rooms = res.data;
                table.setData(rooms);
            } else {
                RB.toast(res.message || 'Erreur de chargement', 'error');
            }
        } catch (e) {
            RB.toast('Erreur réseau', 'error');
        }
    }

    // ---- Modal Ajouter / Modifier --------------------------
    const modalEl   = document.getElementById('roomModal');
    const modal     = new bootstrap.Modal(modalEl);
    const form      = document.getElementById('roomForm');
    const titleEl   = document.getElementById('roomModalTitle');
    const submitTxt = document.getElementById('roomSubmitText');

    function openCreate() {
        form.reset();
        document.getElementById('roomId').value = '';
        titleEl.textContent = 'Nouvelle salle';
        submitTxt.textContent = 'Créer';
        modal.show();
    }

    function openEdit(id) {
        const r = rooms.find(x => x.id == id);
        if (!r) return;
        document.getElementById('roomId').value         = r.id;
        document.getElementById('roomNom').value        = r.nom;
        document.getElementById('roomCapacite').value   = r.capacite;
        document.getElementById('roomType').value       = r.type;
        document.getElementById('roomStatus').value     = r.status;
        titleEl.textContent = 'Modifier la salle';
        submitTxt.textContent = 'Enregistrer';
        modal.show();
    }

    // ---- Soumission du formulaire --------------------------
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('roomId').value;
        const data = {
            nom:      document.getElementById('roomNom').value.trim(),
            capacite: document.getElementById('roomCapacite').value,
            type:     document.getElementById('roomType').value,
            status:   document.getElementById('roomStatus').value,
        };
        if (id) data.id = id;

        const res = await RB.apiPost('rooms.php', { action: id ? 'update' : 'create' }, data);
        if (res.success) {
            modal.hide();
            RB.toast(res.message, 'success');
            load();
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    });

    // ---- Suppression ---------------------------------------
    async function doDelete(id, name) {
        RB.confirm(`Supprimer la salle « ${name} » ? Cette action est irréversible.`, async () => {
            const res = await RB.apiPost('rooms.php', { action: 'delete' }, { id });
            if (res.success) {
                RB.toast(res.message, 'success');
                load();
            } else {
                RB.toast(res.message || 'Erreur', 'error');
            }
        });
    }

    // ---- Branchements --------------------------------------
    document.getElementById('btnAddRoom').addEventListener('click', openCreate);
    document.getElementById('roomTableBody').addEventListener('click', (e) => {
        const edit = e.target.closest('[data-edit]');
        if (edit) return openEdit(edit.getAttribute('data-edit'));
        const del  = e.target.closest('[data-delete]');
        if (del)  return doDelete(del.getAttribute('data-delete'), del.getAttribute('data-name'));
    });

    load();
})();
</script>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
