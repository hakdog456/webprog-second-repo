<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/rate_limit.php';

$conn = db_mysqli();

// If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST["name"] ?? '');
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    // Server-side validation so junk never reaches the DB
    if ($name === '' || $username === '' || $email === '' || $password === '') {
        echo "<script>jbFlash('All fields are required.', 'error'); window.history.back();</script>";
        exit;
    }

    // Usernames: letters, numbers, dot, underscore only, 3-30 chars
    if (!preg_match('/^[A-Za-z0-9._]{3,30}$/', $username)) {
        echo "<script>jbFlash('Username must be 3-30 characters (letters, numbers, dot or underscore only).', 'error'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        echo "<script>jbFlash('Please enter a valid email address.', 'error'); window.history.back();</script>";
        exit;
    }

    if (mb_strlen($password) < 8) {
        echo "<script>jbFlash('Password must be at least 8 characters.', 'error'); window.history.back();</script>";
        exit;
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>jbFlash('Passwords do not match.', 'error'); window.history.back();</script>";
        exit;
    }

    // Rate limit: max 5 signup attempts per IP per hour
    if (!rate_limit_allowed($conn, 'signup', 5, 3600)) {
        echo "<script>jbFlash('Too many signup attempts. Please try again later.', 'error'); window.history.back();</script>";
        exit;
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
        echo "<script>jbFlash('Account created successfully!', 'success'); window.location='login.php';</script>";
    } else {
        // Check for duplicate username or email
        if ($conn->errno == 1062) {
            echo "<script>jbFlash('Username or email already exists.', 'error'); window.history.back();</script>";
        } else {
            // Never echo raw SQL errors to the page
            echo "<script>jbFlash('Could not create account. Please try again.', 'error'); window.history.back();</script>";
        }
    }

    $stmt->close();
}

$conn->close();
?>
