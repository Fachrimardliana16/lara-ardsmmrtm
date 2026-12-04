/**
 * Ardson Maritime — shared admin formatting helpers.
 * Loaded before admin.js. Pure functions only, no application state.
 */
(function (global) {
    'use strict';

    const escapeHtml = (str) => String(str == null ? '' : str)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#039;');

    const setSelectValue = (selector, value) => {
        const select = document.querySelector(selector);
        if (!select) return;
        const next = value == null ? '' : String(value);
        if (next !== '' && !Array.from(select.options).some((option) => option.value === next)) {
            const option = document.createElement('option');
            option.value = next;
            option.textContent = next;
            select.appendChild(option);
        }
        select.value = next;
    };

    const money = (min, max) => {
        if (min == null && max == null) return '<span style="color:var(--muted)">Negotiable</span>';
        const fmt = (n) => Number(n).toLocaleString('en-US');
        if (min != null && max != null) return `${fmt(min)} – ${fmt(max)}`;
        return fmt(min ?? max);
    };

    const formatDate = (iso) => {
        if (!iso) return '<span style="color:var(--muted)">—</span>';
        const d = new Date(String(iso).length === 10 ? iso + 'T00:00:00' : iso);
        if (Number.isNaN(d.getTime())) return escapeHtml(iso);
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    };

    const formatDateTime = (iso) => {
        if (!iso) return '<span style="color:var(--muted)">—</span>';
        const d = new Date(iso);
        if (Number.isNaN(d.getTime())) return escapeHtml(iso);
        return d.toLocaleString('en-GB', {
            day: '2-digit', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            timeZoneName: 'short'
        });
    };

    global.ArdsonAdminUtils = {
        escapeHtml,
        setSelectValue,
        money,
        formatDate,
        formatDateTime
    };
})(window);
