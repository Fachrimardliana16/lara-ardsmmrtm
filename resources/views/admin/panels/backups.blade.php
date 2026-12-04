            <section data-panel="backups" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Backups</h1>
                        <p>Snapshots of settings, vacancies, candidates, and console users.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-create-backup>Create backup</button>
                    </div>
                </header>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Contents</th>
                                <th>Size</th>
                                <th>Created by</th>
                                <th>Created</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="backups"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="backups" hidden>No backups yet.</div>
                </div>
            </section>
