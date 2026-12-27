<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

$status = $_GET['status'] ?? $_POST['status'] ?? '';
$status = trim($status);

$allowedStatuses = [
    'Application Placed',
    'Application Approved',
    'Application Rejected',
    'Meet and Greet Scheduled',
    'Ready for Adoption',
    'Adopted',
    'Paid',
    'Paid - Approved',
    'Refunded',
    'Adopted-Final'
];

if (!$status || !in_array($status, $allowedStatuses, true)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing status'
    ]);
    exit;
}

$conn = db_mysqli();

// Admins may pick up any transaction with this status; regular users are
// only ever matched with their own (identity comes from the login session).
$ownerFilter = is_admin() ? '' : ' AND t.userId = ' . current_user_id();

// Try to find a real (non-seeded) transaction with this status first.
$primaryQuery = 'SELECT t.transactionId, t.petId, t.userId, t.userPayment, t.dateTimeCreated, t.meetGreetDateTime, t.status, t.location, t.evaluation, p.price AS petPrice
    FROM transactions t
    LEFT JOIN pets p ON p.petID = t.petId
    WHERE t.status = ?' . $ownerFilter . '
      AND (
          t.evaluation IS NULL
          OR JSON_EXTRACT(t.evaluation, "$.seeded") IS NULL
          OR JSON_EXTRACT(t.evaluation, "$.seeded") = false
       )
    ORDER BY t.dateTimeCreated ASC
    LIMIT 1';

$fallbackQuery = 'SELECT t.transactionId, t.petId, t.userId, t.userPayment, t.dateTimeCreated, t.meetGreetDateTime, t.status, t.location, t.evaluation, p.price AS petPrice
    FROM transactions t
    LEFT JOIN pets p ON p.petID = t.petId
    WHERE t.status = ?' . $ownerFilter . '
    ORDER BY t.dateTimeCreated ASC
    LIMIT 1';

$stmt = $conn->prepare($primaryQuery);
if ($stmt) {
    $stmt->bind_param('s', $status);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $transaction = $result->fetch_assoc();
        if ($transaction['evaluation']) {
            $transaction['evaluationDecoded'] = json_decode($transaction['evaluation'], true);
        }
        $stmt->close();
        $conn->close();
        echo json_encode([
            'success' => true,
            'transaction' => $transaction
        ]);
        exit;
    }
    $stmt->close();
}

// No transaction found with this status
$conn->close();
http_response_code(404);
echo json_encode([
    'success' => false,
    'message' => 'No transaction found with status: ' . $status
]);
?>
