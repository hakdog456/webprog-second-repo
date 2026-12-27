<?php
// Replaces the old check-if-admin.js localStorage trick. The browser asks
// the server who it is; the server answers from the PHP session, which
// cannot be edited from the client the way localStorage can.
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

echo json_encode([
    'loggedIn' => current_user_id() !== 0,
    'isAdmin'  => is_admin(),
    'user'     => [
        'userId'   => current_user_id(),
        'name'     => $_SESSION['user_name'] ?? null,
        'username' => $_SESSION['username'] ?? null,
    ],
]);
