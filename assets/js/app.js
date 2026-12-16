/**
 * CRM System - Main JavaScript
 */

// ============================================
// TOAST NOTIFICATIONS
// ============================================
function showToast(message, type = 'info') {
    const existing = document.querySelectorAll('.toast');
    existing.forEach(t => t.remove());

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(110%)';
        toast.style.transition = 'all .3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

// ============================================
// SIDEBAR TOGGLE
// ============================================
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.classList.toggle('active');
}

// Close sidebar on outside click (mobile)
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.querySelector('.menu-toggle');
    if (sidebar && sidebar.classList.contains('active') &&
        !sidebar.contains(e.target) && toggle && !toggle.contains(e.target)) {
        sidebar.classList.remove('active');
    }
});

// ============================================
// AJAX REQUEST HELPER
// ============================================
async function ajaxRequest(url, method = 'GET', data = null) {
    const opts = {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    };
    if (method === 'POST') {
        opts.headers['X-CSRF-Token'] = document.querySelector('meta[name="csrf-token"]')?.content || '';
        if (data) opts.body = JSON.stringify(data);
    }
    const response = await fetch(url, opts);
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || 'Request failed');
    return result;
}

// ============================================
// DELETE RECORD
// ============================================
async function deleteRecord(type, id, name) {
    if (!confirm(`Delete this ${type}? This cannot be undone.`)) return;

    try {
        const url = `${getBaseUrl()}/ajax/${type === 'company' ? 'companies' : type + 's'}.php?action=delete&id=${id}`;
        const result = await ajaxRequest(url, 'POST');
        if (result.success) {
            showToast(`${capitalize(type)} deleted successfully`, 'success');
            const row = document.querySelector(`[data-id="${id}"]`);
            if (row) {
                row.style.opacity = '0';
                row.style.transition = 'opacity .3s';
                setTimeout(() => { row.remove(); }, 300);
            } else {
                setTimeout(() => location.reload(), 800);
            }
        }
    } catch (err) {
        showToast(err.message || 'Delete failed', 'error');
    }
}

// ============================================
// ADD NOTE (AJAX)
// ============================================
async function addNote(relatedType, relatedId, content) {
    if (!content || !content.trim()) {
        showToast('Please enter note content', 'error');
        return;
    }
    try {
        const result = await ajaxRequest(
            `${getBaseUrl()}/ajax/notes.php?action=create`,
            'POST',
            { related_type: relatedType, related_id: relatedId, content: content.trim() }
        );
        if (result.success) {
            showToast('Note added', 'success');
            document.getElementById('note-content').value = '';
            loadNotes(relatedType, relatedId);
        }
    } catch (err) {
        showToast(err.message || 'Failed to add note', 'error');
    }
}

// ============================================
// LOAD NOTES
// ============================================
async function loadNotes(relatedType, relatedId) {
    try {
        const result = await ajaxRequest(
            `${getBaseUrl()}/ajax/notes.php?action=list&type=${relatedType}&id=${relatedId}`
        );
        const container = document.getElementById('notes-list');
        if (!container) return;
        if (!result.notes || result.notes.length === 0) {
            container.innerHTML = '<p class="empty-state">No notes yet</p>';
            return;
        }
        container.innerHTML = result.notes.map(n => `
            <div class="note-item">
                <div class="note-header">
                    <strong>${escapeHtml(n.created_by_name || 'Unknown')}</strong>
                    <span>${n.created_at || ''}</span>
                </div>
                <div class="note-content">${escapeHtml(n.content).replace(/\n/g, '<br>')}</div>
            </div>
        `).join('');
    } catch (err) {
        console.error('Load notes error:', err);
    }
}

// ============================================
// HELPERS
// ============================================
function escapeHtml(text) {
    if (!text) return '';
    const d = document.createElement('div');
    d.textContent = String(text);
    return d.innerHTML;
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function getBaseUrl() {
    const configured = document.querySelector('meta[name="crm-base-url"]');
    if (configured) return configured.content;
    // Detect base URL from current path
    const path = window.location.pathname;
    const parts = path.split('/');
    // Find the crm root
    const crmIdx = parts.indexOf('crm');
    if (crmIdx !== -1) {
        return '/' + parts.slice(1, crmIdx + 1).join('/');
    }
    return '';
}

// ============================================
// AUTO-DISMISS ALERTS
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.alert-success').forEach(function(el) {
        setTimeout(function() {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(function() { el.remove(); }, 400);
        }, 5000);
    });

    // Add ripple effect to buttons
    document.querySelectorAll('.btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (btn.type === 'submit') return;
        });
    });
});

// ============================================
// TABLE FILTER (CLIENT-SIDE)
// ============================================
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    const filter = input.value.toUpperCase();
    const rows = table.querySelectorAll('tbody tr');

    rows.forEach(function(row) {
        const text = row.textContent || row.innerText;
        row.style.display = text.toUpperCase().includes(filter) ? '' : 'none';
    });
}

// ============================================
// CONFIRM WRAPPER
// ============================================
function confirmAction(msg) {
    return confirm(msg || 'Are you sure?');
}

// ============================================
// EXPORT CRM NAMESPACE
// ============================================
window.CRM = {
    showToast,
    toggleSidebar,
    ajaxRequest,
    deleteRecord,
    addNote,
    loadNotes,
    filterTable,
    confirmAction
};
