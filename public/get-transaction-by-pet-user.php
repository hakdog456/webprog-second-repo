<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

// Handle both GET and POST requests
$data = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = $_GET;
}

// Validate required parameters. The username parameter is accepted for
// backwards compatibility but IGNORED - identity always comes from the
// login session so one user can never read another user's transactions.
if (!isset($data['petID'])) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'petID is required'
    ]);
    exit;
}

$petID = (int) $data['petID'];
$userId = current_user_id();

// Connect to database
$conn = db_mysqli();

// Query to find the session user's transaction for this pet
$stmt = $conn->prepare(
    'SELECT t.transactionId, t.petId, t.userId, t.userPayment, t.dateTimeCreated, 
            t.meetGreetDateTime, t.status, t.location, t.evaluation
     FROM transactions t
     WHERE t.petId = ? AND t.userId = ?'
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to prepare statement'
    ]);
    $conn->close();
    exit;
}

$stmt->bind_param('ii', $petID, $userId);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to execute query'
    ]);
    $conn->close();
    exit;
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // No transaction found
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'transaction' => null
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$transaction = $result->fetch_assoc();

// Parse evaluation JSON if it exists
if (isset($transaction['evaluation']) && is_string($transaction['evaluation'])) {
    $transaction['evaluation'] = json_decode($transaction['evaluation'], true);
}

http_response_code(200);
echo json_encode([
    'success' => true,
    'transaction' => $transaction
]);

$stmt->close();
$conn->close();
?>
