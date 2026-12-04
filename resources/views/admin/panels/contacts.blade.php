            <section data-panel="contacts" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Messages</h1>
                        <p>Enquiries from the public contact form — reply, triage, and archive.</p>
                    </div>
                </header>

                <div class="toolbar">
                    <div class="log-tabs" role="tablist" aria-label="Message status">
                        <button type="button" class="log-tab is-active" data-message-filter="all" role="tab" aria-selected="true">All</button>
                        <button type="button" class="log-tab" data-message-filter="unread" role="tab" aria-selected="false">Unread</button>
                        <button type="button" class="log-tab" data-message-filter="read" role="tab" aria-selected="false">Read</button>
                        <button type="button" class="log-tab" data-message-filter="replied" role="tab" aria-selected="false">Replied</button>
                        <button type="button" class="log-tab" data-message-filter="archived" role="tab" aria-selected="false">Archived</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>From</th>
                                <th>Message</th>
                                <th>Received</th>
                                <th>Status</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="contacts"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="contacts" hidden>No messages yet.</div>
                </div>
            </section>
