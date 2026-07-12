<?php
define('DB_HOST',     'localhost');
define('DB_NAME',     'clinic_db');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

define('ENCRYPTION_KEY', 'Cl1n1cSyst3mS3cur3K3y2026!!!!!');
define('ENCRYPTION_CIPHER', 'AES-256-CBC');

define('APP_NAME',    'ClinicCare');
// DYNAMIC APP_URL CONFIGURATION:
// Kuzuia hitilafu za bandari (custom ports kama :8080) au jina la folder katika XAMPP,
// tunapata URL ya mradi dynamically kwa kulinganisha folda ya mradi na DOCUMENT_ROOT.
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

$documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$subDir = '';

if (!empty($documentRoot) && stripos($projectRoot, $documentRoot) === 0) {
    $subDir = substr($projectRoot, strlen($documentRoot));
}

define('APP_URL', $protocol . $host . rtrim(str_replace('\\', '/', $subDir), '/'));
define('SESSION_TIMEOUT', 1800);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
    session_start();
}