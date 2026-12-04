<?php

declare(strict_types=1);

define('API_ROOT', __DIR__);

spl_autoload_register(static function (string $class): void {
    $prefix = 'Ardson\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = API_ROOT . '/src/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

if (!is_file(API_ROOT . '/config.php')) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'message' => 'API config is missing. Copy api/config.example.php to api/config.php first.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$config = require API_ROOT . '/config.php';
\Ardson\App::run(is_array($config) ? $config : []);
