<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$conn = db_mysqli();

$stmt = $conn->prepare(
    'SELECT t.transactionId, t.petId, t.userId, t.status, t.userPayment, t.dateTimeCreated,
            t.evaluation, p.name AS petName, p.price AS petPrice, p.type AS petType,
            u.name AS userName, u.username
     FROM transactions t
     LEFT JOIN pets p ON p.petID = t.petId
     LEFT JOIN users u ON u.userId = t.userId
     ORDER BY t.dateTimeCreated DESC'
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to prepare statement']);
    $conn->close();
    exit;
}

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to execute statement']);
    $stmt->close();
    $conn->close();
    exit;
}

$result = $stmt->get_result();
$payments = [];
while ($row = $result->fetch_assoc()) {
    // Payment details live in the evaluation JSON under "payment".
    // userPayment alone is only the price snapshot taken at application
    // time — it does NOT mean money changed hands, so it never marks a
    // transaction as paid by itself.
    $evaluation = json_decode($row['evaluation'] ?? '', true) ?? [];
    $payment = is_array($evaluation['payment'] ?? null) ? $evaluation['payment'] : [];

    $paidStates = ['Paid', 'Paid-Approved', 'Adopted-Final'];
    $isPaid = (($payment['status'] ?? '') === 'Paid') || ($payment === [] && in_array($row['status'], $paidStates, true));

    // Normalize the amount: legacy rows stored "₱1500.00" strings, newer
    // rows store plain numbers. Always return a bare number string.
    $rawTotal = $payment['total'] ?? null;
    $amount = null;
    if ($rawTotal !== null && $rawTotal !== '') {
        $amount = (float) preg_replace('/[^0-9.]/', '', (string) $rawTotal);
    } elseif ($isPaid && (float) $row['userPayment'] > 0) {
        $amount = (float) $row['userPayment'];
    }

    $paidDate = null;
    if (!empty($payment['date'])) {
        $ts = strtotime($payment['date']);
        $paidDate = $ts ? date('Y-m-d H:i', $ts) : null;
    }

    $payments[] = [
        'transactionId' => (int) $row['transactionId'],
        'petId'         => (int) $row['petId'],
        'petName'       => $row['petName'],
        'petType'       => $row['petType'],
        'userId'        => (int) $row['userId'],
        'userName'      => $row['userName'],
        'username'      => $row['username'],
        'txStatus'      => $row['status'],
        'payStatus'     => $isPaid ? 'Paid' : ($payment['status'] ?? 'Pending'),
        'method'        => $payment['method'] ?? null,
        'reference'     => $payment['reference'] ?? null,
        'amount'        => $amount,
        'paidDate'      => $paidDate,
        'createdDate'   => $row['dateTimeCreated'],
    ];
}

$stmt->close();
$conn->close();

echo json_encode([
    'success'  => true,
    'payments' => $payments,
    'count'    => count($payments)
]);
?>
