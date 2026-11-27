<?php
declare(strict_types=1);

// XAMPP defaults. Change these values only if your MySQL setup uses different credentials.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'bloomendstich_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Detect the complete URL path from Apache's document root. This also works
// when the project is accidentally extracted inside an extra parent folder.
define('APP_ROOT', dirname(__DIR__));
$documentRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
$applicationRoot = realpath(APP_ROOT);
$baseUrl = '/' . basename(APP_ROOT); // safe fallback for unusual server setups
if ($documentRoot !== false && $applicationRoot !== false) {
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
    $applicationRoot = rtrim(str_replace('\\', '/', $applicationRoot), '/');
    if (strcasecmp($applicationRoot, $documentRoot) === 0) {
        $baseUrl = '';
    } else {
        $prefix = $documentRoot . '/';
        if (strncasecmp($applicationRoot, $prefix, strlen($prefix)) === 0) {
            $baseUrl = '/' . trim(substr($applicationRoot, strlen($documentRoot)), '/');
        }
    }
}
define('BASE_URL', $baseUrl);
define('STORE_NAME', 'Bloomendstich');
define('STORE_PHONE', '0343 232 6522');
define('WHATSAPP_NUMBER', '923432326522');

date_default_timezone_set('Asia/Karachi');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
