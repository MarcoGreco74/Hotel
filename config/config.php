<?php

// Detect HTTPS
$https = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    $_SERVER['SERVER_PORT'] == 443
);

$protocol = $https ? 'https' : 'http';

// Host
$host = $_SERVER['HTTP_HOST'];

// Base path dinamico basato sulla cartella del progetto rispetto al document root
$docRoot = realpath(rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR));
$projectRoot = realpath(dirname(__DIR__));
$base = '/';
if ($docRoot !== false && $projectRoot !== false && strpos($projectRoot, $docRoot) === 0) {
    $base = '/' . trim(str_replace('\\', '/', substr($projectRoot, strlen($docRoot))), '/') . '/';
}

// Costanti
define('SITE_URL', $protocol . '://' . $host . $base);
define('SITE_NAME', 'Hotel Gestionale');
define('CHARSET', 'UTF-8');
define('BASE_PATH', realpath(__DIR__ . '/../') . '/');

// Timezone
date_default_timezone_set('Europe/Rome');

?>