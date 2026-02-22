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
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

// Prepared statement prevents SQL injection
$stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

// Avoid user enumeration (same message for wrong email or password)
if (!$user || !password_verify($password, $user['password_hash'])) {
  http_response_code(401);
  echo json_encode(['error' => 'Invalid credentials']);
  exit;
}

// Prevent session fixation
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];

echo json_encode(['ok' => true]);
