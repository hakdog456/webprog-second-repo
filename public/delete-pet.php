<?php
// ========== delete-pet.php ==========
// Deletes a pet from the database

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

if (!isset($input['petId'])) {
    echo json_encode(['success' => false, 'message' => 'No pet ID provided']);
    exit;
}

$petId = intval($input['petId']);

try {
    // Get image path before deleting
    $stmt = $pdo->prepare('SELECT imageDirectory FROM pets WHERE petID = ?');
    $stmt->execute([$petId]);
    $pet = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Delete pet from database (CASCADE will handle related records)
    $stmt = $pdo->prepare('DELETE FROM pets WHERE petID = ?');
    $stmt->execute([$petId]);
    
    // Delete image file if it exists
    if ($pet && !empty($pet['imageDirectory'])) {
        $fsPath = __DIR__ . '/' . ltrim($pet['imageDirectory'], '/');
        if (file_exists($fsPath)) {
            unlink($fsPath);
        }
    }
    
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    error_log('[jurassic-bark] DB error in delete-pet.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
}
?>