<?php
require_once __DIR__ . '/db.php';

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
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    // Usernames: letters, numbers, dot, underscore only, 3-30 chars
    if (!preg_match('/^[A-Za-z0-9._]{3,30}$/', $username)) {
        echo "<script>alert('Username must be 3-30 characters (letters, numbers, dot or underscore only).'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
        exit;
    }

    if (mb_strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters.'); window.history.back();</script>";
        exit;
    }

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.'); window.history.back();</script>";
        exit;
    }

    // Hash password (secure)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $sql = "INSERT INTO users (name, username, password, privilege, email)
            VALUES (?, ?, ?, 'user', ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $username, $hashedPassword, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Account created successfully!'); window.location='login.php';</script>";
    } else {
        // Check for duplicate username or email
        if ($conn->errno == 1062) {
            echo "<script>alert('Username or email already exists.'); window.history.back();</script>";
        } else {
            // Never echo raw SQL errors to the page
            echo "<script>alert('Could not create account. Please try again.'); window.history.back();</script>";
        }
    }

    $stmt->close();
}

$conn->close();
?>
