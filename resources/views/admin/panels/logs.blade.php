            <section data-panel="logs" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Logs &amp; errors</h1>
                        <p>Console activity, security events, and system failures.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-admin-clear-logs>Clear shown logs</button>
                    </div>
                </header>

                <div class="log-summary" aria-label="Log summary">
                    <div class="log-summary__card log-summary__card--all">
                        <span>All events</span>
                        <strong data-log-summary="all">–</strong>
                    </div>
                    <div class="log-summary__card log-summary__card--info">
                        <span>Info</span>
                        <strong data-log-summary="info">–</strong>
                    </div>
                    <div class="log-summary__card log-summary__card--warning">
                        <span>Warning</span>
                        <strong data-log-summary="warning">–</strong>
                    </div>
                    <div class="log-summary__card log-summary__card--error">
                        <span>Error</span>
                        <strong data-log-summary="error">–</strong>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="log-tabs" role="tablist" aria-label="Log level">
                        <button type="button" class="log-tab is-active" data-log-level="all" role="tab" aria-selected="true">All <span data-log-count="all">–</span></button>
                        <button type="button" class="log-tab" data-log-level="info" role="tab" aria-selected="false">Info <span data-log-count="info">–</span></button>
                        <button type="button" class="log-tab" data-log-level="warning" role="tab" aria-selected="false">Warning <span data-log-count="warning">–</span></button>
                        <button type="button" class="log-tab" data-log-level="error" role="tab" aria-selected="false">Error <span data-log-count="error">–</span></button>
                    </div>
                </div>

                <div class="log-list" data-log-list></div>
                <div class="table-empty" data-table-empty="logs" hidden>No log entries at this level.</div>
            </section>
