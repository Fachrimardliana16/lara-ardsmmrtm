/**
 * Ardson Maritime — admin sign-in only.
 * Kept separate from admin.js so the login page does not download the console.
 */
(function () {
    'use strict';

    const CFG = window.ARDSON_ADMIN_CONFIG || { apiBase: '/api/v1/admin', login: '/admin/login' };
    const API = (CFG.apiBase || '/api/v1/admin').replace(/\/$/, '');
    const TOKEN_KEY = 'ardson_admin_token';
    const form = document.getElementById('admin-login-form');
    if (!form) return;

    function toast(message, isError) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const item = document.createElement('div');
        item.className = 'toast-item toast-item--' + (isError ? 'error' : 'info');
        item.setAttribute('role', isError ? 'alert' : 'status');
        const text = document.createElement('span');
        text.className = 'toast-item__msg';
        text.textContent = message;
        item.appendChild(text);
        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'toast-item__close';
        close.setAttribute('aria-label', 'Dismiss notification');
        close.textContent = '×';
        close.addEventListener('click', () => item.remove());
        item.appendChild(close);
        container.appendChild(item);
        setTimeout(() => item.remove(), 5000);
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const button = document.getElementById('admin-login-btn');
        const user = document.getElementById('admin-user');
        const password = document.getElementById('admin-pass');
        if (!user.value.trim() || !password.value) {
            toast('Enter your email address and password.', true);
            return;
        }

        button.disabled = true;
        button.textContent = 'Signing in…';
        try {
            const response = await fetch(API + '/login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ user: user.value.trim(), password: password.value })
            });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok || !payload?.data?.token) {
                throw new Error(payload?.message || 'Sign in failed. Please check your credentials.');
            }
            sessionStorage.setItem(TOKEN_KEY, payload.data.token);
            sessionStorage.setItem('ardson_admin_user', payload.data.user || 'Admin');
            if (payload.data.profile) {
                sessionStorage.setItem('ardson_admin_profile', JSON.stringify(payload.data.profile));
            }
            button.textContent = 'Welcome back…';
            window.location.replace('/admin/index.html');
        } catch (error) {
            toast(error.message || 'Could not reach the server.', true);
            button.disabled = false;
            button.textContent = 'Sign in';
        }
    });
})();
