<?php

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a PHP
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

$_GET['url'] = ltrim($uri, '/');
if (empty($_GET['url'])) {
    $_GET['url'] = 'LandingPage/index';
}

require_once __DIR__ . '/index.php';
