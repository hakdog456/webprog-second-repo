<?php
// ========== get-all-pets-admin.php ==========
// Fetches all pets including adopted ones for admin view

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

try {
    // Get all pets (including adopted ones)
    $stmt = $pdo->query('SELECT petID, name, type, breed, age, price, details, imageDirectory, adoptedById FROM pets ORDER BY petID DESC');
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'pets' => $pets]);
} catch (PDOException $e) {
    error_log('[jurassic-bark] DB error in get-all-pets-admin.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
}
?>