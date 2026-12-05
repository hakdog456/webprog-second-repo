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

// You cannot delete your own account
if ($userId === (int) $_SESSION['user_id']) {
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account.']);
    exit;
}

$conn = db_mysqli();

// Target must exist
$stmt = $conn->prepare('SELECT userId FROM users WHERE userId = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
if (!$stmt->get_result()->fetch_assoc()) {
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Block deletion while the user still has in-flight applications or unreturned payments
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS active
     FROM transactions
     WHERE userId = ? AND status NOT IN ('Adopted-Final', 'Application Rejected', 'Cancelled')"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ((int) $row['active'] > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'This user still has active applications or pending payments. Resolve them before deleting the account.'
    ]);
    $conn->close();
    exit;
}

// Remove likes first, then the user
$stmt = $conn->prepare('DELETE FROM likedpet WHERE userId = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare('DELETE FROM users WHERE userId = ?');
$stmt->bind_param('i', $userId);
$ok = $stmt->execute();
$stmt->close();
$conn->close();

echo json_encode($ok
    ? ['success' => true, 'message' => 'User deleted successfully.']
    : ['success' => false, 'message' => 'Failed to delete user.']);
?>
