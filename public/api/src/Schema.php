<?php

declare(strict_types=1);

namespace Ardson;

/**
 * Idempotent schema upgrades for installs that were created before the
 * per-user admin credentials existed. The legacy API has no migration
 * runner, so the upgrade runs once on the first request after deployment.
 */
final class Schema
{
    /** Idempotent content-column upgrades for existing installs. */
    public static function ensureContent(): void
    {
        if (Db::driver() !== 'sqlite' || !self::tableExists('jobs')) {
            return;
        }

        if (!self::columnExists('jobs', 'image')) {
            Db::run('ALTER TABLE `jobs` ADD COLUMN `image` TEXT NOT NULL DEFAULT \'\'');
            Logger::record('info', 'Content schema upgraded', 'jobs', 'jobs.image');
        }
    }

    /** @param array<string,mixed> $config */
    public static function ensureAuth(array $config): void
    {
        if (Db::driver() !== 'sqlite') {
            return;
        }

        if (!self::tableExists('admin_users') || !self::tableExists('admin_sessions')) {
            return; // Fresh install.php will create the final shape.
        }

        $changed = [];

        if (!self::columnExists('admin_users', 'password_hash')) {
            Db::run('ALTER TABLE `admin_users` ADD COLUMN `password_hash` TEXT NULL');
            $changed[] = 'admin_users.password_hash';
        }

        if (!self::columnExists('admin_sessions', 'user_id')) {
            Db::run('ALTER TABLE `admin_sessions` ADD COLUMN `user_id` TEXT NULL');
            $changed[] = 'admin_sessions.user_id';
        }

        if (!self::columnExists('seafarers', 'applied_job_id')) {
            Db::run('ALTER TABLE `seafarers` ADD COLUMN `applied_job_id` TEXT NULL');
            $changed[] = 'seafarers.applied_job_id';
        }
        if (!self::columnExists('seafarers', 'consent_at')) {
            Db::run('ALTER TABLE `seafarers` ADD COLUMN `consent_at` TEXT NULL');
            $changed[] = 'seafarers.consent_at';
        }
        if (!self::columnExists('seafarers', 'consent_version')) {
            Db::run('ALTER TABLE `seafarers` ADD COLUMN `consent_version` TEXT NULL');
            $changed[] = 'seafarers.consent_version';
        }

        Db::run('CREATE INDEX IF NOT EXISTS `admin_sessions_user` ON `admin_sessions` (`user_id`)');
        try {
            Db::run('CREATE UNIQUE INDEX IF NOT EXISTS `roles_slug_unique` ON `roles` (`slug`)');
        } catch (\Throwable $e) {
            Logger::record('warning', 'Role slug index not created', 'roles', $e->getMessage());
        }
        try {
            Db::run('CREATE UNIQUE INDEX IF NOT EXISTS `admin_users_email_unique` ON `admin_users` (LOWER(email))');
        } catch (\Throwable $e) {
            // Existing duplicate emails must be cleaned before this index can
            // be created; login still refuses ambiguous inactive rows.
            Logger::record('warning', 'Admin email index not created', 'admin_users', $e->getMessage());
        }
        Db::run(
            'CREATE TABLE IF NOT EXISTS `notification_seen` ('
            . ' `user_id` TEXT NOT NULL,'
            . ' `item_type` TEXT NOT NULL,'
            . ' `item_id` TEXT NOT NULL,'
            . ' `seen_at` TEXT NOT NULL,'
            . ' PRIMARY KEY (`user_id`, `item_type`, `item_id`)'
            . ')'
        );
        Db::run(
            'CREATE TABLE IF NOT EXISTS `admin_password_resets` ('
            . ' `id` INTEGER PRIMARY KEY AUTOINCREMENT,'
            . ' `user_id` TEXT NOT NULL,'
            . ' `email` TEXT NOT NULL,'
            . ' `token_hash` TEXT NOT NULL UNIQUE,'
            . ' `expires_at` INTEGER NOT NULL,'
            . ' `used_at` INTEGER NULL,'
            . ' `created_at` TEXT NOT NULL'
            . ')'
        );

        $backfilled = Db::run(
            'UPDATE `admin_sessions` SET `user_id` = ('
            . ' SELECT `id` FROM `admin_users`'
            . ' WHERE LOWER(`admin_users`.`email`) = LOWER(`admin_sessions`.`user`)'
            . ' ORDER BY `admin_users`.`id` LIMIT 1'
            . ') WHERE `user_id` IS NULL'
        )->rowCount();
        if ($backfilled > 0) {
            $changed[] = $backfilled . ' session(s) linked';
        }

        $primary = self::backfillPrimaryPassword($config);
        if ($primary !== null) {
            $changed[] = 'password hash for ' . $primary;
        }

        $granted = self::ensureBuiltInPermissions();
        if ($granted !== []) {
            $changed[] = 'role permissions: ' . implode(', ', $granted);
        }

        if ($changed !== []) {
            Logger::record('info', 'Auth schema upgraded', 'admin auth', implode(', ', $changed));
        }
    }

    /** @return list<string> */
    private static function ensureBuiltInPermissions(): array
    {
        $grants = [
            'crewing_officer' => ['requests.manage', 'contacts.manage'],
            'content_editor' => ['insights.manage'],
        ];
        $changed = [];
        foreach ($grants as $slug => $permissions) {
            $row = Db::one('SELECT `id`, `permissions` FROM `roles` WHERE `slug` = ? LIMIT 1', [$slug]);
            if ($row === null) {
                continue;
            }
            $current = json_decode((string) ($row['permissions'] ?? '[]'), true);
            $current = is_array($current) ? array_values($current) : [];
            $missing = array_values(array_diff($permissions, array_map('strval', $current)));
            if ($missing === []) {
                continue;
            }
            $merged = array_values(array_unique(array_merge(array_map('strval', $current), $missing)));
            Db::update(
                'roles',
                ['permissions' => json_encode($merged, JSON_UNESCAPED_UNICODE)],
                '`id` = ?',
                [(string) $row['id']]
            );
            $changed[] = $slug . ' (+' . implode(', ', $missing) . ')';
        }
        return $changed;
    }

    /** @param array<string,mixed> $config */
    private static function backfillPrimaryPassword(array $config): ?string
    {
        $user = trim((string) ($config['admin']['user'] ?? ''));
        $password = (string) ($config['admin']['password'] ?? '');
        if ($user === '' || $password === '') {
            return null;
        }

        $row = Db::one(
            'SELECT `id`, `password_hash` FROM `admin_users` WHERE LOWER(`email`) = LOWER(?) LIMIT 1',
            [$user]
        );
        if ($row === null || trim((string) ($row['password_hash'] ?? '')) !== '') {
            return null;
        }

        $hash = preg_match('/^\$(2[aby]|argon2)/', $password)
            ? $password
            : password_hash($password, PASSWORD_DEFAULT);

        Db::update('admin_users', ['password_hash' => $hash], '`id` = ?', [$row['id']]);

        return (string) $row['id'];
    }

    private static function tableExists(string $table): bool
    {
        return Db::value(
            "SELECT `name` FROM `sqlite_master` WHERE `type` = 'table' AND `name` = ? LIMIT 1",
            [$table]
        ) !== null;
    }

    private static function columnExists(string $table, string $column): bool
    {
        foreach (Db::all('PRAGMA table_info(' . self::quote($table) . ')') as $row) {
            if (strcasecmp((string) ($row['name'] ?? ''), $column) === 0) {
                return true;
            }
        }
        return false;
    }

    private static function quote(string $identifier): string
    {
        return '"' . str_replace('"', '""', $identifier) . '"';
    }
}
