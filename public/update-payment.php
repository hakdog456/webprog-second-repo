<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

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

// Payments are demo-only (see config.example.php). This guard makes sure a
// real gateway can never be half-configured: until PAYMENT_MODE changes,
// no endpoint pretends to take real money.
if (!defined('PAYMENT_MODE') || PAYMENT_MODE !== 'sandbox') {
    http_response_code(501);
    echo json_encode([
        'success' => false,
        'message' => 'Real payments are not configured on this deployment.'
    ]);
    exit;
}

$transactionId = isset($payload['transactionId']) ? (int) $payload['transactionId'] : 0;
$total = trim($payload['total'] ?? '');

if ($transactionId <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'transactionId is required'
    ]);
    exit;
}

if ($total === '' || !is_numeric($total) || (float) $total <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'total must be a positive amount'
    ]);
    exit;
}

$conn = db_mysqli();

// Fetch current evaluation JSON, the owner (permission check) and the pet's
// real price. The amount paid comes from the DB, never from the client —
// otherwise anyone could pay ₱1 for any pet.
$fetch = $conn->prepare(
    'SELECT t.evaluation, t.userId, t.status, t.userPayment, p.price
     FROM transactions t
     JOIN pets p ON p.petID = t.petId
     WHERE t.transactionId = ?'
);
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

$row = $result->fetch_assoc();

// Only the transaction's owner (or an admin) may pay for it
if (!is_admin() && (int) ($row['userId'] ?? 0) !== current_user_id()) {
    json_forbidden('This transaction belongs to another account.');
}

// Block duplicate payments — the fee is charged once per transaction
if ((float) ($row['userPayment'] ?? 0) > 0) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'message' => 'This transaction has already been paid.'
    ]);
    $fetch->close();
    $conn->close();
    exit;
}

$evaluation = json_decode($row['evaluation'] ?? '', true);
if (!is_array($evaluation)) $evaluation = []; // legacy rows may hold a double-encoded string

// The authoritative amount: the pet's price in the DB.
// The client-sent total is recorded for reference only.
$serverPrice = (float) ($row['price'] ?? 0);

// Add payment info to the JSON, preserving existing data
$existingPayment = is_array($evaluation['payment'] ?? null) ? $evaluation['payment'] : [];
// Mock reference for the sandbox payment. Never store raw card data — the
// client never sends it and this endpoint never accepts it.
$reference = sprintf('JB-SBX-%s-%06d', gmdate('Ymd'), $transactionId)
    . '-' . strtoupper(bin2hex(random_bytes(3)));

$evaluation['payment'] = array_merge($existingPayment, [
    'total' => number_format($serverPrice, 2, '.', ''),
    'clientTotal' => $total,
    'method' => 'Card (sandbox demo)',
    'reference' => $reference,
    'date' => gmdate('c'), // capture payment timestamp at processing
    'status' => 'Paid'
]);

$evaluationJson = json_encode($evaluation, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if ($evaluationJson === false) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to encode evaluation JSON'
    ]);
    $fetch->close();
    $conn->close();
    exit;
}

$fetch->close();

// Only mark the transaction 'Paid' when payment completes the Ready for
// Adoption stage. Paying earlier (e.g. right after placing the application)
// records the fee but leaves the application in the admin's review queue —
// the admin, not the payment, advances the flow.
$currentStatus = trim($row['status'] ?? '');
$newStatus = ($currentStatus === 'Ready for Adoption') ? 'Paid' : $currentStatus;

// Update the transaction with new evaluation and status
$stmt = $conn->prepare(
    'UPDATE transactions SET evaluation = ?, status = ?, userPayment = ? WHERE transactionId = ?'
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare update statement'
    ]);
    $conn->close();
    exit;
}

// userPayment is the server-verified price, not the client string
$numericTotal = $serverPrice;

$stmt->bind_param('ssdi', $evaluationJson, $newStatus, $numericTotal, $transactionId);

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

if ($stmt->affected_rows === 0) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Transaction not found or no changes made'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();

// Fetch the updated transaction
$fetch2 = $conn->prepare(
    'SELECT transactionId, petId, userId, userPayment, dateTimeCreated, meetGreetDateTime, status, location, evaluation
     FROM transactions
     WHERE transactionId = ?'
);

$fetch2->bind_param('i', $transactionId);
$fetch2->execute();
$result2 = $fetch2->get_result();
$transaction = $result2->fetch_assoc();

if ($transaction['evaluation']) {
    $transaction['evaluationDecoded'] = json_decode($transaction['evaluation'], true);
}

$fetch2->close();
$conn->close();

echo json_encode([
    'success' => true,
    'message' => $newStatus === 'Paid'
        ? 'Payment processed and status updated to Paid'
        : 'Payment received — awaiting review',
    'transaction' => $transaction
]);
?>
