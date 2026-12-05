<?php

use Illuminate\\Http\\Request;

try {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';

    $request = Request::create(
        '/login',
        'GET',
        [],
        [],
        [],
        [
            'HTTP_HOST' => $_SERVER['HTTP_HOST'] ?? 'job-backoffices.vercel.app',
            'HTTPS' => 'on',
            'SERVER_PORT' => 443,
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ]
    );

    ob_start();
    $app->handleRequest($request);
    $body = ob_get_clean();
    $status = http_response_code();

    http_response_code(200);
    header('Content-Type: text/plain; charset=utf-8');

    echo "APP_HANDLE_REQUEST_OK\\n";
    echo 'ORIGINAL_STATUS=' . $status . "\\n";
    echo 'CONTENT_LENGTH=' . strlen($body) . "\\n";
    echo "BODY_PREVIEW_BEGIN\\n";
    echo substr($body, 0, 1000) . "\\n";
    echo "BODY_PREVIEW_END\\n";
} catch (Throwable $e) {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    error_log('Request pipeline diagnostic failed: ' . $e);
    echo "APP_HANDLE_REQUEST_FAILED\\n";
    echo get_class($e) . "\\n";
    echo $e->getMessage() . "\\n";
}
