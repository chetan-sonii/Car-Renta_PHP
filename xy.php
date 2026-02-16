<?php
// xy.php (user signup handler) - updated: password hashing + prepared statements + duplicate email check
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php'); // adjust as needed
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? ''); // ensure your signup form has password field

$errors = [];
if ($name === '') $errors[] = 'Name required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';

if (!empty($errors)) {
    // simple response — ideally redirect with messages
    echo '<h3>Error</h3><ul>';
    foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul><p><a href="register.php">Go back</a></p>';
    exit;
}

// check duplicate email
$chk = $conn->prepare("SELECT id FROM user WHERE email = ?");
$chk->bind_param('s', $email);
$chk->execute();
$chk->store_result();
if ($chk->num_rows > 0) {
    $chk->close();
    echo 'Email already registered. <a href="login.php">Login</a>';
    exit;
}
$chk->close();

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// insert user
$stmt = $conn->prepare("INSERT INTO user (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
    echo 'Database prepare error: ' . htmlspecialchars($conn->error);
    exit;
}
$stmt->bind_param('sss', $name, $email, $hash);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: login.php');
    exit;
} else {
    echo 'Insert error: ' . htmlspecialchars($stmt->error);
    $stmt->close();
    $conn->close();
    exit;
}