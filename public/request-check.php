<?php

use Illuminate\\Contracts\\Http\\Kernel;
use Illuminate\\Http\\Request;

header('Content-Type: text/plain; charset=utf-8');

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

    $kernel = $app->make(Kernel::class);
    $response = $kernel->handle($request);

    echo "REQUEST_PIPELINE_OK\n";
    echo 'STATUS=' . $response->getStatusCode() . "\n";
    echo 'CONTENT_LENGTH=' . strlen((string) $response->getContent()) . "\n";
    echo 'CONTENT_TYPE=' . ($response->headers->get('Content-Type') ?? 'not-set') . "\n";
    echo "BODY_PREVIEW_BEGIN\n";
    echo substr((string) $response->getContent(), 0, 1000) . "\n";
    echo "BODY_PREVIEW_END\n";

    $kernel->terminate($request, $response);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Request pipeline diagnostic failed: ' . $e);
    echo "REQUEST_PIPELINE_FAILED\n";
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n";
}
