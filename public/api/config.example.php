<?php
/**
 * Ardson Maritime API configuration example.
 *
 * Copy to config.php only if you need to override storage/api/secrets.php.
 * Never put plaintext passwords or encryption keys in this file.
 * Private state must live outside public/.
 */

$root = dirname(__DIR__, 2);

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
        // SQLite is the supported default. The canonical MySQL schema is in
        // database/ardson-api/schema.sql.
        'driver' => 'sqlite',
        'path' => $root . '/storage/api/ardson.sqlite',
    ],

    'admin' => [
        'user' => 'admin@ardsonmaritime.com',
        // Keep this empty and put the hash in storage/api/secrets.php.
        'password' => '',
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
        'cv_key' => '',
        'backup_key' => '',
        'virus_scan_strict' => true,
    ],

    'clamav' => [
        'host' => '',
        'port' => 3310,
    ],

    'paths' => [
        'web_root' => dirname(__DIR__),
        'storage' => $root . '/storage/api',
        'data' => $root . '/storage/api/data',
    ],
];
