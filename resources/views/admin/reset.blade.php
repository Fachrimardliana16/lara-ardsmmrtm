@verbatim
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#062a44">
    <title>Set Password — Ardson Maritime</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.min.css?v=c6f3ebeab1">
    <style>
        body { background: var(--sea-950); }
        .auth-wrap { min-height: 100vh; display: grid; place-items: center; padding: 2rem 1.5rem; position: relative; overflow: hidden; }
        .auth-wrap::before { content: ""; position: absolute; inset: 0; background: radial-gradient(60% 50% at 20% 20%, rgba(27,134,196,.22), transparent 70%), radial-gradient(50% 40% at 85% 80%, rgba(18,104,160,.18), transparent 70%); pointer-events: none; }
        .auth-card { position: relative; width: min(420px, 100%); background: #fff; border-radius: var(--r-xl); box-shadow: 0 30px 70px -30px rgba(4,29,48,.6); padding: 2.75rem 2.5rem; }
        .auth-card__brand { display: flex; align-items: center; gap: .7rem; margin-bottom: 1.75rem; }
        .auth-card__brand .brand__mark { background: var(--sea-800); }
        .auth-card h1 { font-family: var(--serif); font-size: 2rem; line-height: 1.1; color: var(--sea-950); margin: 0 0 .4rem; letter-spacing: -.02em; }
        .auth-card p { color: var(--ink-soft); font-size: .9rem; margin: 0 0 1.75rem; }
        .auth-card .btn { margin-top: 1.25rem; }
        @media (max-width: 480px) { .auth-card { padding: 1.75rem 1.35rem; } .auth-card h1 { font-size: 1.7rem; } }
        .auth-meta { position: absolute; bottom: 1.5rem; left: 0; right: 0; text-align: center; color: rgba(255,255,255,.5); font-size: .75rem; letter-spacing: .04em; }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="auth-card__brand">
                <span class="brand__mark" aria-hidden="true">A</span>
                <span class="brand__text">
                    <span class="brand__name">Ardson Maritime</span>
                    <span class="brand__sub">Admin Console</span>
                </span>
            </div>

            <h1>Set a password</h1>
            <p>This one-time link lets you activate your account or replace a forgotten password.</p>

            <form id="reset-form" novalidate>
                <div class="form-grid">
                    <div class="field">
                        <label for="reset-password">New password</label>
                        <input id="reset-password" name="password" type="password" required minlength="10" maxlength="72" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="reset-confirm">Confirm password</label>
                        <input id="reset-confirm" name="confirm_password" type="password" required minlength="10" maxlength="72" autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn--primary btn--block" id="reset-btn">Save password</button>
            </form>

            <p id="reset-message" role="status" style="margin-top:1.25rem;font-size:.85rem;"></p>
            <p style="margin-top:1rem;"><a href="/admin/login" style="color:var(--sea-700);font-size:.85rem;">Back to sign in</a></p>
        </div>

        <p class="auth-meta">&copy; <span data-year>2026</span> Ardson Maritime Career Center · Internal system</p>
    </div>

    <script>
        const form = document.getElementById('reset-form');
        const message = document.getElementById('reset-message');
        const button = document.getElementById('reset-btn');
        const token = new URLSearchParams(window.location.search).get('token') || '';

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            message.textContent = '';
            if (!form.reportValidity()) return;
            if (!token) {
                message.textContent = 'This reset link is missing its token. Ask an administrator for a new link.';
                return;
            }
            const password = document.getElementById('reset-password').value;
            const confirm = document.getElementById('reset-confirm').value;
            if (password !== confirm) {
                message.textContent = 'The passwords do not match.';
                return;
            }

            button.disabled = true;
            button.textContent = 'Saving…';
            try {
                const response = await fetch('/api/v1/admin/password/reset', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token, password, confirm_password: confirm })
                });
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(data.message || 'Could not set the password.');
                }
                message.textContent = 'Password set. You can sign in now.';
                message.style.color = 'var(--sea-700)';
                form.hidden = true;
                setTimeout(() => { window.location.href = '/admin/login'; }, 1200);
            } catch (error) {
                message.textContent = error.message || 'Could not set the password.';
                message.style.color = '#b42318';
            } finally {
                button.disabled = false;
                button.textContent = 'Save password';
            }
        });
    </script>

    <script>
        document.querySelectorAll('[data-year]').forEach((el) => { el.textContent = String(new Date().getFullYear()); });
    </script>
</body>
</html>
@endverbatim
