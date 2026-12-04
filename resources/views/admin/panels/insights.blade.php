            <section data-panel="insights" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Maritime Insight</h1>
                        <p>Write and publish articles for seafarers and principals. Changes go live on the site immediately.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-insight>New article</button>
                    </div>
                </header>

                <div class="toolbar">
                    <div class="toolbar-search">
                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input type="search" placeholder="Search by title or tag" aria-label="Search articles" data-filter="insights">
                    </div>
                    <select data-filter-select="insight-status" class="field toolbar-select" aria-label="Filter insight articles by status">
                        <option value="">All statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Tag</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="insights"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="insights" hidden>No articles yet.</div>
                </div>
            </section>
