<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_user();

$mysqli = db_mysqli();

$action = $_GET['action'] ?? '';
$petId = intval($_GET['petId'] ?? 0);
// Likes always belong to the logged-in user - client-supplied
// userId/username parameters are ignored.
$userId = current_user_id();

if (!$action || !$petId) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing action or petId']);
    exit;
}

if (!$userId) {
    http_response_code(400);
    echo json_encode(['error' => 'Could not resolve user']);
    exit;
}

if ($action === 'add') {
    // Insert like
    $stmt = $mysqli->prepare("INSERT INTO likedpet (userId, petId) VALUES (?, ?) ON DUPLICATE KEY UPDATE userId=userId");
    if ($stmt) {
        $stmt->bind_param("ii", $userId, $petId);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'liked' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to add like']);
        }
        $stmt->close();
    }
} elseif ($action === 'remove') {
    // Delete like
    $stmt = $mysqli->prepare("DELETE FROM likedpet WHERE userId = ? AND petId = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $userId, $petId);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'liked' => false]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Failed to remove like']);
        }
        $stmt->close();
    }
} elseif ($action === 'check') {
    // Check if pet is liked
    $stmt = $mysqli->prepare("SELECT 1 FROM likedpet WHERE userId = ? AND petId = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $userId, $petId);
        $stmt->execute();
        $result = $stmt->get_result();
        $liked = $result->num_rows > 0;
        echo json_encode(['success' => true, 'liked' => $liked]);
        $stmt->close();
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid action']);
}

$mysqli->close();
