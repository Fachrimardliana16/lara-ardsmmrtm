            <section data-panel="requests" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Crew Requests</h1>
                        <p>Specifications submitted by principals and ship managers.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-request>New request</button>
                    </div>
                </header>

                <div class="toolbar">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" placeholder="Search by company or vessel type" aria-label="Search crew requests" data-filter="requests">
                    </div>
                    <select data-filter-select="request-status" class="field toolbar-select" aria-label="Filter crew requests by status">
                        <option value="">All statuses</option>
                        <option value="new">New</option>
                        <option value="emergency">Emergency</option>
                        <option value="contacted">Contacted</option>
                        <option value="shortlisting">Shortlisting</option>
                        <option value="proposed">Proposed</option>
                        <option value="fulfilled">Fulfilled</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Company</th>
                                <th>Vessel</th>
                                <th>Ranks required</th>
                                <th>Target joining</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="requests"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="requests" hidden>No crew requests received yet.</div>
                </div>
            </section>
