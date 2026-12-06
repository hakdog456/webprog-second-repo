<?php
session_start();
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/rate_limit.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/email-confirmation.php';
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

// The applicant is ALWAYS the logged-in user - never a client-supplied id.
$userId = current_user_id();

$petId = isset($payload['petId']) ? (int) $payload['petId'] : 0;
$userPayment = isset($payload['userPayment']) ? (float) $payload['userPayment'] : 0.0;
$meetGreetDateTime = $payload['meetGreetDateTime'] ?? null;
$status = trim($payload['status'] ?? 'Application Placed');
$location = '[Pending - to be set in meet & greet form]'; // placeholder until meet-and-greet form fills it
$evaluation = $payload['evaluation'] ?? [];
// Some clients send the evaluation as a pre-encoded JSON string. Normalize it
// here so the DB always stores a proper JSON object - never a double-encoded
// string (which would make every later json_decode() return a string and the
// array-access downstream fatal).
if (is_string($evaluation) && $evaluation !== '') {
    $decoded = json_decode($evaluation, true);
    $evaluation = is_array($decoded) ? $decoded : [];
} elseif (!is_array($evaluation)) {
    $evaluation = [];
}

if (strlen($status) > 50) {
    $status = substr($status, 0, 50);
}

$errors = [];
if ($petId <= 0) {
    $errors[] = 'a valid petId is required';
}

$evaluationJson = json_encode($evaluation, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($evaluationJson === false) {
    $errors[] = 'evaluation must be JSON serializable';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => implode('; ', $errors)
    ]);
    exit;
}

if ($meetGreetDateTime) {
    $timestamp = strtotime($meetGreetDateTime);
    $meetGreetDateTime = $timestamp ? date('Y-m-d H:i:s', $timestamp) : date('Y-m-d H:i:s');
} else {
    $meetGreetDateTime = date('Y-m-d H:i:s');
}

$conn = db_mysqli();

// Rate limit: max 10 applications per IP per hour
if (!rate_limit_allowed($conn, 'application', 10, 3600)) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'message' => 'Too many applications submitted. Please try again later.'
    ]);
    $conn->close();
    exit;
}

// The pet must be a real, still-available pet - applications are never
// created against invented placeholder rows or pets that are already adopted.
$petName = '';
$petAdoptedById = 0;
$checkPet = $conn->prepare('SELECT name, adoptedById FROM pets WHERE petID = ?');
$checkPet->bind_param('i', $petId);
$checkPet->execute();
$checkPet->store_result();

if ($checkPet->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Pet not found'
    ]);
    $checkPet->close();
    $conn->close();
    exit;
}

$checkPet->bind_result($petName, $petAdoptedById);
$checkPet->fetch();
$checkPet->close();

if (!empty($petAdoptedById)) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, ' . $petName . ' has already been adopted and is no longer available.'
    ]);
    $conn->close();
    exit;
}

$stmt = $conn->prepare(
    'INSERT INTO transactions (petId, userId, userPayment, meetGreetDateTime, status, location, evaluation)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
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

$stmt->bind_param(
    'iidssss',
    $petId,
    $userId,
    $userPayment,
    $meetGreetDateTime,
    $status,
    $location,
    $evaluationJson
);

if (!$stmt->execute()) {
    $message = 'Failed to create transaction';
    if ($conn->errno === 1062) {
        // Duplicate application is a user mistake, not a server failure.
        http_response_code(409);
        $message = 'A transaction for this pet and user already exists.';
    } elseif ($conn->errno === 1452) {
        http_response_code(422);
        $message = 'Pet or user does not exist.';
    }
    // Any other SQL error is never sent to the browser - only the generic
    // message above goes out. 500 only remains for genuine server failures.
    if ($conn->errno !== 1062 && $conn->errno !== 1452) {
        http_response_code(500);
    }

    echo json_encode([
        'success' => false,
        'message' => $message
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

$transactionId = $stmt->insert_id;

rate_limit_record($conn, 'application');

$stmt->close();

// Best-effort confirmation email (log-only stub; never blocks the application).
$applicantEmail = $_SESSION['user_email'] ?? ($_SESSION['email'] ?? 'unknown@jurassicbark.local');
$applicantName = $_SESSION['user_name'] ?? ($_SESSION['username'] ?? 'Adopter');
email_confirmation_send([
    'transactionId'     => $transactionId,
    'petName'           => $petName,
    'applicantName'     => $applicantName,
    'applicantEmail'    => $applicantEmail,
    'meetGreetDateTime' => $meetGreetDateTime,
    'status'            => $status,
]);

// Fetch the inserted row for debugging/confirmation
$rowData = null;
$fetch = $conn->prepare('SELECT transactionId, petId, userId, userPayment, meetGreetDateTime, status, location, evaluation FROM transactions WHERE transactionId = ?');
if ($fetch) {
    $fetch->bind_param('i', $transactionId);
    if ($fetch->execute()) {
        $result = $fetch->get_result();
        if ($result) {
            $rowData = $result->fetch_assoc();
            if ($rowData) {
                $decodedEval = json_decode($rowData['evaluation'], true);
                $rowData['evaluationDecoded'] = $decodedEval ?? null;
            }
        }
    }
    $fetch->close();
}

$conn->close();

echo json_encode([
    'success' => true,
    'transactionId' => $transactionId,
    'row' => $rowData
]);
?>
