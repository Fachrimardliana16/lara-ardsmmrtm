<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#062a44">
    <title>Admin Console — Ardson Maritime</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="../css/styles.min.css?v=6ceeef0d5e">
    <link rel="stylesheet" href="../css/admin.min.css?v=78800fdc90">
    <link rel="stylesheet" href="../css/admin-mobile.min.css?v=49790e8b5a">
</head>
<body>
<a class="skip-link" href="#admin-main">Skip to main content</a>
    <div id="toast-container" class="toast-container" role="region" aria-live="polite" aria-label="Notifications"></div>

    <div class="admin-layout">

        <aside class="admin-sidebar">
            <div class="admin-sidebar__brand">
                <span class="brand__mark" aria-hidden="true">A</span>
                <span class="brand__text">
                    <span class="brand__name">Ardson Maritime</span>
                    <span class="brand__sub">Admin Console</span>
                </span>
            </div>


                <span class="admin-sidebar__current" data-sidebar-current>Dashboard</span>
            <button type="button" class="admin-menu-toggle" data-admin-menu aria-expanded="false" aria-controls="admin-nav" aria-label="Open menu">
                <svg class="admin-menu-toggle__open" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg class="admin-menu-toggle__close" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            <nav class="admin-nav" id="admin-nav" aria-label="Admin sections">
                <div class="admin-nav__section">
                    <p class="admin-nav__group">Overview</p>
                    <a href="#" class="admin-nav__link is-active" data-view="dashboard">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6V11h-6v9zm0-16v5h6V4h-6z"/></svg>
                        <span class="admin-nav__label">Dashboard</span>
                    </a>
                    <button type="button" class="admin-nav__link admin-nav__link--button" data-admin-help>
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 115 0c0 1.5-2.5 2-2.5 3.5"/><path stroke-linecap="round" d="M12 17h.01"/></svg>
                        <span class="admin-nav__label">How to use</span>
                    </button>
                </div>

                <div class="admin-nav__section">
                    <p class="admin-nav__group">Crewing</p>
                    <a href="#" class="admin-nav__link" data-view="jobs">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4v6l8 4 8-4V7zM4 7l8 4m0 0l8-4m-8 4v8"/></svg>
                        <span class="admin-nav__label">Vacancies</span>
                        <span class="admin-nav__count" data-nav-count="jobs">–</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="seafarers">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4a4 4 0 100 8 4 4 0 000-8zm-7 16a7 7 0 0114 0"/></svg>
                        <span class="admin-nav__label">Seafarers</span>
                        <span class="admin-nav__count" data-nav-count="seafarers">–</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="requests">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span class="admin-nav__label">Crew Requests</span>
                        <span class="admin-nav__count" data-nav-count="requests">–</span>
                    </a>
                </div>

                <div class="admin-nav__section">
                    <p class="admin-nav__group">Engagement</p>
                    <a href="#" class="admin-nav__link" data-view="contacts">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/></svg>
                        <span class="admin-nav__label">Messages</span>
                        <span class="admin-nav__count admin-nav__count--alert" data-nav-count="unread">–</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="subscribers">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18v3H3zm0 6h18v3H3zm0 6h12v3H3z"/></svg>
                        <span class="admin-nav__label">Newsletter</span>
                        <span class="admin-nav__count" data-nav-count="subscribers">–</span>
                    </a>
                </div>

                <div class="admin-nav__section">
                    <p class="admin-nav__group">Website</p>
                    <a href="#" class="admin-nav__link" data-view="settings">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.7 1.7 0 00.3 1.9l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.9-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.9.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.9 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.9l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.9.3H10a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.9-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.9V10a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/></svg>
                        <span class="admin-nav__label">Site settings</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="insights">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h9l7 7v7a2 2 0 01-2 2zM14 4v7h7"/></svg>
                        <span class="admin-nav__label">Maritime Insight</span>
                        <span class="admin-nav__count" data-nav-count="insights">–</span>
                    </a>
                </div>

                <div class="admin-nav__section">
                    <p class="admin-nav__group">Access</p>
                    <a href="#" class="admin-nav__link" data-view="users">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1M9.5 7.5a3.5 3.5 0 107 0 3.5 3.5 0 00-7 0zM17 11a3 3 0 100-6M21 20v-1a4 4 0 00-3-3.87"/></svg>
                        <span class="admin-nav__label">Users</span>
                        <span class="admin-nav__count" data-nav-count="users">–</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="roles">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.4-3 8.2-7 9-4-.8-7-4.6-7-9V7l7-4z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l2 2 3.5-4"/></svg>
                        <span class="admin-nav__label">Roles &amp; permissions</span>
                    </a>
                </div>

                <div class="admin-nav__section">
                    <p class="admin-nav__group">System</p>
                    <a href="#" class="admin-nav__link" data-view="backups">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7c0-1.7 3.6-3 8-3s8 1.3 8 3-3.6 3-8 3-8-1.3-8-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 1.7 3.6 3 8 3s8-1.3 8-3V7M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg>
                        <span class="admin-nav__label">Backups</span>
                    </a>
                    <a href="#" class="admin-nav__link" data-view="logs">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4h9a1 1 0 011 1v14a1 1 0 01-1 1H6a1 1 0 01-1-1V7l3-3zM9 4v3H5m3 6h7m-7 4h5"/></svg>
                        <span class="admin-nav__label">Logs &amp; errors</span>
                        <span class="admin-nav__count admin-nav__count--alert" data-nav-count="errors">–</span>
                    </a>
                </div>

            </nav>
        </aside>

        <main class="admin-main" id="admin-main">

            <div class="admin-utilitybar">
                <div class="admin-utilitybar__left">
                    <span class="admin-utilitybar__view" data-topbar-view>Dashboard</span>
                </div>
                <div class="admin-utilitybar__actions">
                    <button type="button" class="admin-utilitybar__btn" data-admin-help aria-label="How to use">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9a2.5 2.5 0 115 0c0 1.5-2.5 2-2.5 3.5"/><path stroke-linecap="round" d="M12 17h.01"/></svg>
                        <span class="admin-utilitybar__label">How to use</span>
                    </button>

                    <div class="admin-notif">
                        <button type="button" class="admin-utilitybar__btn admin-notif__toggle" data-notif-toggle aria-expanded="false" aria-label="Notifications">
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 10-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path stroke-linecap="round" d="M10 21h4"/></svg>
                            <span class="admin-notif__badge" data-notif-badge hidden>0</span>
                        </button>
                        <div class="admin-notif__panel" data-notif-panel hidden>
                            <div class="admin-notif__head">
                                <strong>Notifications</strong>
                                <span>New work waiting for you</span>
                            </div>
                            <div class="admin-notif__body" data-notif-body>
                                <p class="admin-notif__empty">No new items.</p>
                            </div>
                        </div>
                    </div>

                    <div class="admin-user-menu">
                        <button type="button" class="admin-user-chip" data-user-menu-toggle aria-expanded="false" aria-label="Account menu">
                            <span class="admin-user-chip__avatar" data-profile-initials>AD</span>
                            <span class="admin-user-chip__text">
                                <strong data-profile-name>Admin</strong>
                                <small data-profile-email>admin@ardsonmaritime.com</small>
                            </span>
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div class="admin-user-menu__panel" data-user-menu-panel hidden>
                            <div class="admin-user-menu__identity">
                                <span class="admin-user-chip__avatar" data-profile-initials>AD</span>
                                <div>
                                    <strong data-profile-name>Admin</strong>
                                    <small data-profile-email>admin@ardsonmaritime.com</small>
                                </div>
                            </div>
                            <button type="button" class="admin-user-menu__item" data-open-profile>
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" d="M5 20a7 7 0 0114 0"/></svg>
                                My profile
                            </button>
                            <a href="/" class="admin-user-menu__item">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0l4-4m-4 4l4 4m8-11h3a1 1 0 011 1v14a1 1 0 01-1 1h-3"/></svg>
                                View website
                            </a>
                            <button type="button" class="admin-user-menu__item admin-user-menu__item--danger" data-admin-logout>
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Sign out
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard -->
            @include('admin.panels.dashboard')

            <!-- Jobs -->
            @include('admin.panels.jobs')

            <!-- Seafarers -->
            @include('admin.panels.seafarers')

            <!-- Crew requests -->
            @include('admin.panels.requests')

            <!-- Contacts -->
            @include('admin.panels.contacts')

            <!-- Subscribers -->
            @include('admin.panels.subscribers')

            <!-- Site settings -->
            @include('admin.panels.settings')

            <!-- Maritime Insight articles -->
            @include('admin.panels.insights')

            @include('admin.panels.users')

            <!-- Roles & permissions -->
            @include('admin.panels.roles')

            <!-- Backups -->
            @include('admin.panels.backups')

            <!-- Logs -->
            @include('admin.panels.logs')
        </main>
    </div>

    <!-- Job editor modal -->
    <div id="job-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="job-modal-title" aria-hidden="true">
        <div class="modal__panel">
            <button type="button" class="modal__close" data-modal-close="job-modal" aria-label="Close editor">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            <div class="modal__head">
                <span class="eyebrow" id="job-modal-eyebrow">New vacancy</span>
                <h2 id="job-modal-title">Publish a position</h2>
                <p>Fields marked with an asterisk are required.</p>
            </div>

            <form id="job-form" class="modal__form" novalidate data-job-id="">
                <div class="form-grid form-grid--2">
                    <div class="field">
                    <label for="job-title">Position / rank <span class="req">*</span></label>
                    <select id="job-title" name="title" required>
                    <option value="">Select a rank</option>
                    <optgroup label="Deck Department">
                    <option value="Master / Captain">Master / Captain</option>
                    <option value="Chief Officer">Chief Officer</option>
                    <option value="Second Officer">Second Officer</option>
                    <option value="Third Officer">Third Officer</option>
                    <option value="Fourth Officer">Fourth Officer</option>
                    <option value="Deck Cadet">Deck Cadet</option>
                    <option value="Bosun">Bosun</option>
                    <option value="Able Seaman (AB)">Able Seaman (AB)</option>
                    <option value="Ordinary Seaman (OS)">Ordinary Seaman (OS)</option>
                    <option value="Deck Rating">Deck Rating</option>
                    </optgroup>
                    <optgroup label="Engine Department">
                    <option value="Chief Engineer">Chief Engineer</option>
                    <option value="Second Engineer">Second Engineer</option>
                    <option value="Third Engineer">Third Engineer</option>
                    <option value="Fourth Engineer">Fourth Engineer</option>
                    <option value="Fifth Engineer">Fifth Engineer</option>
                    <option value="Engine Cadet">Engine Cadet</option>
                    <option value="ETO">ETO</option>
                    <option value="Electrician">Electrician</option>
                    <option value="Fitter">Fitter</option>
                    <option value="Motorman">Motorman</option>
                    <option value="Oiler">Oiler</option>
                    <option value="Wiper">Wiper</option>
                    <option value="Engine Rating">Engine Rating</option>
                    </optgroup>
                    </select>
                    </div>
                    <div class="field">
                    <label for="job-category">Department <span class="req">*</span></label>
                    <select id="job-category" name="category" required>
                    <option value="deck">Deck Department</option>
                    <option value="engine">Engine Department</option>
                    <option value="hotel">Hotel Department</option>
                    </select>
                    </div>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="job-vessel-type">Vessel type <span class="req">*</span></label>
                        <select id="job-vessel-type" name="vessel_type" required>
                            <option value="Container Vessel">Container Vessel</option>
                            <option value="Bulk Carrier">Bulk Carrier</option>
                            <option value="General Cargo">General Cargo</option>
                            <option value="Oil / Product Tanker">Oil / Product Tanker</option>
                            <option value="Chemical Tanker">Chemical Tanker</option>
                            <option value="LNG / LPG Carrier">LNG / LPG Carrier</option>
                            <option value="Offshore Vessel">Offshore Vessel</option>
                            <option value="Tugboat">Tugboat</option>
                            <option value="Supply Vessel (PSV / AHTS)">Supply Vessel (PSV / AHTS)</option>
                            <option value="Passenger / Cruise Ship">Passenger / Cruise Ship</option>
                            <option value="Ferry / Ro-Ro">Ferry / Ro-Ro</option>
                            <option value="Yacht">Yacht</option>
                            <option value="Fishing Vessel">Fishing Vessel</option>
                            <option value="Other Vessel">Other Vessel</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="job-vessel-name">Vessel name</label>
                        <input id="job-vessel-name" name="vessel_name" placeholder="e.g. MV Horizon">
                    </div>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="job-principal">Principal <span class="req">*</span></label>
                        <input id="job-principal" name="principal" required placeholder="e.g. Horizon Tankers S.A.">
                    </div>
                    <div class="field">
                        <label for="job-flag">Flag state</label>
                        <input id="job-flag" name="flag_state" placeholder="e.g. Panama">
                    </div>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="job-salary-min">Salary minimum (USD)</label>
                        <input id="job-salary-min" name="salary_min" type="number" min="0" placeholder="e.g. 5000">
                        <span class="field__hint">Optional — leave both salary fields blank to show “Negotiable”.</span>
                    </div>
                    <div class="field">
                        <label for="job-salary-max">Salary maximum (USD)</label>
                        <input id="job-salary-max" name="salary_max" type="number" min="0" placeholder="e.g. 6000">
                    </div>
                </div>

                <div class="field">
                    <label for="job-photo">Vacancy photo</label>
                    <input id="job-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp,image/avif,image/tiff,image/gif">
                    <div class="job-photo-preview" data-job-photo-preview hidden>
                        <img alt="" data-job-photo-img>
                    </div>
                    <div class="job-photo-actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-job-photo-remove hidden>Remove photo</button>
                        <span class="field__hint" data-job-photo-status>Optional. Compressed to WebP automatically.</span>
                    </div>
                    <input type="hidden" id="job-image" name="image">
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="job-joining">Target joining date</label>
                        <input id="job-joining" name="joining_date" type="date">
                    </div>
                    <div class="field">
                        <label for="job-duration">Contract duration</label>
                        <input id="job-duration" name="contract_duration" placeholder="e.g. 4 months">
                    </div>
                </div>

                <div class="field">
                    <label for="job-status">Status</label>
                    <select id="job-status" name="status">
                        <option value="pending">Pending review</option>
                        <option value="open">Open</option>
                        <option value="filled">Filled</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="principal-submission" data-job-submission hidden>
                    <strong>Submitted by principal</strong>
                    <p data-job-submission-contact></p>
                    <p data-job-submission-notes></p>
                </div>

                <button type="submit" class="btn btn--primary btn--block">Save vacancy</button>
            </form>
        </div>
    </div>

    <!-- Insight article editor -->
    <div id="insight-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="insight-modal-title" aria-hidden="true">
        <div class="modal__panel modal__panel--wide">
            <button type="button" class="modal__close" data-modal-close="insight-modal" aria-label="Close editor">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            <div class="modal__head">
                <span class="eyebrow" id="insight-modal-eyebrow">New article</span>
                <h2 id="insight-modal-title">Write a Maritime Insight article</h2>
                <p>Body accepts basic HTML — headings, paragraphs, lists, and emphasis.</p>
            </div>

            <form id="insight-form" class="modal__form" novalidate data-insight-id="">
                <div class="field">
                    <label for="insight-title">Title <span class="req">*</span></label>
                    <input id="insight-title" name="title" required placeholder="e.g. STCW and medical document checklist for 2026">
                </div>

                <div class="form-grid form-grid--3">
                    <div class="field">
                        <label for="insight-slug">Slug</label>
                        <input id="insight-slug" name="slug" placeholder="auto-generated from title">
                        <span class="field__hint">Leave blank to derive it from the title.</span>
                    </div>
                    <div class="field">
                        <label for="insight-tag">Category tag</label>
                        <input id="insight-tag" name="tag" placeholder="Career guide">
                    </div>
                    <div class="field">
                        <label for="insight-date">Publish date</label>
                        <input id="insight-date" name="date" type="date">
                    </div>
                </div>

                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="insight-read">Reading time</label>
                        <input id="insight-read" name="read" placeholder="4 min read">
                    </div>
                    <div class="field">
                        <label for="insight-status">Status</label>
                        <select id="insight-status" name="status">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="insight-image">Cover image URL</label>
                    <input id="insight-image" name="image" placeholder="https://images.unsplash.com/…">
                </div>

                <div class="field">
                    <label for="insight-lede">Standfirst / summary</label>
                    <textarea id="insight-lede" name="lede" rows="3" placeholder="One or two sentences shown on the listing card and in search results."></textarea>
                </div>

                <div class="field">
                    <label for="insight-body">Article body (HTML)</label>
                    <textarea id="insight-body" name="body" rows="14" placeholder="<h2>Section heading</h2>&#10;<p>Paragraph text…</p>"></textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--block">Save article</button>
            </form>
        </div>
    </div>

    <!-- Hero slide editor -->
    <div id="slide-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="slide-modal-title" aria-hidden="true">
        <div class="modal__panel">
            <button type="button" class="modal__close" data-modal-close="slide-modal" aria-label="Close slide editor">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>

            <div class="modal__head">
                <span class="eyebrow" id="slide-modal-eyebrow">New slide</span>
                <h2 id="slide-modal-title">Hero slide</h2>
                <p>Images and videos are compressed to WebP / WebM + MP4 on upload.</p>
            </div>

            <form id="slide-form" class="modal__form" novalidate data-slide-id="">
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="slide-type">Media type</label>
                        <select id="slide-type" name="type">
                            <option value="image">Image</option>
                            <option value="video">Video</option>
                            <option value="text">Text only</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="slide-duration">Duration (ms)</label>
                        <input id="slide-duration" name="duration" type="number" min="2000" step="500" value="7000">
                    </div>
                </div>

                <!-- Image -->
                <div class="field" data-slide-media="image">
                    <label>Image</label>
                    <div class="dropzone" data-slide-drop="image" tabindex="0">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4 3 3 4-4 5 5M4 6h16M4 18h16"/></svg>
                        <span class="dropzone__label">Drop image or click to upload</span>
                        <span class="dropzone__hint">JPG, PNG, or WebP — up to 50MB. Compressed to WebP automatically.</span>
                        <input type="file" class="sr-only" data-slide-file="image" accept="image/*">
                    </div>
                    <input id="slide-image" name="image" placeholder="…or paste an image URL">
                    <div class="inline-form__actions" style="margin-top:.5rem;align-items:center">
                        <button type="button" class="btn btn--soft btn--sm" data-optimize-image-url>Optimize URL to WebP</button>
                        <span class="muted-small" data-image-url-status>Download, resize, and compress once; the saved slide uses the local WebP.</span>
                    </div>
                    <div class="slide-preview" data-slide-preview="image" hidden>
                        <img alt="" loading="lazy">
                        <button type="button" class="btn btn--ghost btn--sm" data-slide-clear="image">Remove</button>
                    </div>
                </div>

                <!-- Video -->
                <div data-slide-media="video" hidden>
                    <div class="field">
                        <label>Video (primary WebM)</label>
                        <div class="dropzone" data-slide-drop="video" tabindex="0">
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M10 9l5 3-5 3z"/></svg>
                            <span class="dropzone__label">Drop video or click to upload</span>
                            <span class="dropzone__hint">MP4, MOV, or WebM up to 100MB. Compressed to WebM + MP4 with poster.</span>
                            <input type="file" class="sr-only" data-slide-file="video" accept="video/*">
                        </div>
                        <input id="slide-video" name="video" placeholder="…or paste a video URL">
                    </div>
                    <div class="form-grid form-grid--2">
                        <div class="field">
                            <label for="slide-video-fallback">MP4 fallback URL</label>
                            <input id="slide-video-fallback" name="video_fallback" placeholder="Auto-filled by upload">
                        </div>
                        <div class="field">
                            <label for="slide-poster">Poster image URL</label>
                            <input id="slide-poster" name="poster" placeholder="Auto-filled by upload">
                        </div>
                    </div>
                    <div class="slide-preview" data-slide-preview="video" hidden>
                        <video muted controls playsinline></video>
                        <button type="button" class="btn btn--ghost btn--sm" data-slide-clear="video">Remove</button>
                    </div>
                </div>

                <div class="field">
                    <label for="slide-eyebrow">Eyebrow</label>
                    <input id="slide-eyebrow" name="eyebrow" placeholder="Indonesian Maritime Manning Agency">
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="slide-title">Headline (first part)</label>
                        <input id="slide-title" name="title" placeholder="Verified seafarers,">
                    </div>
                    <div class="field">
                        <label for="slide-title-accent">Headline (accent)</label>
                        <input id="slide-title-accent" name="title_accent" placeholder="ready for the world's fleets">
                    </div>
                </div>
                <div class="field">
                    <label for="slide-lede">Intro paragraph</label>
                    <textarea id="slide-lede" name="lede" rows="3"></textarea>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="slide-badge-title">Badge title</label>
                        <input id="slide-badge-title" name="badge_title" placeholder="MLC 2006 compliant">
                    </div>
                    <div class="field">
                        <label for="slide-badge-text">Badge text</label>
                        <input id="slide-badge-text" name="badge_text" placeholder="Zero recruitment fees">
                    </div>
                </div>

                <p class="field__hint" data-slide-upload-status></p>
                <button type="submit" class="btn btn--primary btn--block">Save slide</button>
            </form>
        </div>
    </div>

    <!-- Seafarer detail modal -->
    <div id="seafarer-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="seafarer-modal-title" aria-hidden="true">
        <div class="modal__panel">
            <button type="button" class="modal__close" data-modal-close="seafarer-modal" aria-label="Close seafarer detail">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow" data-seafarer-ref>Seafarer profile</span>
                <h2 id="seafarer-modal-title" data-seafarer-title>Seafarer</h2>
                <p data-seafarer-subtitle>Registration details and screening notes.</p>
            </div>
            <div class="modal__form" data-seafarer-detail></div>
        </div>
    </div>

    <!-- Generic record detail modal (all tables) -->
    <div id="record-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="record-modal-title" aria-hidden="true">
        <div class="modal__panel">
            <button type="button" class="modal__close" data-modal-close="record-modal" aria-label="Close detail">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow" data-record-eyebrow>Record</span>
                <h2 id="record-modal-title" data-record-title>Record detail</h2>
                <p data-record-subtitle></p>
            </div>
            <div class="modal__form record-detail" data-record-body></div>
        </div>
    </div>

    <!-- How to use -->
    <div id="help-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="help-modal-title" aria-hidden="true">
        <div class="modal__panel modal__panel--wide">
            <button type="button" class="modal__close" data-modal-close="help-modal" aria-label="Close guide">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow">Admin guide</span>
                <h2 id="help-modal-title">How to use the console</h2>
                <p>Alur data dari website publik ke admin, arti status, dan langkah harian.</p>
            </div>
            <div class="help-body">
                <details open>
                    <summary>Alur data: publik → admin</summary>
                    <ol class="help-flow">
                        <li><strong>Seafarer</strong> mendaftar lewat form di <code>/seafarers</code> atau modal homepage. Data masuk ke <strong>Seafarers</strong> dengan status <code>new</code> dan memicu notifikasi bell.</li>
                        <li><strong>Principal / shipowner</strong> mengirim crew request lewat <code>/principals</code> atau modal homepage. Data masuk ke <strong>Crew Requests</strong> dengan status <code>new</code>.</li>
                        <li>Admin membuka crew request, lalu klik <strong>Create vacancy</strong> untuk menerbitkan lowongan dengan data yang sudah terisi.</li>
                        <li>Lowongan tampil di <code>/jobs</code> dan homepage. Seafarer yang tertarik klik <strong>Apply now</strong> lalu mengisi form registrasi.</li>
                        <li>Admin memproses kandidat di <strong>Seafarers</strong> dan principal di <strong>Crew Requests</strong> sampai placement selesai.</li>
                    </ol>
                </details>
                <details>
                    <summary>Siapa membuat apa</summary>
                    <ul class="help-list">
                        <li><strong>Vacancies</strong> — dibuat admin, diproses admin.</li>
                        <li><strong>Seafarers</strong> — dibuat publik; admin hanya mengubah status dan melihat CV.</li>
                        <li><strong>Crew Requests</strong> — dibuat publik; admin mengubah status atau membuat vacancy dari request.</li>
                        <li><strong>Site settings &amp; Maritime Insight</strong> — dibuat admin, langsung tampil di website.</li>
                    </ul>
                </details>
                <details>
                    <summary>Arti status</summary>
                    <ul class="help-list">
                        <li><strong>Vacancy:</strong> <code>open</code> → <code>filled</code> / <code>closed</code>.</li>
                        <li><strong>Seafarer:</strong> <code>new</code> → <code>screening</code> → <code>verified</code> → <code>proposed</code>; <code>rejected</code> bila tidak lolos.</li>
                        <li><strong>Crew request:</strong> <code>new</code> / <code>emergency</code> → <code>contacted</code> → <code>shortlisting</code> → <code>proposed</code> → <code>fulfilled</code> / <code>closed</code>.</li>
                        <li><strong>Message:</strong> <code>unread</code> → <code>read</code> → <code>replied</code> / <code>archived</code>.</li>
                    </ul>
                </details>
                <details>
                    <summary>Langkah harian</summary>
                    <ol class="help-flow">
                        <li>Buka bell notifikasi untuk melihat seafarer dan crew request baru.</li>
                        <li>Buka record, baca detail, lalu ubah status sesuai proses.</li>
                        <li>Gunakan <strong>Create vacancy</strong> pada crew request untuk membuka lowongan.</li>
                        <li>Balas principal lewat tombol email atau WhatsApp yang tersedia.</li>
                    </ol>
                </details>
                <details>
                    <summary>Input data manual</summary>
                    <ul class="help-list">
                        <li><strong>New seafarer</strong> dan <strong>New request</strong> membuat record langsung dari admin, tanpa menunggu form publik.</li>
                        <li>Seafarer yang dibuat admin tidak punya file CV. Minta kandidat mendaftar lewat form publik bila CV diperlukan.</li>
                        <li>Semua field bertanda <span class="req">*</span> wajib diisi.</li>
                    </ul>
                </details>
                <details>
                    <summary>Profil &amp; notifikasi</summary>
                    <ul class="help-list">
                        <li>Klik chip user di kanan atas → <strong>My profile</strong> untuk mengganti nama, email, dan password.</li>
                        <li>Setiap user punya password sendiri. Admin bisa mengatur password lewat menu <strong>Users</strong>.</li>
                        <li>Badge bell menghitung item baru sejak terakhir dibuka; state disimpan per browser.</li>
                    </ul>
                </details>
            </div>
        </div>
    </div>

    <!-- My profile -->
    <div id="profile-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="profile-modal-title" aria-hidden="true">
        <div class="modal__panel">
            <button type="button" class="modal__close" data-modal-close="profile-modal" aria-label="Close profile">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow">Account</span>
                <h2 id="profile-modal-title">My profile</h2>
                <p>Update your display name, email, or password.</p>
            </div>
            <form id="profile-form" class="modal__form" novalidate>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="profile-name">Full name</label>
                        <input id="profile-name" name="name" type="text" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="profile-email">Email</label>
                        <input id="profile-email" name="email" type="email" required autocomplete="email">
                    </div>
                </div>
                <div class="profile-meta">
                    <span>Role: <strong data-profile-role>—</strong></span>
                    <span>Status: <strong data-profile-status>—</strong></span>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="profile-current-password">Current password</label>
                        <input id="profile-current-password" type="password" autocomplete="current-password" placeholder="Required to change password">
                    </div>
                    <div class="field">
                        <label for="profile-new-password">New password</label>
                        <input id="profile-new-password" type="password" autocomplete="new-password" placeholder="Leave blank to keep current">
                    </div>
                </div>
                <div class="field">
                    <label for="profile-confirm-password">Confirm new password</label>
                    <input id="profile-confirm-password" type="password" autocomplete="new-password" placeholder="Repeat the new password">
                </div>
                <p class="field__note">Minimum 10 characters. Changing the password signs out your other sessions.</p>
                <button type="submit" class="btn btn--primary btn--block">Save profile</button>
            </form>
        </div>
    </div>

    <!-- Add seafarer -->
    <div id="seafarer-create-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="seafarer-create-title" aria-hidden="true">
        <div class="modal__panel modal__panel--wide">
            <button type="button" class="modal__close" data-modal-close="seafarer-create-modal" aria-label="Close seafarer form">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow">Manual entry</span>
                <h2 id="seafarer-create-title">Add seafarer</h2>
                <p>Create a seafarer record without waiting for the public form.</p>
            </div>
            <form id="seafarer-create-form" class="modal__form" novalidate>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="seafarer-create-name">Full name <span class="req">*</span></label>
                        <input id="seafarer-create-name" name="name" type="text" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="seafarer-create-email">Email <span class="req">*</span></label>
                        <input id="seafarer-create-email" name="email" type="email" required autocomplete="email">
                    </div>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="seafarer-create-phone">Phone / WhatsApp <span class="req">*</span></label>
                        <input id="seafarer-create-phone" name="phone" type="tel" required autocomplete="tel">
                    </div>
                    <div class="field">
                        <label for="seafarer-create-rank">Applied rank <span class="req">*</span></label>
                        <select id="seafarer-create-rank" name="applied_rank" required>
                            <option value="">Select a rank</option>
                            <option value="Master / Captain">Master / Captain</option>
                            <option value="Chief Officer">Chief Officer</option>
                            <option value="Second Officer">Second Officer</option>
                            <option value="Third Officer">Third Officer</option>
                            <option value="Fourth Officer">Fourth Officer</option>
                            <option value="Deck Cadet">Deck Cadet</option>
                            <option value="Bosun">Bosun</option>
                            <option value="Able Seaman (AB)">Able Seaman (AB)</option>
                            <option value="Ordinary Seaman (OS)">Ordinary Seaman (OS)</option>
                            <option value="Deck Rating">Deck Rating</option>
                            <option value="Chief Engineer">Chief Engineer</option>
                            <option value="Second Engineer">Second Engineer</option>
                            <option value="Third Engineer">Third Engineer</option>
                            <option value="Fourth Engineer">Fourth Engineer</option>
                            <option value="Fifth Engineer">Fifth Engineer</option>
                            <option value="Engine Cadet">Engine Cadet</option>
                            <option value="ETO">ETO</option>
                            <option value="Electrician">Electrician</option>
                            <option value="Fitter">Fitter</option>
                            <option value="Motorman">Motorman</option>
                            <option value="Oiler">Oiler</option>
                            <option value="Wiper">Wiper</option>
                            <option value="Engine Rating">Engine Rating</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="seafarer-create-vessel">Vessel experience</label>
                        <select id="seafarer-create-vessel" name="vessel_experience">
                            <option value="Container Vessel">Container Vessel</option>
                            <option value="Bulk Carrier">Bulk Carrier</option>
                            <option value="General Cargo">General Cargo</option>
                            <option value="Oil / Product Tanker">Oil / Product Tanker</option>
                            <option value="Chemical Tanker">Chemical Tanker</option>
                            <option value="LNG / LPG Carrier">LNG / LPG Carrier</option>
                            <option value="Offshore Vessel">Offshore Vessel</option>
                            <option value="Tugboat">Tugboat</option>
                            <option value="Supply Vessel (PSV / AHTS)">Supply Vessel (PSV / AHTS)</option>
                            <option value="Passenger / Cruise Ship">Passenger / Cruise Ship</option>
                            <option value="Ferry / Ro-Ro">Ferry / Ro-Ro</option>
                            <option value="Yacht">Yacht</option>
                            <option value="Fishing Vessel">Fishing Vessel</option>
                            <option value="Other Vessel">Other Vessel</option>
                            <option value="No Experience">No Experience</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="seafarer-create-status">Status</label>
                        <select id="seafarer-create-status" name="status">
                            <option value="new">New</option>
                            <option value="screening">Screening</option>
                            <option value="verified">Verified</option>
                            <option value="proposed">Proposed</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <fieldset class="check-grid">
                    <legend>Valid documents</legend>
                    <label class="check"><input type="checkbox" name="certifications" value="Passport" checked> Passport</label>
                    <label class="check"><input type="checkbox" name="certifications" value="Seaman's Book" checked> Seaman's Book</label>
                    <label class="check"><input type="checkbox" name="certifications" value="BST (Basic Safety Training)" checked> BST</label>
                    <label class="check"><input type="checkbox" name="certifications" value="Medical Certificate (Fit for Sea Service)"> Medical</label>
                </fieldset>
                <div class="field">
                    <label for="seafarer-create-notes">Notes</label>
                    <textarea id="seafarer-create-notes" name="notes" rows="3" placeholder="Internal screening notes"></textarea>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Save seafarer</button>
            </form>
        </div>
    </div>

    <!-- Add crew request -->
    <div id="crew-request-create-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="crew-request-create-title" aria-hidden="true">
        <div class="modal__panel modal__panel--wide">
            <button type="button" class="modal__close" data-modal-close="crew-request-create-modal" aria-label="Close crew request form">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="modal__head">
                <span class="eyebrow">Manual entry</span>
                <h2 id="crew-request-create-title">Add crew request</h2>
                <p>Create a principal request directly from the console.</p>
            </div>
            <form id="crew-request-create-form" class="modal__form" novalidate>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="request-create-company">Company name <span class="req">*</span></label>
                        <input id="request-create-company" name="company_name" type="text" required autocomplete="organization">
                    </div>
                    <div class="field">
                        <label for="request-create-email">Contact email <span class="req">*</span></label>
                        <input id="request-create-email" name="email" type="email" required autocomplete="email">
                    </div>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="request-create-vessel">Vessel type <span class="req">*</span></label>
                        <select id="request-create-vessel" name="vessel_type" required>
                            <option value="Container Vessel">Container Vessel</option>
                            <option value="Bulk Carrier">Bulk Carrier</option>
                            <option value="General Cargo">General Cargo</option>
                            <option value="Oil / Product Tanker">Oil / Product Tanker</option>
                            <option value="Chemical Tanker">Chemical Tanker</option>
                            <option value="LNG / LPG Carrier">LNG / LPG Carrier</option>
                            <option value="Offshore Vessel">Offshore Vessel</option>
                            <option value="Tugboat">Tugboat</option>
                            <option value="Supply Vessel (PSV / AHTS)">Supply Vessel (PSV / AHTS)</option>
                            <option value="Passenger / Cruise Ship">Passenger / Cruise Ship</option>
                            <option value="Ferry / Ro-Ro">Ferry / Ro-Ro</option>
                            <option value="Yacht">Yacht</option>
                            <option value="Fishing Vessel">Fishing Vessel</option>
                            <option value="Other Vessel">Other Vessel</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="request-create-joining">Target joining date <span class="req">*</span></label>
                        <input id="request-create-joining" name="joining_date" type="date" required>
                    </div>
                </div>
                <div class="field">
                    <label for="request-create-ranks">Required ranks and quantity <span class="req">*</span></label>
                    <textarea id="request-create-ranks" name="required_ranks" rows="3" required placeholder="e.g. 1 Chief Engineer, 2 Able Seaman (AB)"></textarea>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="request-create-duration">Contract duration</label>
                        <input id="request-create-duration" name="contract_duration" type="text" placeholder="e.g. 4 months">
                    </div>
                    <div class="field">
                        <label for="request-create-flag">Flag state</label>
                        <input id="request-create-flag" name="flag_state" type="text" placeholder="e.g. Panama">
                    </div>
                </div>
                <div class="form-grid form-grid--2">
                    <div class="field">
                        <label for="request-create-status">Status</label>
                        <select id="request-create-status" name="status">
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="shortlisting">Shortlisting</option>
                            <option value="proposed">Proposed</option>
                            <option value="fulfilled">Fulfilled</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="request-create-notes">Notes</label>
                        <textarea id="request-create-notes" name="notes" rows="2" placeholder="Internal notes"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn--primary btn--block">Save request</button>
            </form>
        </div>
    </div>

    <script>
        window.ARDSON_ADMIN_CONFIG = { apiBase: '/api/v1/admin', login: '/admin/login' };
        window.ARDSON_ADMIN_TOKEN = sessionStorage.getItem('ardson_admin_token');
        if (!window.ARDSON_ADMIN_TOKEN) {
            window.location.replace('/admin/login');
        }
    </script>
    <script src="../js/sanitize.min.js?v=0ab2235321" defer></script>
    <script src="../js/admin-utils.min.js?v=a6bf817fcb" defer></script>
    <script src="../js/admin.min.js?v=e8f2b77e48" defer></script>
</body>
</html>
