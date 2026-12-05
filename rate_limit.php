<?php
// ============================================
// Jurassic Bark - simple per-IP rate limiting
//
// Usage (after db_mysqli()):
//     require_once __DIR__ . '/rate_limit.php';
//     if (!rate_limit_allowed($conn, 'signup', 5, 3600)) {
//         // respond with "too many attempts" and stop
//     }
//     ... on success:
//     rate_limit_record($conn, 'signup');
//
// Attempts are stored in the `rate_limits` table. Rows older than a day
// are pruned opportunistically on every check.
// ============================================

/**
 * Best-effort client IP. Shared hosts often sit behind a proxy, so prefer
 * the first X-Forwarded-For entry when present; fall back to REMOTE_ADDR.
 */
function rate_limit_client_ip(): string
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $first = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if ($first !== '' && filter_var($first, FILTER_VALIDATE_IP)) {
            return $first;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

/** Count attempts for this IP+action inside the window (seconds). */
function rate_limit_count(mysqli $conn, string $action, int $windowSeconds): int
{
    $stmt = $conn->prepare(
        'SELECT COUNT(*) FROM rate_limits
         WHERE ip_address = ? AND action = ?
           AND created_at >= (NOW() - INTERVAL ? SECOND)'
    );
    if (!$stmt) {
        return 0; // fail open if the table is missing - never block the whole site
    }
    $ip = rate_limit_client_ip();
    $stmt->bind_param('ssi', $ip, $action, $windowSeconds);
    $stmt->execute();
    $count = (int) ($stmt->get_result()->fetch_row()[0] ?? 0);
    $stmt->close();
    return $count;
}

/** True when the caller is under the limit (max attempts per window). */
function rate_limit_allowed(mysqli $conn, string $action, int $maxAttempts, int $windowSeconds): bool
{
    // Housekeeping: drop attempts older than a day so the table stays small.
    if (random_int(1, 10) === 1) {
        $conn->query('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)');
    }
    return rate_limit_count($conn, $action, $windowSeconds) < $maxAttempts;
}

/** Record one attempt for this IP+action. */
function rate_limit_record(mysqli $conn, string $action): void
{
    $stmt = $conn->prepare('INSERT INTO rate_limits (ip_address, action) VALUES (?, ?)');
    if (!$stmt) {
        return;
    }
    $ip = rate_limit_client_ip();
    $stmt->bind_param('ss', $ip, $action);
    $stmt->execute();
    $stmt->close();
}
