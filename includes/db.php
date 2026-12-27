<?php
// ============================================
// Jurassic Bark - single shared database connection
//
// Every script that needs the database starts with:
//     require_once __DIR__ . '/db.php';
//
// - `$pdo`        : PDO connection (preferred for new code)
// - `db_mysqli()` : mysqli connection (used by the existing mysqli scripts)
//
// Credentials come from config.php only - never hard-code them here.
// ============================================

require_once __DIR__ . '/../config/config.php';

date_default_timezone_set(APP_TIMEZONE);

$pdo = new PDO(
    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
);

// Shared mysqli connection for the existing mysqli-based scripts.
// Returns a connected connection; on failure it answers with a generic
// 500 JSON error and stops (same behaviour the scripts had inline).
function db_mysqli(): mysqli
{
    static $conn = null;
    // Some pages close the shared connection ($conn->close()) after their
    // queries, then keep rendering (nav.php re-checks the session user).
    // Calling anything on a closed mysqli throws "mysqli object is already
    // closed", so verify the cached handle is still usable and reopen when
    // it is not. ping() is deprecated since PHP 8.4 (host runs 8.4) and its
    // notice would leak into JSON responses, so probe with a tiny query
    // instead; a lost connection returns false and triggers a reconnect.
    if ($conn !== null) {
        try {
            if ($conn->query('SELECT 1') !== false) {
                return $conn;
            }
        } catch (Throwable $e) {
            // closed handle - fall through and reopen
        }
    }
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    $conn->set_charset('utf8mb4');
    // PHP 8.1+ defaults mysqli to exception mode, which turns any
    // duplicate-key (1062) or FK (1452) error into an uncaught 500.
    // This codebase checks $conn->errno after execute(), so restore
    // the classic return-false-and-set-errno behaviour.
    mysqli_report(MYSQLI_REPORT_OFF);
    return $conn;
}
