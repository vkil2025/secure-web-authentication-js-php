<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php';

echo json_encode(['csrfToken' => csrf_token()]);
