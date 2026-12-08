<?php
/**
 * config/database.php
 * PDO database connection for the Personal Portfolio.
 *
 * Update the four constants below to match your XAMPP / hosting setup.
 * Default XAMPP credentials: user = "root", password = "" (empty).
 */

declare(strict_types=1);

// ---- Connection settings -------------------------------------------------
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'personal_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Site settings -------------------------------------------------------
define('SITE_NAME', 'Muhammad Owais Khan');
define('SITE_TITLE', 'Muhammad Owais Khan — Full Stack Developer');

// Absolute filesystem path to the project root (one level above /config).
define('ROOT_PATH', dirname(__DIR__));

// Base URL auto-detection (works under XAMPP subfolders too).
function site_url(string $path = ''): string {
    // Detect the folder the app lives in, relative to web root.
    $docRoot   = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

    // Walk up until we reach the project root folder.
    $appDir = str_replace('\\', '/', ROOT_PATH);
    $base = '';
    if ($docRoot !== '' && strpos($appDir, $docRoot) === 0) {
        $base = rtrim(substr($appDir, strlen($docRoot)), '/');
    } elseif ($scriptDir !== '' && $scriptDir !== '/') {
        $base = rtrim($scriptDir, '/');
    }
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function asset_url(string $path): string {
    return site_url('assets/' . ltrim($path, '/'));
}

function upload_url(string $path): string {
    return site_url('uploads/' . ltrim($path, '/'));
}

function url(string $path = ''): string {
    return site_url($path);
}

// ---- PDO singleton -------------------------------------------------------
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Safe error handling: do not leak credentials or full query.
        http_response_code(500);
        die('Database connection failed. Please check config/database.php and make sure MySQL is running.');
    }
    return $pdo;
}
