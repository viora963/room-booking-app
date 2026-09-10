<?php
/**
 * Page admin — Gestion des utilisateurs
 */
require_once __DIR__ . '/../../app/bootstrap.php';
Auth::requireAdmin();

$pageTitle   = 'Gestion des utilisateurs';
$currentPage = 'users';

require __DIR__ . '/../../app/Views/layouts/header.php';
require __DIR__ . '/../../app/Views/layouts/sidebar.php';
?>

<div class="page-header">
    <div>
        <h2>Utilisateurs</h2>
        <p class="subtitle">Gérez les comptes administrateurs, professeurs et étudiants.</p>
    </div>
    <button type="button" class="btn btn-primary" id="btnAddUser">
        <i class="bi bi-person-plus me-1"></i>Ajouter un utilisateur
    </button>
</div>

<div class="table-card">
    <div class="table-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchUser" class="form-control" placeholder="Rechercher (nom, email, rôle)…">
        </div>
        <span class="text-muted small" id="userTableInfo"></span>
    </div>

    <div class="table-responsive">
        <table class="table-rb">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Inscrit le</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="userTableBody">
                <tr><td colspan="6" class="table-empty">
                    <i class="bi bi-hourglass-split"></i>Chargement…
                </td></tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span></span>
        <div id="userPagination" class="pagination-rb"></div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="userForm" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="userModalTitle">Nouvel utilisateur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="userId" name="id">

                <div class="mb-3">
                    <label for="userNom" class="form-label">Nom complet <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="userNom" name="nom" required maxlength="100">
                </div>

                <div class="mb-3">
                    <label for="userEmail" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="userEmail" name="email" required maxlength="150">
                </div>

                <div class="mb-3">
                    <label for="userRole" class="form-label">Rôle <span class="text-danger">*</span></label>
                    <select class="form-select" id="userRole" name="role" required>
                        <option value="etudiant">Étudiant</option>
                        <option value="professeur">Professeur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="userPassword" class="form-label">
                        Mot de passe <span class="text-danger" id="passwordRequired">*</span>
                        <small class="text-muted" id="passwordHint"></small>
                    </label>
                    <input type="password" class="form-control" id="userPassword" name="password" minlength="6">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i><span id="userSubmitText">Enregistrer</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const roleLabels = {
        admin:      '<span class="badge bg-primary">Administrateur</span>',
        professeur: '<span class="badge bg-info text-dark">Professeur</span>',
        etudiant:   '<span class="badge bg-secondary">Étudiant</span>',
    };

    const table = new RB.DataTable({
        tbody:       '#userTableBody',
        searchInput: '#searchUser',
        pagination:  '#userPagination',
        info:        '#userTableInfo',
        perPage:     8,
        colCount:    6,
        emptyMsg:    'Aucun utilisateur trouvé.',
        renderRow: (u) => `
            <tr>
                <td class="text-muted">#${RB.escapeHtml(u.id)}</td>
                <td><strong>${RB.escapeHtml(u.nom)}</strong></td>
                <td>${RB.escapeHtml(u.email)}</td>
                <td>${roleLabels[u.role] || RB.escapeHtml(u.role)}</td>
                <td>${RB.formatDate(u.created_at)}</td>
                <td class="text-end">
                    <div class="action-btns">
                        <button class="btn btn-sm btn-outline-primary" data-edit="${u.id}" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" data-delete="${u.id}" data-name="${RB.escapeHtml(u.nom)}" title="Supprimer">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>`,
        filterRow: (u, q) =>
            u.nom.toLowerCase().includes(q) ||
            u.email.toLowerCase().includes(q) ||
            u.role.toLowerCase().includes(q),
    });

    let users = [];

    async function load() {
        const res = await RB.apiGet('users.php', { action: 'list' });
        if (res.success) {
            users = res.data;
            table.setData(users);
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    }

    const modalEl    = document.getElementById('userModal');
    const modal      = new bootstrap.Modal(modalEl);
    const form       = document.getElementById('userForm');
    const titleEl    = document.getElementById('userModalTitle');
    const submitTxt  = document.getElementById('userSubmitText');
    const passInput  = document.getElementById('userPassword');
    const passHint   = document.getElementById('passwordHint');
    const passReq    = document.getElementById('passwordRequired');

    function openCreate() {
        form.reset();
        document.getElementById('userId').value = '';
        titleEl.textContent = 'Nouvel utilisateur';
        submitTxt.textContent = 'Créer';
        passInput.required = true;
        passReq.style.display = 'inline';
        passHint.textContent = '(min. 6 caractères)';
        modal.show();
    }

    function openEdit(id) {
        const u = users.find(x => x.id == id);
        if (!u) return;
        document.getElementById('userId').value    = u.id;
        document.getElementById('userNom').value   = u.nom;
        document.getElementById('userEmail').value = u.email;
        document.getElementById('userRole').value  = u.role;
        passInput.value = '';
        passInput.required = false;
        passReq.style.display = 'none';
        passHint.textContent = '(laisser vide pour ne pas modifier)';
        titleEl.textContent = 'Modifier l’utilisateur';
        submitTxt.textContent = 'Enregistrer';
        modal.show();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('userId').value;
        const data = {
            nom:   document.getElementById('userNom').value.trim(),
            email: document.getElementById('userEmail').value.trim(),
            role:  document.getElementById('userRole').value,
        };
        const pwd = passInput.value;
        if (pwd) data.password = pwd;
        if (id) data.id = id;

        const res = await RB.apiPost('users.php', { action: id ? 'update' : 'create' }, data);
        if (res.success) {
            modal.hide();
            RB.toast(res.message, 'success');
            load();
        } else {
            RB.toast(res.message || 'Erreur', 'error');
        }
    });

    async function doDelete(id, name) {
        RB.confirm(`Supprimer l’utilisateur « ${name} » et toutes ses réservations ?`, async () => {
            const res = await RB.apiPost('users.php', { action: 'delete' }, { id });
            if (res.success) {
                RB.toast(res.message, 'success');
                load();
            } else {
                RB.toast(res.message || 'Erreur', 'error');
            }
        });
    }

    document.getElementById('btnAddUser').addEventListener('click', openCreate);
    document.getElementById('userTableBody').addEventListener('click', (e) => {
        const edit = e.target.closest('[data-edit]');
        if (edit) return openEdit(edit.getAttribute('data-edit'));
        const del = e.target.closest('[data-delete]');
        if (del)  return doDelete(del.getAttribute('data-delete'), del.getAttribute('data-name'));
    });

    load();
})();
</script>

<?php require __DIR__ . '/../../app/Views/layouts/footer.php'; ?>
