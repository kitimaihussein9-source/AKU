<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aku_equipment');

$documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']) ?: '') : '';
$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..') ?: '');
$baseUrl = '/equipment';
if ($documentRoot && $projectRoot && strpos($projectRoot, $documentRoot) === 0) {
    $baseUrl = substr($projectRoot, strlen(rtrim($documentRoot, '/')));
}
define('BASE_URL', rtrim($baseUrl, '/') ?: '/');
define('SITE_NAME', 'Aga Khan University');
define('SYSTEM_NAME', 'Equipment Management System');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

if (session_status() !== PHP_SESSION_ACTIVE && PHP_SAPI !== 'cli') {
    session_start();
}

date_default_timezone_set('Africa/Dar_es_Salaam');
