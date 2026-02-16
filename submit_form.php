<?php
// submit_form.php
// Insert booking into bookings table safely and redirect back with status.
// Make sure connect.php sets up $conn (mysqli)

include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: book.php');
    exit;
}

// collect + sanitize
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$starting_city = trim($_POST['scity'] ?? '');
$end_city = trim($_POST['ecity'] ?? '');
$car_name = trim($_POST['car_name'] ?? '');
$message = trim($_POST['message'] ?? '');

// basic validation
$errors = [];
if ($name === '') $errors[] = 'Name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if ($phone === '') $errors[] = 'Phone is required.';
if ($starting_city === '') $errors[] = 'Starting city is required.';
if ($end_city === '') $errors[] = 'Destination city is required.';
if ($car_name === '') $errors[] = 'Please choose a car.';

if (!empty($errors)) {
    // redirect back with first error (simple approach)
    $err = urlencode($errors[0]);
    header("Location: book.php?error={$err}");
    exit;
}

// prepared insert
$stmt = $conn->prepare("INSERT INTO bookings (name, email, phone, starting_city, end_city, car_name, message, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
if (!$stmt) {
    header('Location: book.php?error=' . urlencode('Database error (prepare).'));
    exit;
}
$stmt->bind_param('sssssss', $name, $email, $phone, $starting_city, $end_city, $car_name, $message);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: book.php?success=1');
    exit;
} else {
    $stmt->close();
    $conn->close();
    header('Location: book.php?error=' . urlencode('Database error (insert).'));
    exit;
}