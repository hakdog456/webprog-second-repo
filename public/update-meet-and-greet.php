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

$transactionId = isset($payload['transactionId']) ? (int) $payload['transactionId'] : 0;
$meetGreetDateTime = trim($payload['meetGreetDateTime'] ?? '');
$location = trim($payload['location'] ?? '');
$message = trim($payload['message'] ?? '');

if ($transactionId <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'transactionId is required'
    ]);
    exit;
}

if (!$meetGreetDateTime || !$location) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'meetGreetDateTime and location are required'
    ]);
    exit;
}

// The schedule page sends "YYYY-MM-DD HH:MM:SS"; anything else is rejected
// instead of being silently stored as garbage in the DB.
$dt = DateTime::createFromFormat('Y-m-d H:i:s', $meetGreetDateTime);
if (!$dt || $dt->format('Y-m-d H:i:s') !== $meetGreetDateTime) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'meetGreetDateTime must be in YYYY-MM-DD HH:MM:SS format'
    ]);
    exit;
}

// No scheduling meet & greets in the past (5-minute slack absorbs clock skew)
if ($dt->getTimestamp() < time() - 300) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Meet and greet date/time cannot be in the past'
    ]);
    exit;
}

if (mb_strlen($location) > 300) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Location is too long (max 300 characters)'
    ]);
    exit;
}

$conn = db_mysqli();

// First, fetch the current evaluation JSON (+ payment state for the gate
// below, and owner, for the permission check)
$fetch = $conn->prepare('SELECT userPayment, evaluation, userId FROM transactions WHERE transactionId = ?');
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

// Only the transaction's owner (or an admin) may schedule its meet & greet
if (!is_admin() && (int) ($row['userId'] ?? 0) !== current_user_id()) {
    json_forbidden('This transaction belongs to another account.');
}

// Payment gate (same rule as update-transaction-status.php): scheduling the
// meet & greet moves the application forward to "Meet and Greet Scheduled",
// which requires the applicant to have actually paid on their end.
$paid = (float) ($row['userPayment'] ?? 0) > 0;
if (!$paid && !empty($row['evaluation'])) {
    $evalData = json_decode($row['evaluation'], true);
    $paid = is_array($evalData) && isset($evalData['payment']['status']) && $evalData['payment']['status'] === 'Paid';
}
if (!$paid) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'The applicant has not paid yet. Payment must be received before this application can move forward.'
    ]);
    $fetch->close();
    $conn->close();
    exit;
}

// Double-booking guard: the same pet (or the same user) cannot have two
// meet & greets within 30 minutes of each other. Cancelled/Denied
// transactions do not block the slot.
$conflict = $conn->prepare(
    'SELECT transactionId, petId FROM transactions
     WHERE transactionId <> ?
       AND meetGreetDateTime IS NOT NULL
       AND meetGreetDateTime <> \'\'
       AND ABS(TIMESTAMPDIFF(MINUTE, meetGreetDateTime, ?)) < 30
       AND status NOT IN (\'Cancelled\', \'Denied\')
       AND (petId = (SELECT petId FROM transactions WHERE transactionId = ?)
            OR userId = (SELECT userId FROM transactions WHERE transactionId = ?))
     LIMIT 1'
);

if ($conflict) {
    $conflict->bind_param('isii', $transactionId, $meetGreetDateTime, $transactionId, $transactionId);
    $conflict->execute();
    $conflictResult = $conflict->get_result();
    if ($conflictResult && $conflictResult->num_rows > 0) {
        http_response_code(409);
        echo json_encode([
            'success' => false,
            'message' => 'That time slot conflicts with an existing meet and greet for this pet or your account. Please pick a different time.'
        ]);
        $conflict->close();
        $fetch->close();
        $conn->close();
        exit;
    }
    $conflict->close();
}

$evaluation = json_decode($row['evaluation'] ?? '', true);
if (!is_array($evaluation)) $evaluation = []; // legacy rows may hold a double-encoded string

// Add/update the meet and greet info
$evaluation['meetAndGreet'] = [
    'date' => $meetGreetDateTime,
    'location' => $location,
    'message' => $message
];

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

// Update the transaction
$newStatus = 'Meet and Greet Scheduled';

$stmt = $conn->prepare(
    'UPDATE transactions SET meetGreetDateTime = ?, location = ?, evaluation = ?, status = ? WHERE transactionId = ?'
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

$stmt->bind_param('ssssi', $meetGreetDateTime, $location, $evaluationJson, $newStatus, $transactionId);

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
        'message' => 'Transaction not found'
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
    'message' => 'Meet and greet details updated',
    'transaction' => $transaction
]);
?>
