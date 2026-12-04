            <section data-panel="dashboard">
                <header class="admin-topbar admin-topbar--dashboard">
                    <div>
                        <p class="admin-greeting__eyebrow">Welcome back</p>
                        <h1 class="admin-greeting">Good day, <span data-admin-firstname>Admin</span>!</h1>
                        <p class="admin-datetime" data-admin-datetime>—</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-admin-refresh>Refresh data</button>
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-job>New vacancy</button>
                    </div>
                </header>

                <div class="metric-grid" data-metric-grid>
                    <div class="metric metric--accent">
                        <div class="metric__label">Open vacancies</div>
                        <div class="metric__value" data-metric="openJobs">–</div>
                        <div class="metric__hint" data-metric-hint="totalJobs">– total published</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Pending vacancies</div>
                        <div class="metric__value" data-metric="pendingJobs">–</div>
                        <div class="metric__hint">Submitted by principals</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Seafarer registrations</div>
                        <div class="metric__value" data-metric="seafarers">–</div>
                        <div class="metric__hint">Candidates in the pool</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Crew requests</div>
                        <div class="metric__value" data-metric="crewRequests">–</div>
                        <div class="metric__hint"><span data-metric-hint="openRequests">–</span> still open</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Unread messages</div>
                        <div class="metric__value" data-metric="unreadContacts">–</div>
                        <div class="metric__hint">In the contact inbox</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Newsletter subscribers</div>
                        <div class="metric__value" data-metric="subscribers">–</div>
                        <div class="metric__hint">Vacancy alert list</div>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="panel">
                        <div class="panel__head">
                            <div>
                                <h2>Recent activity</h2>
                                <p>Latest registrations and principal crew requests</p>
                            </div>
                        </div>
                        <div class="panel__body">
                            <div class="dashboard-split">
                                <div>
                                    <div class="metric__label">New seafarers</div>
                                    <div class="mini-list" data-recent="seafarers"></div>
                                </div>
                                <div>
                                    <div class="metric__label">Crew requests</div>
                                    <div class="mini-list" data-recent="requests"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel__head">
                            <div>
                                <h2>Latest vacancies</h2>
                                <p>Recently published positions</p>
                            </div>
                            <a href="#" class="btn btn--ghost btn--sm" data-view-link="jobs">View all</a>
                        </div>
                        <div class="panel__body">
                            <div class="mini-list" data-recent="jobs"></div>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel__head">
                            <div>
                                <h2>System health</h2>
                                <p>Errors and audit activity</p>
                            </div>
                            <a href="#" class="btn btn--ghost btn--sm" data-view-link="logs">Open logs</a>
                        </div>
                        <div class="panel__body">
                            <div class="health-grid">
                                <div class="health-tile">
                                    <span class="health-tile__label">Errors</span>
                                    <strong class="health-tile__value" data-health="errors">–</strong>
                                </div>
                                <div class="health-tile">
                                    <span class="health-tile__label">Active users</span>
                                    <strong class="health-tile__value" data-health="users">–</strong>
                                </div>
                                <div class="health-tile">
                                    <span class="health-tile__label">Published insight</span>
                                    <strong class="health-tile__value" data-health="insights">–</strong>
                                </div>
                            </div>
                            <div class="quick-actions">
                                <button type="button" class="btn btn--soft btn--sm" data-view-link="seafarers">Review seafarers</button>
                                <button type="button" class="btn btn--soft btn--sm" data-view-link="requests">Process requests</button>
                                <button type="button" class="btn btn--soft btn--sm" data-view-link="contacts">Open inbox</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
