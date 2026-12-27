<?php
// ========== get-pet.php ==========
// Fetches a single pet by ID

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';

if (!isset($_GET['petId'])) {
    echo json_encode(['success' => false, 'message' => 'No pet ID provided']);
    exit;
}

$petId = intval($_GET['petId']);

try {
    $stmt = $pdo->prepare('SELECT petID, name, type, breed, age, price, details, imageDirectory, adoptedById FROM pets WHERE petID = ?');
    $stmt->execute([$petId]);
    $pet = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($pet) {
        echo json_encode(['success' => true, 'pet' => $pet]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Pet not found']);
    }
} catch (PDOException $e) {
    error_log('[jurassic-bark] DB error in get-pet.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
}
?>