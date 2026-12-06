<?php
// ============================================
// Jurassic Bark - session + access-control helpers
//
// Include AFTER db.php (ownership checks need $pdo):
//     require_once __DIR__ . '/../includes/db.php';
//     require_once __DIR__ . '/../includes/auth.php';
//
// The login session (set by login.php) holds:
//   $_SESSION['user_id'], ['user_name'], ['username'], ['privilege']
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- who is logged in -------------------------------------------------

// Verify the session's user still exists in the database. Needed because
// deleting an account (delete-user.php) cannot reach every device still
// holding that user's session cookie - without this, a deleted user's
// phantom session would keep passing require_user() forever.
// Returns true when verified, false when the account is gone (and the
// session was destroyed), true when no DB is loaded in this request
// (guard endpoints always load db.php; plain pages skip the check).
function jb_session_user_exists(): bool
{
    if (!function_exists('db_mysqli')) {
        return true; // plain page without db.php - nothing to verify against
    }
    try {
        $conn = db_mysqli();
    } catch (Throwable $e) {
        return true; // connection failure is db.php's problem, not auth's
    }
    $stmt = $conn->prepare('SELECT 1 FROM users WHERE userId = ? LIMIT 1');
    if (!$stmt) {
        return true; // table unavailable - fail open, endpoints handle their own errors
    }
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    if (!$exists) {
        // Account deleted under this session: kill the session completely.
        session_unset();
        session_destroy();
        if (session_status() === PHP_SESSION_NONE) {
            session_start(); // keep session_write_close() happy downstream
        }
        $_SESSION = [];
    }
    return $exists;
}

function current_user_id(): int
{
    if (!isset($_SESSION['user_id']) || (int) $_SESSION['user_id'] <= 0) {
        return 0;
    }
    static $verified = null; // one DB check per request, not one per guard
    if ($verified === null) {
        $verified = jb_session_user_exists();
    }
    return $verified ? (int) $_SESSION['user_id'] : 0;
}

function is_admin(): bool
{
    return isset($_SESSION['privilege']) && $_SESSION['privilege'] === 'admin';
}

// --- JSON API responses -----------------------------------------------

function json_forbidden(string $message = 'You do not have permission to do that.'): void
{
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

function json_unauthorized(string $message = 'You must be logged in.'): void
{
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $message]);
    exit;
}

// --- guards for JSON endpoints -----------------------------------------

// Any logged-in user may call this endpoint.
function require_user(): void
{
    if (current_user_id() === 0) {
        json_unauthorized();
    }
}

// Only logged-in admins may call this endpoint.
function require_admin(): void
{
    require_user();
    if (!is_admin()) {
        json_forbidden('Admin access required.');
    }
}

// True when the logged-in user owns the transaction, or is an admin.
function user_owns_transaction(mysqli $conn, int $transactionId): bool
{
    if ($transactionId <= 0) {
        return false;
    }
    if (is_admin()) {
        return true;
    }
    $stmt = $conn->prepare('SELECT 1 FROM transactions WHERE transactionId = ? AND userId = ?');
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('ii', $transactionId, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->store_result();
    $owned = $stmt->num_rows > 0;
    $stmt->close();
    return $owned;
}

// --- guards for full HTML pages ----------------------------------------
// (Pages redirect instead of returning JSON.)

function require_login_page(): void
{
    if (current_user_id() === 0) {
        header('Location: /login.php');
        exit;
    }
}

function require_admin_page(): void
{
    require_login_page();
    if (!is_admin()) {
        header('Location: /index.php');
        exit;
    }
}

// --- CSRF protection ---------------------------------------------------
// A token stored in the session, rendered into admin forms. The server
// rejects any state-changing POST that doesn't carry it, so a third-party
// site can't make the admin's browser submit forms on their behalf.

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_ok(?string $token): bool
{
    return is_string($token) && $token !== '' && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
