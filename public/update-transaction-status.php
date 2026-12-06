<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw, true);

if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid JSON payload'
    ]);
    exit;
}

$transactionId = isset($payload['transactionId']) ? (int) $payload['transactionId'] : 0;
$status = trim($payload['status'] ?? '');

if ($transactionId <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'transactionId is required'
    ]);
    exit;
}

if (!$status) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'status is required'
    ]);
    exit;
}

// Allowed statuses
$allowedStatuses = [
    'Application Placed',
    'Application Approved',
    'Application Rejected',
    'Meet and Greet Scheduled',
    'Ready for Adoption',
    'Adopted',
    'Adopted-Final',
    'Paid',
    'Paid - Approved',
    'Refunded',
    'Cancelled'
];
if (!in_array($status, $allowedStatuses)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid status'
    ]);
    exit;
}

$conn = db_mysqli();

// Fetch transaction to know petId/userId (+ payment state for the gate below)
$fetch = $conn->prepare('SELECT petId, userId, userPayment, status, evaluation FROM transactions WHERE transactionId = ?');
if (!$fetch) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare fetch statement'
    ]);
    $conn->close();
    exit;
}

$fetch->bind_param('i', $transactionId);
$fetch->execute();
$result = $fetch->get_result();
if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Transaction not found'
    ]);
    $fetch->close();
    $conn->close();
    exit;
}

$baseRow = $result->fetch_assoc();
$fetch->close();

// Payment gate: only statuses that semantically require money are gated.
// The review stages (Application Approved, Meet and Greet Scheduled, Ready
// for Adoption) must NOT require payment — the applicant can only pay once
// the application reaches 'Ready for Adoption' (payment-page.php), which
// itself needs the admin's approval first, so gating them deadlocks the
// whole flow. Rejection / cancellation are always allowed.
$paymentRequired = [
    'Adopted',
    'Adopted-Final',
    'Paid',
    'Paid - Approved',
    'Refunded',
];
if (in_array($status, $paymentRequired, true)) {
    $paid = (float) ($baseRow['userPayment'] ?? 0) > 0;
    if (!$paid && !empty($baseRow['evaluation'])) {
        $evalData = json_decode($baseRow['evaluation'], true);
        $paid = is_array($evalData) && isset($evalData['payment']['status']) && $evalData['payment']['status'] === 'Paid';
    }
    if (!$paid) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'The applicant has not paid yet. Payment must be received before this application can move forward.'
        ]);
        $conn->close();
        exit;
    }
}

// Update transaction status
$stmt = $conn->prepare('UPDATE transactions SET status = ? WHERE transactionId = ?');
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare statement'
    ]);
    $conn->close();
    exit;
}

$stmt->bind_param('si', $status, $transactionId);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update transaction'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Keep pets.adoptedById in sync with the transaction lifecycle: Adopted-Final
// claims the pet for this transaction's user; moving OFF Adopted-Final
// (refund, cancellation, correction) releases it again so the pet reappears
// as available.
$petId = (int) ($baseRow['petId'] ?? 0);
$userId = (int) ($baseRow['userId'] ?? 0);

if ($status === 'Adopted-Final' && $petId > 0 && $userId > 0) {
    $petStmt = $conn->prepare('UPDATE pets SET adoptedById = ? WHERE petID = ?');
    if ($petStmt) {
        $petStmt->bind_param('ii', $userId, $petId);
        $petStmt->execute();
        $petStmt->close();
    }
} elseif ($status !== 'Adopted-Final' && $petId > 0) {
    $petStmt = $conn->prepare(
        'UPDATE pets SET adoptedById = NULL
         WHERE petID = ?
           AND adoptedById = (SELECT userId FROM transactions WHERE transactionId = ?)'
    );
    if ($petStmt) {
        $petStmt->bind_param('ii', $petId, $transactionId);
        $petStmt->execute();
        $petStmt->close();
    }
}

// Fetch updated transaction for response
$fetch2 = $conn->prepare(
    'SELECT t.transactionId, t.petId, t.userId, t.userPayment, t.dateTimeCreated, t.meetGreetDateTime, t.status, t.location, t.evaluation, p.price AS petPrice, p.adoptedById
     FROM transactions t
     LEFT JOIN pets p ON p.petID = t.petId
     WHERE t.transactionId = ?'
);
if ($fetch2) {
    $fetch2->bind_param('i', $transactionId);
    $fetch2->execute();
    $result2 = $fetch2->get_result();
    $updated = $result2->fetch_assoc();
    if ($updated && $updated['evaluation']) {
        $updated['evaluationDecoded'] = json_decode($updated['evaluation'], true);
    }
    $fetch2->close();
}

$conn->close();

echo json_encode([
    'success' => true,
    'message' => 'Status updated successfully',
    'transaction' => $updated ?? null
]);
?>
