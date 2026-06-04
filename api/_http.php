<?php
declare(strict_types=1);

/* === <id=HTTP_HELPERS> === */
// //#explaining_the_function#
// Emit JSON response and exit
function respond(array $payload, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// //#explaining_the_function#
// Set JSON content-type header
function json_header(): void
{
    header('Content-Type: application/json; charset=utf-8');
}

// //#explaining_the_function#
// Enforce HTTP method
function require_method(string $method, array $errorPayload, int $httpCode = 405): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== $method) {
        respond($errorPayload, $httpCode);
    }
}
/* === </id=HTTP_HELPERS> === */
