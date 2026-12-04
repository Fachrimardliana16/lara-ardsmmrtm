            <section data-panel="seafarers" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Seafarers</h1>
                        <p>Candidates who have registered through the public portal.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-seafarer>New seafarer</button>
                    </div>
                </header>

                <div class="toolbar">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" placeholder="Search by name, email, or rank" aria-label="Search seafarers" data-filter="seafarers">
                    </div>
                    <select data-filter-select="seafarer-status" class="field toolbar-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="new">New</option>
                        <option value="screening">Screening</option>
                        <option value="verified">Verified</option>
                        <option value="proposed">Proposed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Seafarer</th>
                                <th>Rank &amp; vessel</th>
                                <th>Certifications</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="seafarers"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="seafarers" hidden>No seafarer registrations yet.</div>
                </div>
            </section>
