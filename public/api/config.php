<?php
/**
 * Ardson Maritime API configuration.
 *
 * This file is git-ignored and denied by api/.htaccess. Never commit it.
 * Default database is SQLite in api/storage/ardson.sqlite. No MySQL
 * database or credentials are required.
 */

return [
    'app' => [
        'env' => 'production',
        'debug' => false,
        'base_url' => '',
        'cors_origins' => [
            'https://ardsonmaritime.com',
            'https://www.ardsonmaritime.com',
        ],
        'trust_proxy' => false,
    ],

    'db' => [
        // SQLite: no MySQL database, user, or password needed.
        // Backup api/storage/ardson.sqlite (plus -wal/-shm when present).
        'driver' => 'sqlite',
        'path' => __DIR__ . '/storage/ardson.sqlite',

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
        // Password hash, bukan plaintext. Plaintext: lihat pesan chat.
        'password' => '$2y$12$KdF7E06ibbaNq5T.NjpeV.UD0ccBOH7unL5melHvBPXdDonUzKG/C',
        'tokens' => [],
        'session_ttl' => 43200,
    ],

    'uploads' => [
        'dir' => __DIR__ . '/storage/uploads',
        'max_bytes' => 5 * 1024 * 1024,
        'allowed_ext' => ['pdf', 'doc', 'docx'],
        'max_media_bytes' => 50 * 1024 * 1024,
    ],

    'security' => [
        // AES-256-GCM key untuk CV. Jangan diganti setelah ada upload CV.
        'cv_key' => '371fd4129ab2270b0eb5a727b31bff4139be0f31434626f7730d78cf5496884b',
        'virus_scan_strict' => false,
    ],

    'clamav' => [
        'host' => '',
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
        'storage' => __DIR__ . '/storage',
    ],
];
