            <section data-panel="roles" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Roles &amp; permissions</h1>
                        <p>Decide which parts of the console each role can open and change.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--primary btn--sm" data-admin-new-role>New role</button>
                    </div>
                </header>

                <div class="role-grid" data-role-grid></div>

                <form id="role-form" class="panel inline-form" data-role-id="" hidden>
                    <div class="panel__head">
                        <div>
                            <h2 id="role-form-title">Create a role</h2>
                            <p>Permissions apply to every user assigned to this role.</p>
                        </div>
                    </div>
                    <div class="panel__body">
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="role-name">Role name <span class="req">*</span></label>
                                <input id="role-name" name="name" required placeholder="e.g. Fleet Coordinator">
                            </div>
                            <div class="field">
                                <label for="role-description">Description</label>
                                <input id="role-description" name="description" placeholder="What this role is responsible for">
                            </div>
                        </div>
                        <fieldset class="perm-fieldset">
                            <legend>Permissions</legend>
                            <div class="perm-grid" data-perm-grid></div>
                        </fieldset>
                        <div class="inline-form__actions">
                            <button type="submit" class="btn btn--primary btn--sm">Save role</button>
                            <button type="button" class="btn btn--ghost btn--sm" data-role-form-cancel>Cancel</button>
                        </div>
                    </div>
                </form>
            </section>
