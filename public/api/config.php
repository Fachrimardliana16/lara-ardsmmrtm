<?php
/**
 * Ardson Maritime API configuration.
 *
 * Secrets are loaded from storage/api/secrets.php (outside public/) and may
 * be overridden by environment variables. This file contains no secrets and
 * may be committed; storage/api/ is ignored and must stay private.
 * Default database is SQLite in storage/api/ardson.sqlite.
 */

$root = dirname(__DIR__, 2);
$secretsFile = $root . '/storage/api/secrets.php';
$secrets = is_file($secretsFile) ? (require $secretsFile) : [];
$secret = static function (string $envKey, string $secretKey, string $fallback = '') use ($secrets): string {
    $value = $_ENV[$envKey] ?? $_SERVER[$envKey] ?? getenv($envKey);
    if (is_string($value) && $value !== '') {
        return $value;
    }
    $stored = $secrets[$secretKey] ?? null;
    return is_string($stored) && $stored !== '' ? $stored : $fallback;
};

return [
    'app' => [
        'env' => 'production',
        'debug' => false,
        'base_url' => $secret('ARDSON_BASE_URL', 'base_url', ''),
        'cors_origins' => [
            'https://ardsonmaritime.com',
            'https://www.ardsonmaritime.com',
        ],
        'trust_proxy' => false,
    ],

    'db' => [
        // Private SQLite database outside the public document root.
        'driver' => 'sqlite',
        'path' => $root . '/storage/api/ardson.sqlite',

        // Optional MySQL fallback: change driver to 'mysql' and fill these.
        // 'host' => 'localhost',
        // 'port' => 3306,
        // 'name' => 'u123456789_ardson',
        // 'user' => 'u123456789_ardson',
        // 'pass' => 'GANTI_PASSWORD_DATABASE',
        // 'charset' => 'utf8mb4',
    ],

    'admin' => [
        'user' => 'admin@ardsonmaritime.com',
        // Hash only; never put a plaintext password in this file.
        'password' => $secret('ARDSON_ADMIN_PASSWORD_HASH', 'admin_password_hash', ''),
        'tokens' => [],
        'session_ttl' => 43200,
    ],

    'uploads' => [
        'dir' => $root . '/storage/api/uploads',
        'max_bytes' => 5 * 1024 * 1024,
        'allowed_ext' => ['pdf', 'doc', 'docx'],
        'max_media_bytes' => 50 * 1024 * 1024,
    ],

    'security' => [
        // AES-256-GCM key for CVs. Rotate before the first CV upload; existing
        // encrypted CVs must be re-encrypted when this key changes.
        'cv_key' => $secret('ARDSON_CV_KEY', 'cv_key', ''),
        'backup_key' => $secret('ARDSON_BACKUP_KEY', 'backup_key', ''),
        'virus_scan_strict' => true,
    ],

    'clamav' => [
        'host' => (static function (): string {
            $host = $_ENV['ARDSON_CLAMAV_HOST'] ?? $_SERVER['ARDSON_CLAMAV_HOST'] ?? getenv('ARDSON_CLAMAV_HOST');
            return is_string($host) ? $host : '';
        })(),
        'port' => 3310,
    ],

    'mail' => [
        'host' => '',
        'port' => 587,
        'user' => '',
        'pass' => '',
        'secure' => 'tls',
        'from' => 'no-reply@ardsonmaritime.com',
        'from_name' => 'Ardson Maritime',
        'to' => 'ardsonmaritime@outlook.com',
    ],

    'whatsapp' => [
        'token' => '',
        'phone_id' => '',
        'to' => '',
    ],

    'media' => [
        'ffmpeg' => '',
    ],

    'paths' => [
        'web_root' => dirname(__DIR__),
        // All private state lives outside public/.
        'storage' => $root . '/storage/api',
        'data' => $root . '/storage/api/data',
    ],
];
