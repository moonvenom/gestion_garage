<?php

declare(strict_types=1);

/**
 * Routeur pour le serveur integre de PHP.
 *
 * Usage : php -S localhost:8000 router.php
 *
 * Les fichiers existants (CSS, images, etc.) sont servis tels quels,
 * toutes les autres URL passent par index.php.
 */

if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $requestPath = is_string($requestPath) ? $requestPath : '/';
    $file = __DIR__ . $requestPath;

    if ($requestPath !== '/' && is_file($file)) {
        return false;
    }
}

require __DIR__ . '/index.php';
