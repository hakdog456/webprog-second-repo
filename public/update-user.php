<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// CSRF: reject POSTs that don't carry the session token
if (!csrf_ok($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing security token. Reload the page and try again.']);
    exit;
}

$userId = (int) ($_POST['userId'] ?? 0);
if ($userId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid user.']);
    exit;
}

$name     = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$privilege = trim($_POST['privilege'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($name === '' || $username === '') {
    echo json_encode(['success' => false, 'message' => 'Name and username are required.']);
    exit;
}
if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
    echo json_encode(['success' => false, 'message' => 'Username must be 3-50 characters (letters, numbers, dot, dash, underscore only).']);
    exit;
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}
if (!in_array($privilege, ['user', 'admin'], true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid privilege.']);
    exit;
}
if ($password !== '' && strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'New password must be at least 8 characters.']);
    exit;
}

$conn = db_mysqli();

// Current session admin: prevent locking yourself out
$stmt = $conn->prepare('SELECT userId, privilege FROM users WHERE userId = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$me) {
    echo json_encode(['success' => false, 'message' => 'Session user not found.']);
    $conn->close();
    exit;
}

// Target must exist
$stmt = $conn->prepare('SELECT privilege FROM users WHERE userId = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$target = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$target) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    $conn->close();
    exit;
}

// You cannot change your own privilege (would let an admin accidentally demote themselves)
if ($userId === (int) $_SESSION['user_id'] && $privilege !== $target['privilege']) {
    echo json_encode(['success' => false, 'message' => 'You cannot change your own privilege.']);
    $conn->close();
    exit;
}

// Username must stay unique
$stmt = $conn->prepare('SELECT userId FROM users WHERE username = ? AND userId <> ?');
$stmt->bind_param('si', $username, $userId);
$stmt->execute();
if ($stmt->get_result()->fetch_assoc()) {
    echo json_encode(['success' => false, 'message' => 'That username is already taken.']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

if ($password !== '') {
    $stmt = $conn->prepare('UPDATE users SET name = ?, username = ?, email = ?, privilege = ?, password = ? WHERE userId = ?');
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt->bind_param('sssssi', $name, $username, $email, $privilege, $hash, $userId);
} else {
    $stmt = $conn->prepare('UPDATE users SET name = ?, username = ?, email = ?, privilege = ? WHERE userId = ?');
    $stmt->bind_param('ssssi', $name, $username, $email, $privilege, $userId);
}

$ok = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode($ok
    ? ['success' => true, 'message' => 'User updated successfully.']
    : ['success' => false, 'message' => 'Failed to update user.']);
?>
