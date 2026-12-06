<?php
// ========== delete-transaction.php ==========
// Admin-only: removes an adoption transaction record entirely.
// If the deleted transaction was the one that claimed the pet
// (Adopted-Final), the pet is released so it shows as available again.

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

// CSRF: reject POSTs that don't carry the session token
if (!csrf_ok($input['csrfToken'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing security token. Reload the page and try again.']);
    exit;
}

$transactionId = (int) ($input['transactionId'] ?? 0);
if ($transactionId <= 0) {
    echo json_encode(['success' => false, 'message' => 'No transaction ID provided']);
    exit;
}

try {
    $conn = db_mysqli();

    // Capture petId/userId first so the pet can be released after deletion
    $stmt = $conn->prepare('SELECT petId, userId FROM transactions WHERE transactionId = ?');
    $stmt->bind_param('i', $transactionId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Transaction not found']);
        $conn->close();
        exit;
    }

    $petId = (int) $row['petId'];
    $userId = (int) $row['userId'];

    $stmt = $conn->prepare('DELETE FROM transactions WHERE transactionId = ?');
    $stmt->bind_param('i', $transactionId);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete transaction']);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // Release the pet if THIS transaction's user was the one holding it
    // (mirrors the release logic in update-transaction-status.php)
    if ($petId > 0 && $userId > 0) {
        $release = $conn->prepare('UPDATE pets SET adoptedById = NULL WHERE petID = ? AND adoptedById = ?');
        if ($release) {
            $release->bind_param('ii', $petId, $userId);
            $release->execute();
            $release->close();
        }
    }

    $conn->close();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    error_log('[jurassic-bark] DB error in delete-transaction.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
}
?>
