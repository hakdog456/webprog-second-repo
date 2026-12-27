<?php
// ========== update-pet.php ==========
// Updates an existing pet in the database

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// CSRF: reject POSTs that don't carry the session token
if (!csrf_ok($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing security token. Reload the page and try again.']);
    exit;
}

try {
    // Validate required fields
    if (empty($_POST['petId']) || empty($_POST['name']) || empty($_POST['breed']) || 
        empty($_POST['age']) || empty($_POST['type']) || empty($_POST['price'])) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $petId = intval($_POST['petId']);
    $name = $_POST['name'];
    $breed = $_POST['breed'];
    $age = intval($_POST['age']);
    $type = $_POST['type'];
    $price = floatval($_POST['price']);
    $details = $_POST['details']; // Already JSON string from client
    
    // Existing image path comes from the DATABASE row, never from the
    // client (a client-supplied path could delete arbitrary files).
    $imgLookup = $pdo->prepare('SELECT imageDirectory FROM pets WHERE petID = ?');
    $imgLookup->execute([$petId]);
    $existingRow = $imgLookup->fetch();
    $imageDirectory = $existingRow ? (string) ($existingRow['imageDirectory'] ?? '') : '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadWebDir = 'assets/images/homeImages/petPics/';
        $uploadFsDir  = __DIR__ . '/' . $uploadWebDir;
        
        if (!is_dir($uploadFsDir)) {
            mkdir($uploadFsDir, 0755, true);
        }
        
        $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (!in_array($fileExtension, $allowedExtensions)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type']);
            exit;
        }
        
        $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['image']['name']);
        $targetPath = $uploadFsDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            // Delete the old image, but only if it lives inside the upload dir
            $oldFsPath = __DIR__ . '/' . ltrim($imageDirectory, '/');
            if (!empty($imageDirectory) && file_exists($oldFsPath)) {
                $realOld = realpath($oldFsPath);
                $realDir = realpath($uploadFsDir);
                if ($realOld && $realDir && strpos($realOld, $realDir) === 0) {
                    unlink($realOld);
                }
            }
            $imageDirectory = '/' . $uploadWebDir . $fileName;
        }
    }

    // Update pet in database
    $stmt = $pdo->prepare('UPDATE pets SET name = ?, type = ?, breed = ?, age = ?, price = ?, details = ?, imageDirectory = ? WHERE petID = ?');
    $stmt->execute([$name, $type, $breed, $age, $price, $details, $imageDirectory, $petId]);
    
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    error_log('[jurassic-bark] DB error in update-pet.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'A server error occurred. Please try again later.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>