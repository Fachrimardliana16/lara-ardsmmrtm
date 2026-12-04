<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Admin authentication: per-user credentials stored in admin_users, with
 * hashed database-backed sessions. The configured admin.user/password stays
 * as a bootstrap/recovery path when the database row has no password yet.
 */
final class Auth
{
    private const MAX_SESSIONS = 100;

    /** Cost-12 hash used to equalize timing for unknown accounts. */
    private const DUMMY_HASH = '$2y$12$BjdD9w8KR8d8C2ld/4CUqOE/Cm7tbIuR1yeybcwgXk.Hm1pz.Ashm';

    private static ?string $user = null;
    private static ?string $userId = null;
    private static ?string $token = null;

    /** @var list<string>|null */
    private static ?array $permissions = null;

    /** @param array<string,mixed> $config */
    public static function requireToken(array $config): void
    {
        self::$permissions = null;
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if ($header === '' && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $header = (string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        if ($header === '' && function_exists('getallheaders')) {
            foreach (getallheaders() as $name => $value) {
                if (strcasecmp($name, 'Authorization') === 0) {
                    $header = (string) $value;
                    break;
                }
            }
        }

        // The Node server requires the exact case-sensitive prefix.
        if (strpos($header, 'Bearer ') !== 0) {
            self::unauthorized();
        }
        $token = trim(substr($header, 7));
        if ($token === '') {
            self::unauthorized();
        }

        $adminUser = self::configuredEmail($config);

        // Static tokens are intentionally not accepted: they cannot be
        // revoked, re-checked for status, or expired like a session.
        $hash = hash('sha256', $token);
        $session = Db::one(
            'SELECT `user`, `user_id`, `expires_at` FROM `admin_sessions` WHERE `token_hash` = ?',
            [$hash]
        );
        if ($session === null) {
            self::unauthorized();
        }
        if ((int) $session['expires_at'] <= time()) {
            Db::delete('admin_sessions', '`token_hash` = ?', [$hash]);
            self::unauthorized();
        }

        $record = null;
        $sessionUserId = trim((string) ($session['user_id'] ?? ''));
        if ($sessionUserId !== '') {
            $record = Store::getUser($sessionUserId);
        }

        $email = (string) $session['user'];
        if ($record === null && $email !== '') {
            $record = Store::getUserByEmail($email);
            if ($record !== null) {
                Db::update('admin_sessions', ['user_id' => $record['id']], '`token_hash` = ?', [$hash]);
            }
        }

        if ($record === null && strcasecmp($email, $adminUser) === 0) {
            $row = self::ensureConfiguredUser($config);
            $record = isset($row['id']) ? Store::getUser((string) $row['id']) : null;
        }

        if ($record === null || (string) ($record['status'] ?? '') !== 'active') {
            Db::delete('admin_sessions', '`token_hash` = ?', [$hash]);
            self::unauthorized();
        }

        self::$token = $token;
        self::$user = (string) $record['email'];
        self::$userId = (string) $record['id'];
    }

    /**
     * Verifies credentials and returns a new session token, or null.
     *
     * @param array<string,mixed> $config
     */
    public static function login(array $config, string $user, string $password): ?string
    {
        self::$permissions = null;
        $email = strtolower(trim($user));
        $configuredUser = self::configuredEmail($config);
        $configuredPassword = (string) ($config['admin']['password'] ?? '');

        $row = $email !== '' ? Store::getUserAuthByEmail($email) : null;

        if ($row !== null) {
            if ((string) ($row['status'] ?? '') !== 'active') {
                return null;
            }
            $hash = trim((string) ($row['password_hash'] ?? ''));
            if ($hash !== '') {
                if (!password_verify($password, $hash)) {
                    return null;
                }
            } else {
                if ($email !== $configuredUser) {
                    password_verify($password, self::DUMMY_HASH);
                    return null;
                }
                if (!self::verifyConfiguredPassword($configuredPassword, $password)) {
                    password_verify($password, self::DUMMY_HASH);
                    return null;
                }
                Store::updateUserPassword((string) $row['id'], self::configHash($configuredPassword));
            }
        } else {
            if ($email !== $configuredUser) {
                password_verify($password, self::DUMMY_HASH);
                return null;
            }
            if (!self::verifyConfiguredPassword($configuredPassword, $password)) {
                password_verify($password, self::DUMMY_HASH);
                return null;
            }
            $row = Store::createUser([
                'name' => self::nameFromEmail($configuredUser),
                'email' => $configuredUser,
                'role' => 'super_admin',
                'status' => 'active',
                'password_hash' => self::configHash($configuredPassword),
            ]);
        }

        $token = 'amt_' . bin2hex(random_bytes(32));
        $ttl = (int) ($config['admin']['session_ttl'] ?? 43200);
        $now = time();

        Db::delete('admin_sessions', '`expires_at` <= ?', [$now]);

        $count = (int) Db::value('SELECT COUNT(*) FROM `admin_sessions`');
        if ($count >= self::MAX_SESSIONS) {
            Db::run(
                'DELETE FROM `admin_sessions` WHERE `token_hash` IN (SELECT `token_hash` FROM (SELECT `token_hash` FROM `admin_sessions` ORDER BY `issued_at` ASC LIMIT ' . ($count - self::MAX_SESSIONS + 1) . ') AS oldest)'
            );
        }

        Db::insert('admin_sessions', [
            'token_hash' => hash('sha256', $token),
            'user' => (string) $row['email'],
            'user_id' => (string) $row['id'],
            'issued_at' => $now,
            'expires_at' => $now + $ttl,
        ]);

        Store::touchUserLogin((string) $row['id']);

        self::$token = $token;
        self::$user = (string) $row['email'];
        self::$userId = (string) $row['id'];

        return $token;
    }

    public static function logout(): void
    {
        if (self::$token !== null) {
            Db::delete('admin_sessions', '`token_hash` = ?', [hash('sha256', self::$token)]);
        }
        self::$token = null;
        self::$user = null;
        self::$userId = null;
        self::$permissions = null;
    }

    public static function user(): ?string
    {
        return self::$user;
    }

    public static function userId(): ?string
    {
        return self::$userId;
    }

    /** @return array<string,mixed>|null */
    public static function userRecord(): ?array
    {
        $record = self::$userId !== null ? Store::getUser(self::$userId) : null;
        if ($record === null && self::$user !== null) {
            $record = Store::getUserByEmail(self::$user);
        }
        if ($record !== null) {
            $record['permissions'] = self::permissions();
        }
        return $record;
    }

    public static function token(): ?string
    {
        return self::$token;
    }

    /**
     * Revoked every session for a user except the caller's current token.
     */
    public static function revokeOtherSessions(string $userId, string $email): void
    {
        $current = self::$token !== null ? hash('sha256', self::$token) : '';
        if ($current !== '') {
            Db::delete(
                'admin_sessions',
                '(`user_id` = ? OR LOWER(`user`) = LOWER(?)) AND `token_hash` <> ?',
                [$userId, $email, $current]
            );
            return;
        }
        Db::delete('admin_sessions', '`user_id` = ? OR LOWER(`user`) = LOWER(?)', [$userId, $email]);
    }

    public static function updateSessionEmail(string $userId, string $oldEmail, string $newEmail): void
    {
        Db::update(
            'admin_sessions',
            ['user' => $newEmail],
            '`user_id` = ? OR LOWER(`user`) = LOWER(?)',
            [$userId, $oldEmail]
        );
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function passwordProblem(string $password): ?string
    {
        if ($password === '') {
            return 'Enter a new password.';
        }
        $length = strlen($password);
        if ($length < 10) {
            return 'Password must be at least 10 characters.';
        }
        if ($length > 72) {
            return 'Password must be at most 72 bytes.';
        }
        return null;
    }

    public static function revokeUserSessions(string $userId, string $email): void
    {
        Db::delete('admin_sessions', '`user_id` = ? OR LOWER(`user`) = LOWER(?)', [$userId, $email]);
    }

    /** @param array<string,mixed> $row @param array<string,mixed> $config */
    public static function verifyPasswordForUser(array $row, string $password, array $config): bool
    {
        $hash = trim((string) ($row['password_hash'] ?? ''));
        if ($hash !== '') {
            return password_verify($password, $hash);
        }
        if (strcasecmp((string) ($row['email'] ?? ''), self::configuredEmail($config)) === 0) {
            return self::verifyConfiguredPassword((string) ($config['admin']['password'] ?? ''), $password);
        }
        return false;
    }

    /**
     * Enforces the role permission attached to a route. Super Admin's `*`
     * grants every permission. An array accepts any one of the permissions.
     *
     * @param string|list<string> $permission
     */
    public static function requirePermission($permission): void
    {
        $required = is_array($permission) ? array_values($permission) : [$permission];
        if ($required === []) {
            return;
        }

        $granted = self::permissions();
        if (in_array('*', $granted, true)) {
            return;
        }
        foreach ($required as $candidate) {
            if (in_array((string) $candidate, $granted, true)) {
                return;
            }
        }

        Response::fail('You do not have permission to perform this action.', 403);
    }

    public static function requireSuperAdmin(): void
    {
        $record = self::userRecord();
        $role = (string) ($record['role'] ?? '');
        if ($role !== 'super_admin') {
            Response::fail('Super administrator access is required.', 403);
        }
    }

    /** @return list<string> */
    public static function permissions(): array
    {
        if (self::$permissions !== null) {
            return self::$permissions;
        }

        $record = self::$userId !== null ? Store::getUser(self::$userId) : null;
        if ($record === null && self::$user !== null) {
            $record = Store::getUserByEmail(self::$user);
        }
        if ($record === null || (string) ($record['status'] ?? '') !== 'active') {
            self::$permissions = [];
            return self::$permissions;
        }

        $role = Store::getRoleBySlug((string) ($record['role'] ?? ''));
        $permissions = $role !== null && is_array($role['permissions']) ? $role['permissions'] : [];
        $normalized = [];
        foreach ($permissions as $permission) {
            $permission = trim((string) $permission);
            if ($permission !== '') {
                $normalized[] = $permission;
            }
        }

        self::$permissions = array_values(array_unique($normalized));
        return self::$permissions;
    }

    /** @param array<string,mixed> $config @return array<string,mixed>|null */
    private static function ensureConfiguredUser(array $config): ?array
    {
        $email = self::configuredEmail($config);
        $row = Store::getUserAuthByEmail($email);
        if ($row !== null) {
            return $row;
        }

        $password = (string) ($config['admin']['password'] ?? '');
        return Store::createUser([
            'name' => self::nameFromEmail($email),
            'email' => $email,
            'role' => 'super_admin',
            'status' => 'active',
            'password_hash' => $password !== '' ? self::configHash($password) : null,
        ]);
    }

    /** @param array<string,mixed> $config */
    private static function configuredEmail(array $config): string
    {
        return strtolower(trim((string) (($config['admin']['user'] ?? '') ?: 'admin@ardsonmaritime.com')));
    }

    private static function verifyConfiguredPassword(string $configured, string $password): bool
    {
        if ($configured === '') {
            return false;
        }
        if (preg_match('/^\$(2[aby]|argon2)/', $configured)) {
            return password_verify($password, $configured);
        }
        return hash_equals($configured, $password);
    }

    private static function configHash(string $configured): string
    {
        if ($configured === '') {
            return '';
        }
        return preg_match('/^\$(2[aby]|argon2)/', $configured)
            ? $configured
            : password_hash($configured, PASSWORD_DEFAULT);
    }

    private static function nameFromEmail(string $email): string
    {
        $local = strstr($email, '@', true);
        $local = $local === false ? $email : $local;
        $name = ucwords(trim(str_replace(['.', '_', '-'], ' ', $local)));
        return $name !== '' ? $name : 'Administrator';
    }

    private static function unauthorized(): void
    {
        header('WWW-Authenticate: Bearer realm="ardson-admin"');
        Response::fail('Admin authentication required.', 401);
    }

    /**
     * @param array<string,mixed> $config
     * @return list<string>
     */
    public static function staticTokens(array $config): array
    {
        $tokens = $config['admin']['tokens'] ?? [];
        if (is_string($tokens)) {
            $tokens = explode(',', $tokens);
        }
        $out = [];
        foreach ((array) $tokens as $token) {
            $token = trim((string) $token);
            if ($token !== '') {
                $out[] = $token;
            }
        }
        return $out;
    }
}
