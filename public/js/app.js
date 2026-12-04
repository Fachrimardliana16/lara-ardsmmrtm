/**
 * Ardson Maritime Career Center — Client Application
 * Vanilla ES6+, no external UI framework.
 */
(function () {
    'use strict';

    document.documentElement.classList.add('js-ready');

    const API_BASE = (window.ARDSON_CONFIG && window.ARDSON_CONFIG.apiBase) || '/api/v1';
    const MAX_FILE_BYTES = 5 * 1024 * 1024;
    const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx'];
    const AUDIT = window.ARDSON_AUDIT_EMPTY === true;
    const AUDIT_TEXT = AUDIT ? 'No data yet' : 'Not available';



    const state = {
        jobs: [],
        jobsUnavailable: false,
        activeCategory: 'all',
        selectedJobForApply: null,
        mobileMenuOpen: false
    };

    const $ = (selector, parent = document) => parent.querySelector(selector);
    const $$ = (selector, parent = document) => Array.from(parent.querySelectorAll(selector));

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function money(amount, currency = 'USD') {
        return currency + ' ' + Number(amount).toLocaleString('en-US');
    }

    /** Vessel names arrive either bare ("Horizon") or prefixed ("MV Horizon"). */
    function vesselLabel(name) {
        if (!name) return '';
        const clean = String(name).trim();
        return /^(MV|MT|M\/V|M\/T)\s/i.test(clean) ? clean : 'MV ' + clean;
    }

    function formatDate(iso) {
        if (!iso) return 'Immediate';
        const d = new Date(String(iso).length === 10 ? iso + 'T00:00:00' : iso);
        if (Number.isNaN(d.getTime())) return iso;
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }

    function showToast(message, variant = 'info', duration = 4000) {
        const container = $('#toast-container');
        if (!container) return;
        const item = document.createElement('div');
        item.className = 'toast-item toast-item--' + variant;
        item.textContent = message;
        container.appendChild(item);

        setTimeout(() => {
            item.classList.add('is-leaving');
            item.addEventListener('transitionend', () => item.remove(), { once: true });
            setTimeout(() => item.remove(), 400);
        }, duration);
    }

    async function apiRequest(endpoint, options = {}, timeoutMs = 9000) {
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), timeoutMs);
        try {
            const res = await fetch(API_BASE + endpoint, { credentials: 'same-origin', ...options, signal: controller.signal });
            clearTimeout(timeout);
            const contentType = res.headers.get('content-type') || '';
            const data = contentType.includes('application/json') ? await res.json() : await res.text();
            if (!res.ok) {
                const message = (data && data.message) || 'Request failed (' + res.status + ')';
                const err = new Error(message);
                err.status = res.status;
                err.data = data;
                throw err;
            }
            return data;
        } catch (e) {
            clearTimeout(timeout);
            throw e;
        }
    }

    /* ------------------------------------------------------------
       NAVIGATION
       ------------------------------------------------------------ */
    function closeMobileMenu() {
        const menu = $('#mobile-menu');
        const btn = $('#mobile-menu-btn');
        if (!menu || !btn) return;
        menu.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        state.mobileMenuOpen = false;
        const icon = $('#menu-icon');
        if (icon) icon.setAttribute('d', 'M4 7h16M4 12h16M4 17h16');
    }

    function initNavigation() {
        const header = $('#site-header');
        if (header) {
            let lastY = window.scrollY;
            let ticking = false;

            const update = () => {
                const y = window.scrollY;
                header.classList.toggle('is-scrolled', y > 20);

                // Hide when scrolling down past the header, reveal on scroll up.
                const goingDown = y > lastY;
                const pastThreshold = y > header.offsetHeight + 40;

                if (goingDown && pastThreshold) {
                    header.classList.add('is-hidden');
                    // Don't leave a dropdown open behind a hidden header.
                    $$('[data-dropdown-toggle]').forEach(b => b.setAttribute('aria-expanded', 'false'));
                } else if (!goingDown) {
                    header.classList.remove('is-hidden');
                }

                lastY = y;
                ticking = false;
            };

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(update);
                    ticking = true;
                }
            }, { passive: true });

            update();
        }

        const menuBtn = $('#mobile-menu-btn');
        const menu = $('#mobile-menu');
        const menuIcon = $('#menu-icon');
        if (menuBtn && menu) {
            menuBtn.addEventListener('click', () => {
                state.mobileMenuOpen = !state.mobileMenuOpen;
                menu.classList.toggle('is-open', state.mobileMenuOpen);
                menuBtn.setAttribute('aria-expanded', String(state.mobileMenuOpen));
                if (menuIcon) {
                    menuIcon.setAttribute(
                        'd',
                        state.mobileMenuOpen ? 'M6 18L18 6M6 6l12 12' : 'M4 7h16M4 12h16M4 17h16'
                    );
                }
            });

            $$('#mobile-menu a').forEach(a => {
                a.addEventListener('click', () => closeMobileMenu());
            });
        }

        $$('[data-dropdown-toggle]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const current = btn.getAttribute('aria-expanded') === 'true';
                $$('[data-dropdown-toggle]').forEach(b => b.setAttribute('aria-expanded', 'false'));
                btn.setAttribute('aria-expanded', String(!current));
            });
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.nav-group')) {
                $$('[data-dropdown-toggle]').forEach(b => b.setAttribute('aria-expanded', 'false'));
            }
        });

        $$('[data-accordion]').forEach(btn => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-accordion');
                const target = document.getElementById(targetId);
                if (!target) return;
                const open = target.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', String(open));
            });
        });
    }

    /* ------------------------------------------------------------
       SCROLL REVEAL
       ------------------------------------------------------------ */
    /** Mark the current page in desktop/mobile navigation. */
    function markActiveNav() {
        const page = document.body.getAttribute('data-page');
        if (!page) return;
        const mark = (rootSel) => {
            $$(`${rootSel} [data-nav-page]`).forEach((a) => {
                if (a.getAttribute('data-nav-page') !== page) return;
                a.classList.add('is-active');
                a.setAttribute('aria-current', 'page');
                const group = a.closest('.nav-group, .mobile-group');
                if (!group) return;
                const toggle = group.querySelector('[data-dropdown-toggle], [data-accordion]');
                if (toggle) toggle.classList.add('is-active');
                if (group.classList.contains('mobile-group')) {
                    const sub = group.querySelector('.mobile-sub');
                    if (sub) sub.classList.add('is-open');
                }
            });
        };
        mark('.main-nav');
        mark('.mobile-menu');
        mark('.header-actions');
    }

    function initReveal() {
        const reveals = $$('.reveal');
        if (!reveals.length) return;
        if (!('IntersectionObserver' in window)) {
            reveals.forEach(el => el.classList.add('is-visible'));
            return;
        }
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => observer.observe(el));
    }

    /* ------------------------------------------------------------
       MODALS
       ------------------------------------------------------------ */
    let lastActiveElement = null;

    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        lastActiveElement = document.activeElement;
        closeMobileMenu();
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        const focusable = $$('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])', modal);
        if (focusable.length) {
            setTimeout(() => focusable[0].focus(), 60);
        }
    }

    function closeModal(id) {
        const modal = typeof id === 'string' ? document.getElementById(id) : id;
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastActiveElement && typeof lastActiveElement.focus === 'function') {
            lastActiveElement.focus();
        }
    }

    function initModals() {
        // Delegated: buttons injected after load (job detail, empty states)
        // open modals too, without re-binding.
        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-modal]');
            if (trigger) {
                e.preventDefault();
                const modalId = trigger.getAttribute('data-open-modal');
                if (modalId === 'seafarer-modal' && !trigger.hasAttribute('data-apply-title')) {
                    const ctx = $('#apply-context');
                    if (ctx) ctx.classList.remove('is-visible');
                    const jobInput = $('#apply-job-id');
                    if (jobInput) jobInput.value = '';
                }
                openModal(modalId);
                return;
            }
            const closer = e.target.closest('[data-modal-close]');
            if (closer) {
                closeModal(closer.getAttribute('data-modal-close'));
            }
        });

        $$('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal(modal);
            });
            modal.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModal(modal);
                if (e.key === 'Tab') {
                    const focusables = $$('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])', modal)
                        .filter(el => !el.disabled && el.offsetParent !== null);
                    if (!focusables.length) return;
                    const first = focusables[0];
                    const last = focusables[focusables.length - 1];
                    if (e.shiftKey && document.activeElement === first) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            });
        });
    }

    /* ------------------------------------------------------------
       JOB BOARD
       ------------------------------------------------------------ */
    function jobCardPhoto(image) {
        if (!image) return '';
        const stem = String(image).replace(/-1200\.webp$/, '').replace(/\.webp$/, '');
        const srcset = /\/uploads\/hero\/hero-/.test(image)
            ? ` srcset="${escapeHtml(stem + '-800.webp')} 800w, ${escapeHtml(stem + '-1200.webp')} 1200w, ${escapeHtml(stem + '.webp')} 1600w" sizes="(max-width: 760px) calc(100vw - 4rem), 30vw"`
            : '';
        return `<div class="job-card__media"><img src="${escapeHtml(image)}"${srcset} alt="" loading="lazy" fetchpriority="low" decoding="async"></div>`;
    }

    function jobCardHtml(job) {
        const currency = job.salary_currency || 'USD';
        const salaryText = (job.salary_min != null && job.salary_max != null)
            ? money(job.salary_min, currency) + ' – ' + Number(job.salary_max).toLocaleString('en-US')
            : (job.salary_min != null ? money(job.salary_min, currency) : 'Negotiable');
        const vesselParts = [job.vessel_type, vesselLabel(job.vessel_name)]
            .filter(Boolean)
            .map(escapeHtml)
            .join(' · ');

        return `
            <article class="job-card" data-category="${escapeHtml(job.category)}" data-id="${escapeHtml(job.id)}">
                ${jobCardPhoto(job.image)}
                <div class="job-card__top">
                    <div>
                        <span class="job-card__tag">${escapeHtml(job.vessel_type || 'Maritime')}</span>
                        <h2 class="job-card__rank">${escapeHtml(job.title)}</h2>
                        <p class="job-card__vessel">${vesselParts}</p>
                    </div>
                    <div class="job-card__pay">
                        <span class="job-card__pay-label">Monthly salary</span>
                        <strong class="job-card__pay-value">${escapeHtml(salaryText)}</strong>
                        <span class="job-card__pay-note">${escapeHtml(job.contract_duration || 'Standard contract')}</span>
                    </div>
                </div>
                <p class="job-card__principal">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3.5 9h17M3.5 15h17M12 3c2.5 2.5 2.5 15.5 0 18M12 3c-2.5 2.5-2.5 15.5 0 18"/></svg>
                    Hiring by ${escapeHtml(job.principal)} · ${escapeHtml(job.flag_state || 'International')}
                </p>
                <div class="job-card__meta">
                    <span>Joining: ${escapeHtml(formatDate(job.joining_date))}</span>
                    <span>Free application</span>
                </div>
                <div class="job-card__actions">
                    <a href="job.html?id=${encodeURIComponent(job.id)}" class="btn btn--ghost btn--block btn--sm">View details</a>
                    <button type="button" class="btn btn--soft btn--block btn--sm" data-apply data-apply-id="${escapeHtml(job.id || '')}" data-apply-title="${escapeHtml(job.title)}" data-apply-rank="${escapeHtml(job.title)}">
                        Apply now
                    </button>
                </div>
            </article>
        `;
    }

    function renderJobs() {
        const container = $('#job-cards-container');
        if (!container) return;

        // The home page shows a short preview per department; jobs.html shows
        // the full board. Render all cards so changing department can reveal
        // jobs beyond the first N; applyJobFilter enforces the limit.
        const open = state.jobs.filter(job => (job.status || 'open') === 'open');
        container.innerHTML = open.map(jobCardHtml).join('');
        applyJobFilter(state.activeCategory);

        container.querySelectorAll('[data-apply]').forEach(btn => {
            btn.addEventListener('click', () => {
                const jobTitle = btn.getAttribute('data-apply-title') || '';
                const rank = btn.getAttribute('data-apply-rank') || jobTitle;
                const jobId = btn.getAttribute('data-apply-id') || '';
                openApply(rank, jobTitle, jobId);
            });
        });
    }

    function applyJobFilter(category) {
        state.activeCategory = category;
        const container = $('#job-cards-container');
        if (!container) return;
        const cards = $$('.job-card', container);
        const limit = Number(container.getAttribute('data-limit')) || 0;
        let visibleCount = 0;
        cards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            const matches = (category === 'all' || cardCat === category);
            const withinLimit = limit === 0 || visibleCount < limit;
            const show = matches && withinLimit;
            card.classList.toggle('is-hidden', !show);
            if (show) visibleCount++;
        });

        const countEl = $('#job-count-visible');
        if (countEl) countEl.textContent = String(visibleCount);
        const countLabel = $('[data-job-count-label]');
        if (countLabel) countLabel.textContent = visibleCount === 1 ? 'position' : 'positions';
        const emptyEl = $('#jobs-empty');
        if (emptyEl) {
            emptyEl.classList.toggle('is-visible', visibleCount === 0);
            const h3 = emptyEl.querySelector('h3');
            const pEl = emptyEl.querySelector('p');
            if (visibleCount === 0) {
                if (state.jobsUnavailable) {
                    if (h3) h3.textContent = 'Live vacancies are temporarily unavailable';
                    if (pEl) pEl.textContent = 'Please try again shortly, or contact the crewing desk directly.';
                } else if (AUDIT) {
                    if (h3) h3.textContent = AUDIT_TEXT;
                    if (pEl) pEl.textContent = AUDIT_TEXT;
                } else {
                    if (h3) h3.textContent = 'No open vacancies in this department yet';
                    if (pEl) pEl.textContent = 'New roles are added regularly. Register your profile for direct matching.';
                }
            }
        }

        $$('#job-tabs button').forEach(btn => {
            const isActive = btn.getAttribute('data-tab') === category;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', String(isActive));
        });
    }

    async function loadJobs() {
        const skeleton = $('#jobs-loading');
        if (AUDIT) {
            if (skeleton) skeleton.style.display = 'none';
            state.jobs = [];
            renderJobs();
            return;
        }
        if (skeleton) skeleton.style.display = 'grid';
        try {
            const res = await apiRequest('/jobs');
            // The API is authoritative: an empty board means every vacancy
            // was removed or closed in the admin console. Seeds are only a
            // fallback when the API cannot be reached at all.
            // API adalah sumber kebenaran: daftar kosong berarti belum ada
            // lowongan, bukan alasan menampilkan data contoh.
            state.jobs = (res && Array.isArray(res.data)) ? res.data : [];
            state.jobsUnavailable = false;
        } catch (_err) {
            // Never show fabricated vacancies. Keep the board empty and use
            // an honest unavailable state instead.
            state.jobs = [];
            state.jobsUnavailable = true;
        } finally {
            if (skeleton) skeleton.style.display = 'none';
            const params = new URLSearchParams(window.location.search);
            const q = (params.get('q') || '').trim().toLowerCase();
            if (q) {
                state.jobs = state.jobs.filter((job) => {
                    const hay = [
                        job.title, job.category, job.vessel_type, job.vessel_name,
                        job.principal, job.flag_state, job.location
                    ].filter(Boolean).join(' ').toLowerCase();
                    return hay.includes(q);
                });
            }
            renderJobs();
        }
    }

    function initJobBoard() {
        // Only fetch the board where a container exists.
        if (!$('#job-cards-container')) return;
        $$('#job-tabs button').forEach(btn => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-tab') || 'all';
                applyJobFilter(cat);
            });
        });
        loadJobs();
    }

    function openApply(rank, jobTitle, jobId = '') {
        state.selectedJobForApply = { rank, title: jobTitle, id: jobId };
        const jobInput = $('#apply-job-id');
        if (jobInput) jobInput.value = jobId;
        const rankSelect = $('#seafarer-rank');
        if (rankSelect && rank) {
            const matched = Array.from(rankSelect.options).find(opt =>
                rank.toLowerCase().includes(opt.value.split('/')[0].trim().toLowerCase())
            );
            if (matched) rankSelect.value = matched.value;
        }
        const contextBox = $('#apply-context');
        if (contextBox) {
            const label = contextBox.querySelector('[data-apply-label]');
            if (label) label.textContent = jobTitle || 'Selected vacancy';
            contextBox.classList.add('is-visible');
        }
        openModal('seafarer-modal');
    }

    /* ------------------------------------------------------------
       FILE UPLOAD (CV)
       ------------------------------------------------------------ */
    function initFileUpload() {
        const fileInput = $('#cv-file-input');
        const dropzone = $('#cv-dropzone');
        const label = $('#cv-file-label');
        if (!fileInput || !dropzone) return;

        dropzone.addEventListener('click', () => fileInput.click());
        dropzone.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                fileInput.click();
            }
        });

        ['dragenter', 'dragover'].forEach(name => {
            dropzone.addEventListener(name, (e) => {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });
        ['dragleave', 'drop'].forEach(name => {
            dropzone.addEventListener(name, (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            const files = e.dataTransfer.files;
            if (files && files.length) {
                fileInput.files = files;
                updateLabel(files[0]);
            }
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files && fileInput.files[0]) {
                updateLabel(fileInput.files[0]);
            }
        });

        function updateLabel(file) {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!ALLOWED_EXTENSIONS.includes(ext)) {
                showToast('Only PDF, DOC, or DOCX files are accepted.', 'error');
                fileInput.value = '';
                if (label) label.textContent = 'Click to choose a file or drag it here';
                return;
            }
            if (file.size > MAX_FILE_BYTES) {
                showToast('File exceeds 5MB limit.', 'error');
                fileInput.value = '';
                if (label) label.textContent = 'Click to choose a file or drag it here';
                return;
            }
            if (label) {
                const mb = (file.size / (1024 * 1024)).toFixed(2);
                label.textContent = file.name + ' (' + mb + ' MB)';
            }
        }
    }

    /* ------------------------------------------------------------
       FORMS
       ------------------------------------------------------------ */
    function setBusy(form, busy, originalText = '') {
        const btn = form.querySelector('button[type="submit"]');
        if (!btn) return;
        btn.disabled = busy;
        if (busy) {
            btn.dataset.prevText = btn.textContent;
            btn.textContent = 'Sending...';
        } else {
            btn.textContent = originalText || btn.dataset.prevText || 'Submit';
        }
    }

    function checkedValues(name, root = document) {
        return $$(`input[name="${name}"]:checked`, root).map(i => i.value);
    }

    function initForms() {
        // Seafarer registration
        const seafarerForm = $('#seafarer-form');
        if (seafarerForm) {
            seafarerForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const name = ($('#seafarer-name')?.value || '').trim();
                const email = ($('#seafarer-email')?.value || '').trim();
                const phone = ($('#seafarer-phone')?.value || '').trim();
                const rank = ($('#seafarer-rank')?.value || '').trim();
                const consent = $('#consent-check')?.checked;

                if (!name || !email || !phone || !rank) {
                    showToast('Please fill in all required fields.', 'error');
                    return;
                }
                if (!consent) {
                    showToast('Please consent to personal data processing under Indonesia PDP Law.', 'error');
                    return;
                }

                setBusy(seafarerForm, true);
                try {
                    const fd = new FormData(seafarerForm);
                    const certs = checkedValues('certifications', seafarerForm);
                    fd.delete('certifications');
                    fd.append('certifications', JSON.stringify(certs));

                    const res = await apiRequest('/seafarers/register', { method: 'POST', body: fd }, 60000);
                    const ref = (res && res.data && res.data.reference) ? ' Ref: ' + res.data.reference : '';
                    showToast('Registration received.' + ref + ' We will contact you within 2 working days.', 'success', 6000);
                    seafarerForm.reset();
                    const label = $('#cv-file-label');
                    if (label) label.textContent = 'Click to choose a file or drag it here';
                    const ctx = $('#apply-context');
                    if (ctx) ctx.classList.remove('is-visible');
                    const jobInput = $('#apply-job-id');
                    if (jobInput) jobInput.value = '';
                    closeModal('seafarer-modal');
                } catch (err) {
                    const msg = (err.data && err.data.message) || err.message || 'Submission failed. Please try again.';
                    showToast(msg, 'error');
                } finally {
                    setBusy(seafarerForm, false);
                }
            });
        }

        // Principal crew request
        const principalForm = $('#principal-form');
        if (principalForm) {
            principalForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const company = ($('#principal-company')?.value || '').trim();
                const email = ($('#principal-email')?.value || '').trim();
                const vessel = ($('#principal-vessel')?.value || '').trim();
                const joining = ($('#principal-joining')?.value || '').trim();
                const ranks = ($('#principal-ranks')?.value || '').trim();

                if (!company || !email || !vessel || !joining || !ranks) {
                    showToast('Please complete all required fields.', 'error');
                    return;
                }

                setBusy(principalForm, true);
                try {
                    const payload = {
                        company_name: company,
                        email,
                        vessel_type: vessel,
                        joining_date: joining,
                        required_ranks: ranks,
                        contract_duration: ($('#principal-duration')?.value || '').trim(),
                        flag_state: ($('#principal-flag')?.value || '').trim()
                    };
                    const res = await apiRequest('/principals/crew-request', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const ref = (res && res.data && res.data.reference) ? ' Ref: ' + res.data.reference : '';
                    showToast('Crew request received.' + ref + ' Proposals will follow within 24 hours.', 'success', 6000);
                    principalForm.reset();
                    closeModal('principal-modal');
                } catch (err) {
                    const msg = (err.data && err.data.message) || err.message || 'Submission failed. Please try again.';
                    showToast(msg, 'error');
                } finally {
                    setBusy(principalForm, false);
                }
            });
        }

        // Principal vacancy submission with optional photo
        const vacancyForm = $('#principal-vacancy-form');
        if (vacancyForm) {
            vacancyForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const status = $('[data-vacancy-submit-status]');
                const setStatus = (message, isError = false) => {
                    if (!status) return;
                    status.textContent = message;
                    status.style.color = isError ? 'var(--danger)' : 'var(--success)';
                };

                if (!vacancyForm.reportValidity()) {
                    setStatus('Please complete the required fields.', true);
                    return;
                }
                const photo = $('#pv-photo');
                if (photo && photo.files && photo.files[0] && photo.files[0].size > 15 * 1024 * 1024) {
                    setStatus('Photo must be 15 MB or smaller.', true);
                    return;
                }

                setBusy(vacancyForm, true);
                setStatus('Submitting vacancy for review…');
                try {
                    const formData = new FormData(vacancyForm);
                    const res = await apiRequest('/principals/vacancy', {
                        method: 'POST',
                        body: formData
                    }, 60000);
                    const id = res && res.data && res.data.id ? ' Reference: ' + res.data.id + '.' : '';
                    vacancyForm.reset();
                    setStatus('Vacancy submitted for review.' + id + ' Our crewing desk will contact you after verification.');
                    showToast('Vacancy submitted for review.' + id, 'success', 6000);
                    if (window.va && typeof window.va === 'function') {
                        window.va('event', { name: 'principal_vacancy_submitted' });
                    }
                } catch (err) {
                    const message = (err.data && err.data.message) || err.message || 'Submission failed. Please try again.';
                    setStatus(message, true);
                    showToast(message, 'error');
                } finally {
                    setBusy(vacancyForm, false);
                }
            });
        }

        // Contact form
        const contactForm = $('#contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const name = ($('#contact-name')?.value || '').trim();
                const email = ($('#contact-email')?.value || '').trim();
                const message = ($('#contact-message')?.value || '').trim();

                if (!name || !email || !message) {
                    showToast('Please fill out all contact fields.', 'error');
                    return;
                }

                setBusy(contactForm, true);
                try {
                    await apiRequest('/contact', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ name, email, message })
                    });
                    showToast('Message sent. We will reply during working hours.', 'success');
                    contactForm.reset();
                } catch (err) {
                    const msg = (err.data && err.data.message) || err.message || 'Failed to send message.';
                    showToast(msg, 'error');
                } finally {
                    setBusy(contactForm, false);
                }
            });
        }

        // Emergency replacement form
        const emergencyForm = $('#emergency-form');
        if (emergencyForm) {
            emergencyForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const company_name = ($('#em-company')?.value || '').trim();
                const email = ($('#em-email')?.value || '').trim();
                const vessel_type = $('#em-vessel')?.value || '';
                const joining_date = $('#em-join')?.value || '';
                const required_ranks = ($('#em-ranks')?.value || '').trim();
                const port = ($('#em-port')?.value || '').trim();
                const reason = $('#em-reason')?.value || '';
                const notes = ($('#em-notes')?.value || '').trim();

                if (!company_name || !email || !vessel_type || !joining_date || !required_ranks) {
                    showToast('Please fill out company, email, vessel, joining date, and rank.', 'error');
                    return;
                }

                setBusy(emergencyForm, true);
                try {
                    await apiRequest('/principals/emergency', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ company_name, email, vessel_type, joining_date, required_ranks, port, reason, notes })
                    });
                    showToast('Emergency request sent. Duty desk will respond within 30 minutes.', 'success');
                    emergencyForm.reset();
                } catch (err) {
                    const msg = (err.data && err.data.message) || err.message || 'Failed to send emergency request.';
                    showToast(msg, 'error');
                } finally {
                    setBusy(emergencyForm, false);
                }
            });
        }

        // Newsletter form
        const newsletterForm = $('#newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = ($('#newsletter-email')?.value || '').trim();
                if (!email) {
                    showToast('Please enter an email address.', 'error');
                    return;
                }
                setBusy(newsletterForm, true);
                try {
                    await apiRequest('/newsletter', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email })
                    });
                    showToast('Subscribed. Thank you!', 'success');
                    newsletterForm.reset();
                } catch (err) {
                    const msg = (err.data && err.data.message) || err.message || 'Subscription failed.';
                    showToast(msg, 'error');
                } finally {
                    setBusy(newsletterForm, false);
                }
            });
        }
    }

    function initInquiryButtons() {
        $$('[data-inquiry]').forEach(btn => {
            btn.addEventListener('click', () => {
                const message = btn.getAttribute('data-inquiry');
                showToast(message, 'info', 4500);
            });
        });
    }

    function initYear() {
        $$('[data-year]').forEach(el => {
            el.textContent = String(new Date().getFullYear());
        });
    }

    function initHeroSearch() {
        const form = $('.hero-search');
        if (!form) return;
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = ($('.hero-search__input', form)?.value || '').trim();
            const url = q ? `jobs.html?q=${encodeURIComponent(q)}` : 'jobs.html';
            window.location.href = url;
        });
    }

    function initHeroStats() {
        const nums = $$('.hero-stat__num[data-count]');
        if (!nums.length) return;
        const prefersReduced = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches;
        const finalise = (el) => {
            const target = Number(el.getAttribute('data-count')) || 0;
            const suffix = el.getAttribute('data-suffix') || '';
            el.textContent = target.toLocaleString('en-US') + suffix;
        };
        if (prefersReduced) { nums.forEach(finalise); return; }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                io.unobserve(el);
                const target = Number(el.getAttribute('data-count')) || 0;
                const suffix = el.getAttribute('data-suffix') || '';
                const dur = 1200;
                const start = performance.now();
                const step = (now) => {
                    const t = Math.min(1, (now - start) / dur);
                    const eased = 1 - Math.pow(1 - t, 3);
                    const val = Math.round(target * eased);
                    el.textContent = val.toLocaleString('en-US') + suffix;
                    if (t < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }, { threshold: 0.4 });
        nums.forEach((el) => {
            el.textContent = '0' + (el.getAttribute('data-suffix') || '');
            io.observe(el);
        });
    }

    function init() {
        initNavigation();
        markActiveNav();
        initReveal();
        initModals();
        initJobBoard();
        initHeroSearch();
        initHeroStats();
        initFileUpload();
        initForms();
        initInquiryButtons();
        initYear();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();