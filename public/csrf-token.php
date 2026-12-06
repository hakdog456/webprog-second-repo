<?php
// Serves the CSRF token to admin pages (they are PHP pages, so the
// token is fetched and injected into the form / fetch body at runtime).
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

echo json_encode(['token' => csrf_token()]);
