<?php
declare(strict_types=1);

/**
 * config.php
 * - Harden session cookies (HttpOnly, Secure when HTTPS, SameSite)
 * - Start session
 * - Create PDO connection using env vars (recommended)
 * 
 * For local testing without env vars, see config.local.php
 */

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

session_set_cookie_params([
  'lifetime' => 0,
  'path' => '/',
  'domain' => '',
  'secure' => $secure,
  'httponly' => true,
  'samesite' => 'Strict',
]);

session_start();

// Prefer environment variables (do not hard-code secrets in source code)
$dbHost = getenv('DB_HOST');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPass = getenv('DB_PASS');

if (!$dbHost || !$dbName || !$dbUser) {
  // Fallback to local config if present (for classroom/demo use only)
  $local = __DIR__ . '/config.local.php';
  if (file_exists($local)) {
    require $local;
    $dbHost = $DB_HOST ?? null;
    $dbName = $DB_NAME ?? null;
    $dbUser = $DB_USER ?? null;
    $dbPass = $DB_PASS ?? '';
  }
}

header('Content-Type: application/json; charset=utf-8');

if (!$dbHost || !$dbName || !$dbUser) {
  http_response_code(500);
  echo json_encode(['error' => 'Server configuration error.']);
  exit;
}

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['error' => 'Database connection failed.']);
  exit;
}
