<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed']);
  exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

$email = isset($data['email']) ? trim((string)$data['email']) : '';
$password = isset($data['password']) ? (string)$data['password'] : '';
$token = isset($data['csrfToken']) ? (string)$data['csrfToken'] : '';

if (!csrf_verify($token)) {
  http_response_code(403);
  echo json_encode(['error' => 'Invalid CSRF token']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
  http_response_code(400);
  echo json_encode(['error' => 'Invalid input']);
  exit;
}

// Hash password using bcrypt (default)
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
  $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :hash)');
  $stmt->execute([':email' => $email, ':hash' => $hash]);
} catch (PDOException $e) {
  // Avoid leaking details; common issue is duplicate email
  http_response_code(409);
  echo json_encode(['error' => 'Unable to register user']);
  exit;
}

echo json_encode(['ok' => true]);
