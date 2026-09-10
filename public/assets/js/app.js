/* =====================================================
   RoomBook — Script applicatif
   -----------------------------------------------------
   - Helpers Fetch (avec CSRF)
   - Notifications (toasts)
   - Modal de confirmation
   - Gestionnaire de tableau dynamique (recherche + pagination)
   ===================================================== */

(() => {
'use strict';

/* ----- Configuration globale ----- */
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';
const API_BASE   = document.querySelector('meta[name="api-url"]')?.content   || '../api';

window.RB = window.RB || {};

/* ===================================================
   1) Helpers Fetch
   =================================================== */

/**
 * Effectue une requête GET sur l'API et retourne la réponse JSON.
 */
RB.apiGet = async function (endpoint, params = {}) {
    const url = new URL(`${API_BASE}/${endpoint}`, window.location.href);
    Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));
    const res = await fetch(url, { credentials: 'same-origin' });
    return res.json();
};

/**
 * Effectue une requête POST (form-data) avec jeton CSRF inclus automatiquement.
 */
RB.apiPost = async function (endpoint, params = {}, data = {}) {
    const url = new URL(`${API_BASE}/${endpoint}`, window.location.href);
    Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));

    const fd = new FormData();
    Object.entries(data).forEach(([k, v]) => {
        if (v !== undefined && v !== null) fd.append(k, v);
    });
    fd.append('_csrf', CSRF_TOKEN);

    const res = await fetch(url, {
        method: 'POST',
        body: fd,
        credentials: 'same-origin',
        headers: { 'X-CSRF-Token': CSRF_TOKEN }
    });
    return res.json();
};

/* ===================================================
   2) Notifications (toasts Bootstrap)
   =================================================== */

RB.toast = function (message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return alert(message);

    const colors = {
        success: { bg: 'text-bg-success', icon: 'bi-check-circle-fill' },
        error:   { bg: 'text-bg-danger',  icon: 'bi-exclamation-circle-fill' },
        warning: { bg: 'text-bg-warning', icon: 'bi-exclamation-triangle-fill' },
        info:    { bg: 'text-bg-info',    icon: 'bi-info-circle-fill' }
    };
    const c = colors[type] || colors.info;

    const el = document.createElement('div');
    el.className = `toast ${c.bg} border-0 align-items-center`;
    el.setAttribute('role', 'alert');
    el.setAttribute('aria-live', 'assertive');
    el.setAttribute('aria-atomic', 'true');
    el.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi ${c.icon} me-2"></i>${RB.escapeHtml(message)}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(el);

    const t = new bootstrap.Toast(el, { delay: 4000 });
    t.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
};

/* ===================================================
   3) Modal de confirmation générique
   =================================================== */

RB.confirm = function (message, onConfirm, options = {}) {
    const modalEl = document.getElementById('confirmModal');
    if (!modalEl) {
        if (window.confirm(message)) onConfirm();
        return;
    }
    document.getElementById('confirmModalBody').textContent = message;

    const okBtn = document.getElementById('confirmModalOk');
    const newBtn = okBtn.cloneNode(true);          // remove all listeners
    okBtn.parentNode.replaceChild(newBtn, okBtn);

    newBtn.className = `btn ${options.confirmClass || 'btn-danger'}`;
    newBtn.textContent = options.confirmText || 'Confirmer';

    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    newBtn.addEventListener('click', () => {
        modal.hide();
        onConfirm();
    });
    modal.show();
};

/* ===================================================
   4) Utilitaires
   =================================================== */

RB.escapeHtml = function (text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
};

RB.formatDate = function (d) {
    if (!d) return '';
    const dt = new Date(d);
    if (isNaN(dt)) return d;
    return dt.toLocaleDateString('fr-FR');
};

RB.formatTime = function (t) {
    if (!t) return '';
    return t.substring(0, 5);
};

/* ===================================================
   5) Toggle sidebar (mobile)
   =================================================== */

document.addEventListener('click', (e) => {
    if (e.target.closest('#sidebarToggle')) {
        document.getElementById('sidebar')?.classList.toggle('open');
    }
});

/* ===================================================
   6) Gestionnaire de tableau dynamique générique
   ---------------------------------------------------
   Utilisation :
       const tbl = new RB.DataTable({
           tbody:      '#myTbody',
           searchInput:'#mySearch',
           pagination: '#myPagination',
           info:       '#myInfo',
           perPage:    8,
           renderRow:  (row) => `<tr>...</tr>`,
           filterRow:  (row, query) => true,
       });
       tbl.setData(rows);
   =================================================== */

RB.DataTable = class {
    constructor(opts) {
        this.tbody       = document.querySelector(opts.tbody);
        this.searchInput = opts.searchInput ? document.querySelector(opts.searchInput) : null;
        this.paginationEl= opts.pagination  ? document.querySelector(opts.pagination)  : null;
        this.infoEl      = opts.info        ? document.querySelector(opts.info)        : null;
        this.perPage     = opts.perPage     || 8;
        this.renderRow   = opts.renderRow;
        this.filterRow   = opts.filterRow   || ((row, q) =>
            Object.values(row).some(v => String(v).toLowerCase().includes(q)));
        this.emptyMsg    = opts.emptyMsg    || 'Aucune donnée à afficher.';
        this.colCount    = opts.colCount    || 5;

        this.allData = [];
        this.filtered = [];
        this.page = 1;

        if (this.searchInput) {
            this.searchInput.addEventListener('input', () => {
                this.page = 1; this.refresh();
            });
        }
    }

    setData(rows) {
        this.allData = Array.isArray(rows) ? rows : [];
        this.page = 1;
        this.refresh();
    }

    refresh() {
        const q = (this.searchInput?.value || '').toLowerCase().trim();
        this.filtered = q ? this.allData.filter(r => this.filterRow(r, q)) : this.allData.slice();

        const total = this.filtered.length;
        const pages = Math.max(1, Math.ceil(total / this.perPage));
        if (this.page > pages) this.page = pages;

        const start = (this.page - 1) * this.perPage;
        const slice = this.filtered.slice(start, start + this.perPage);

        // Rows
        if (!slice.length) {
            this.tbody.innerHTML = `
                <tr><td colspan="${this.colCount}">
                    <div class="table-empty">
                        <i class="bi bi-inbox"></i>
                        ${RB.escapeHtml(this.emptyMsg)}
                    </div>
                </td></tr>`;
        } else {
            this.tbody.innerHTML = slice.map(this.renderRow).join('');
        }

        // Info
        if (this.infoEl) {
            const from = total === 0 ? 0 : start + 1;
            const to   = Math.min(start + this.perPage, total);
            this.infoEl.textContent = `Affichage ${from}–${to} sur ${total}`;
        }

        // Pagination
        if (this.paginationEl) {
            this.renderPagination(pages);
        }
    }

    renderPagination(pages) {
        const cur = this.page;
        let html = '';
        html += `<button ${cur === 1 ? 'disabled' : ''} data-pg="${cur-1}">&laquo;</button>`;
        for (let i = 1; i <= pages; i++) {
            // Compact pagination for many pages
            if (pages > 7) {
                if (i !== 1 && i !== pages && Math.abs(i - cur) > 1) {
                    if (i === 2 || i === pages - 1) html += `<button disabled>…</button>`;
                    continue;
                }
            }
            html += `<button class="${i === cur ? 'active' : ''}" data-pg="${i}">${i}</button>`;
        }
        html += `<button ${cur === pages ? 'disabled' : ''} data-pg="${cur+1}">&raquo;</button>`;
        this.paginationEl.innerHTML = html;

        this.paginationEl.querySelectorAll('button[data-pg]').forEach(b => {
            b.addEventListener('click', () => {
                const p = parseInt(b.getAttribute('data-pg'), 10);
                if (!isNaN(p) && p !== this.page) {
                    this.page = p;
                    this.refresh();
                }
            });
        });
    }
};

})();
