<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$dotenv->required('DB_HOST')->notEmpty();
$dotenv->required('DB_NAME')->notEmpty();
$dotenv->required('ENCRYPTION_KEY')->notEmpty();

define('APP_ENV',     $_ENV['APP_ENV'] ?? 'production');
define('APP_DEBUG',   filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN));

define('DB_HOST',    $_ENV['DB_HOST'] ?? '127.0.0.1');
define('DB_PORT',    $_ENV['DB_PORT'] ?? '3306');
define('DB_NAME',    $_ENV['DB_NAME'] ?? 'clinic_db');
define('DB_USER',    $_ENV['DB_USER'] ?? 'root');
define('DB_PASS',    $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET', $_ENV['DB_CHARSET'] ?? 'utf8mb4');

define('ENCRYPTION_KEY',    $_ENV['ENCRYPTION_KEY']);
define('ENCRYPTION_CIPHER', 'AES-256-CBC');

define('APP_NAME',        $_ENV['APP_NAME'] ?? 'ClinicCare');
define('SESSION_TIMEOUT', (int)($_ENV['SESSION_TIMEOUT'] ?? 1800));

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$subDir = '';

if (!empty($_ENV['APP_URL'])) {
    define('APP_URL', rtrim($_ENV['APP_URL'], '/'));
} else {
    $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $projectRoot  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    if (!empty($documentRoot) && stripos($projectRoot, $documentRoot) === 0) {
        $subDir = substr($projectRoot, strlen($documentRoot));
    }
    define('APP_URL', $protocol . $host . rtrim(str_replace('\\', '/', $subDir), '/'));
}

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    set_exception_handler(function (Throwable $e): void {
        error_log(sprintf("[ClinicCare] Uncaught %s: %s in %s:%d",
            get_class($e), $e->getMessage(), $e->getFile(), $e->getLine()));
        $message = 'An unexpected error occurred. Please contact the administrator.';
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }
        echo '<h1>500 Internal Server Error</h1><p>' . htmlspecialchars($message) . '</p>';
        exit(1);
    });
    set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
        if (!(error_reporting() & $severity)) return false;
        error_log(sprintf("[ClinicCare] %s: %s in %s:%d",
            match ($severity) {
                E_ERROR, E_USER_ERROR   => 'Fatal Error',
                E_WARNING, E_USER_WARNING => 'Warning',
                default                 => 'Error',
            },
            $message, $file, $line));
        return true;
    });
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_secure', $protocol === 'https://' ? '1' : '0');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.use_strict_mode', '1');
    session_start();
}
