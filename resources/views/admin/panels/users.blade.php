            <!-- Users -->            <section data-panel="users" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Users</h1>
                        <p>Console access for the crewing, content, and operations teams.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-user>Add user</button>
                    </div>
                </header>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Last sign-in</th>
                                <th style="text-align:right">Actions</th>
                            </tr>
                        </thead>
                        <tbody data-table="users"></tbody>
                    </table>
                    <div class="table-empty" data-table-empty="users" hidden>No console users yet.</div>
                </div>

                <form id="user-form" class="panel inline-form" data-user-id="" hidden>
                    <div class="panel__head">
                        <div>
                            <h2 id="user-form-title">Add a user</h2>
                            <p>Set a password and Active status so they can sign in.</p>
                        </div>
                    </div>
                    <div class="panel__body">
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="user-name">Full name <span class="req">*</span></label>
                                <input id="user-name" name="name" required placeholder="e.g. Siti Rahma">
                            </div>
                            <div class="field">
                                <label for="user-email">Email <span class="req">*</span></label>
                                <input id="user-email" name="email" type="email" required placeholder="name@ardsonmaritime.com">
                            </div>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="user-role">Role</label>
                                <select id="user-role" name="role"></select>
                            </div>
                            <div class="field">
                                <label for="user-status">Status</label>
                                <select id="user-status" name="status">
                                    <option value="invited">Invited</option>
                                    <option value="active">Active</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                        </div>
                        <div class="field">
                            <label for="user-password">Password</label>
                            <input id="user-password" name="password" type="password" autocomplete="new-password" placeholder="Leave blank to keep the current password">
                            <p class="field__note">Minimum 10 characters. Set a password and Active status to allow sign-in.</p>
                        </div>
                        <div class="inline-form__actions">
                            <button type="submit" class="btn btn--primary btn--sm">Save user</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-user-form-cancel>Cancel</button>
                        </div>
                    </div>
                </form>
            </section>
