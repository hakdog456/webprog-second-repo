<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/rate_limit.php';

$conn = db_mysqli();

/**
 * Emit a minimal HTML shell that loads global.js, stashes a flash
 * message, then navigates. global.js turns it into a toast on the
 * next page. A bare <script> echo would throw ReferenceError and
 * leave the user on a blank white page.
 */
function signup_flash_exit(string $msg, string $type, string $goto = ''): void
{
    $v = @filemtime(__DIR__ . '/assets/js/global.js') ?: 1;
    $go = $goto !== '' ? "window.location=" . json_encode($goto) . ";" : "window.history.back();";
    echo "<!DOCTYPE html><html><head><meta charset='utf-8'>"
       . "<script src='assets/js/global.js?v=" . (int) $v . "'></script></head><body>"
       . "<script>jbFlash(" . json_encode($msg) . ", " . json_encode($type) . "); " . $go . "</script>"
       . "</body></html>";
    exit;
}

// If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? '');
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    // Server-side validation so junk never reaches the DB
    if ($name === '' || $username === '' || $email === '' || $password === '') {
        signup_flash_exit('All fields are required.', 'error');
    }

    // Usernames: letters, numbers, dot, underscore only, 3-30 chars
    if (!preg_match('/^[A-Za-z0-9._]{3,30}$/', $username)) {
        signup_flash_exit('Username must be 3-30 characters (letters, numbers, dot or underscore only).', 'error');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        signup_flash_exit('Please enter a valid email address.', 'error');
    }

    if (mb_strlen($password) < 8) {
        signup_flash_exit('Password must be at least 8 characters.', 'error');
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        signup_flash_exit('Passwords do not match.', 'error');
    }

    // Rate limit: max 5 signup attempts per IP per hour
    if (!rate_limit_allowed($conn, 'signup', 5, 3600)) {
        signup_flash_exit('Too many signup attempts. Please try again later.', 'error');
    }
    rate_limit_record($conn, 'signup');

    // Hash password (secure)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (name, username, password, privilege, email)
            VALUES (?, ?, ?, 'user', ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $username, $hashedPassword, $email);

    if ($stmt->execute()) {
        signup_flash_exit('Account created successfully!', 'success', 'login.php');
    } else {
        // Check for duplicate username or email
        if ($conn->errno == 1062) {
            signup_flash_exit('Username or email already exists.', 'error');
        } else {
            // Never echo raw SQL errors to the page
            signup_flash_exit('Could not create account. Please try again.', 'error');
        }
    }

    $stmt->close();
}

$conn->close();
?>
