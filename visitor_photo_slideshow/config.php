<?php
declare(strict_types=1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'visitor_slideshow');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'GatherFrame');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_FILE_BYTES', 8 * 1024 * 1024);
define('SLIDE_DURATION_SECONDS', 8);

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function h(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function ensure_upload_dir(): void {
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
}
