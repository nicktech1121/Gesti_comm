/* Module A – app.js */
'use strict';

// ── Sidebar toggle ─────────────────────────────────────────
const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar       = document.getElementById('sidebar');

if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener('click', () => {
    sidebar.classList.toggle('open');
  });
}

// ── Auto-dismiss alerts ─────────────────────────────────────
document.querySelectorAll('.alert.alert-success').forEach(el => {
  setTimeout(() => {
    const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
    bsAlert?.close();
  }, 4000);
});

// ── Confirm delete links ────────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm)) e.preventDefault();
  });
});

// ── Tables : highlight row on click ───────────────────────
document.querySelectorAll('.table-hover tbody tr').forEach(row => {
  row.style.cursor = 'pointer';
  row.addEventListener('dblclick', () => {
    const link = row.querySelector('a[href*="action=detail"]');
    if (link) window.location.href = link.href;
  });
});

// ── Format number inputs on blur ──────────────────────────
document.querySelectorAll('input[type="number"].inp-prix, input[type="number"].inp-qte').forEach(inp => {
  inp.addEventListener('focus', function() { this.select(); });
});
