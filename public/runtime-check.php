<?php

header('Content-Type: text/plain; charset=utf-8');

try {
    echo "PHP_RUNTIME_OK\n";
    echo 'PHP_VERSION=' . PHP_VERSION . "\n";
    echo 'DOCUMENT_ROOT=' . ($_SERVER['DOCUMENT_ROOT'] ?? 'not-set') . "\n";

    $autoload = __DIR__ . '/../vendor/autoload.php';
    if (! is_file($autoload)) {
        throw new RuntimeException('Composer autoload file is missing.');
    }
    require $autoload;
    echo "COMPOSER_AUTOLOAD_OK\n";

    $bootstrap = __DIR__ . '/../bootstrap/app.php';
    if (! is_file($bootstrap)) {
        throw new RuntimeException('Laravel bootstrap file is missing.');
    }
    $app = require $bootstrap;
    echo "LARAVEL_BOOTSTRAP_OK\n";
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Runtime diagnostic failed: ' . $e);
    echo "RUNTIME_DIAGNOSTIC_FAILED\n";
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n";
}
