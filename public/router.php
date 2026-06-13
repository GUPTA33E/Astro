<?php
/**
 * PHP built-in server router for AstroVision.
 *
 * This script serves static files directly and forwards all other requests
 * to public/index.php for routing.
 */

if (php_sapi_name() === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI']);
    $file = __DIR__ . $url['path'];

    if (is_file($file)) {
        return false;
    }
}

require __DIR__ . '/index.php';
