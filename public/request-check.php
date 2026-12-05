<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

header('Content-Type: text/plain; charset=utf-8');

try {
    echo "DIAGNOSTIC_STARTED\n";
    echo 'REQUEST_URI=' . ($_SERVER['REQUEST_URI'] ?? 'missing') . "\n";
    echo 'SCRIPT_NAME=' . ($_SERVER['SCRIPT_NAME'] ?? 'missing') . "\n";
    echo 'HTTPS=' . ($_SERVER['HTTPS'] ?? 'missing') . "\n";
    echo 'HOST=' . ($_SERVER['HTTP_HOST'] ?? 'missing') . "\n";

    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';

    $request = Request::capture();
    echo 'CAPTURED_PATH=' . $request->path() . "\n";
    echo 'CAPTURED_METHOD=' . $request->method() . "\n";

    $kernel = $app->make(Kernel::class);
    $response = $kernel->handle($request);

    echo "KERNEL_HANDLE_OK\n";
    echo 'STATUS=' . $response->getStatusCode() . "\n";
    echo 'CONTENT_LENGTH=' . strlen((string) $response->getContent()) . "\n";
    echo 'CONTENT_TYPE=' . ($response->headers->get('Content-Type') ?? 'not-set') . "\n";
    echo "BODY_PREVIEW_BEGIN\n";
    echo substr((string) $response->getContent(), 0, 1000) . "\n";
    echo "BODY_PREVIEW_END\n";

    $kernel->terminate($request, $response);
} catch (Throwable $e) {
    http_response_code(500);
    error_log('Captured request diagnostic failed: ' . $e);
    echo "DIAGNOSTIC_FAILED\n";
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n";
}
