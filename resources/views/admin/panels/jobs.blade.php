            <section data-panel="jobs" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Vacancies</h1>
                        <p>Publish, edit, and close crew positions across the fleet.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-job>New vacancy</button>
                    </div>
                </header>

                <div class="toolbar">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" placeholder="Search by rank, vessel, or principal" aria-label="Search vacancies" data-filter="jobs">
                    </div>
                    <select data-filter-select="status" class="field toolbar-select" aria-label="Filter vacancies by status">
                        <option value="">All statuses</option>
                        <option value="pending">Pending review</option>
                        <option value="open">Open</option>
                        <option value="filled">Filled</option>
                        <option value="closed">Closed</option>
                    </select>
                    <select data-filter-select="category" class="field toolbar-select" aria-label="Filter vacancies by category">
                        <option value="">All departments</option>
                        <option value="deck">Deck Department</option>
                        <option value="engine">Engine Department</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Vessel</th>
                                <th>Principal</th>
                                <th>Salary (USD)</th>
                                <th>Joining</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="jobs"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="jobs" hidden>No vacancies match the current filters.</div>
                </div>
            </section>
