            <section data-panel="subscribers" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Newsletter</h1>
                        <p>Seafarers and principals who opted in to vacancy alerts and maritime regulation updates. Export this list to your email tool to send a campaign.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-admin-export>Export list (.csv)</button>
                    </div>
                </header>

                <div class="metric-grid metric-grid--compact">
                    <div class="metric">
                        <div class="metric__label">Total subscribers</div>
                        <div class="metric__value" data-subscriber-count>–</div>
                        <div class="metric__hint">Opt-in mailing list</div>
                    </div>
                    <div class="metric">
                        <div class="metric__label">Latest signup</div>
                        <div class="metric__value metric__value--sm" data-subscriber-latest>–</div>
                        <div class="metric__hint">Most recent opt-in</div>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Subscribed</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="subscribers"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="subscribers" hidden>No subscribers yet.</div>
                </div>
            </section>
