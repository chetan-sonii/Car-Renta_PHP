<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: ../login.php');
    exit();
}

include 'connect.php'; // adjust path if needed

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: addbike.php');
    exit();
}

$errors = [];

// basic validation
$bike_name  = trim($_POST['bike_name'] ?? '');
$bike_price = trim($_POST['bike_price'] ?? '');

if ($bike_name === '') $errors[] = 'Bike name is required.';
if ($bike_price === '' || !is_numeric($bike_price)) $errors[] = 'Valid bike price is required.';

// file handling
if (!isset($_FILES['bike_img']) || $_FILES['bike_img']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Please upload a bike image.';
}

$filename_on_db = null;
if (empty($errors)) {
    $f = $_FILES['bike_img'];

    if ($f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload error.';
    } else {
        // validate mime and size
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $maxBytes = 2 * 1024 * 1024; // 2MB

        if (!in_array($mime, $allowed, true)) {
            $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        } elseif ($f['size'] > $maxBytes) {
            $errors[] = 'Image exceeds 2MB limit.';
        } else {
            // create uploads folder if needed
            $upload_dir = __DIR__ . '/uploads/bikes/';
            if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
                $errors[] = 'Failed to create upload folder.';
            } else {
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $safeBase = preg_replace('/[^a-z0-9\-_]/i', '_', pathinfo($f['name'], PATHINFO_FILENAME));
                $newName = $safeBase . '_' . time() . '_' . random_int(100, 999) . '.' . $ext;
                $dest = $upload_dir . $newName;

                if (!move_uploaded_file($f['tmp_name'], $dest)) {
                    $errors[] = 'Failed to move uploaded file.';
                } else {
                    // store relative path to use in <img src="">
                    $filename_on_db = 'uploads/bikes/' . $newName;
                }
            }
        }
    }
}

if (!empty($errors)) {
    // simple error response — you can redirect back and show messages instead
    echo '<h3>Errors:</h3><ul>';
    foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul><p><a href="addbike.php">Go back</a></p>';
    exit;
}

// insert into DB (prepared)
$stmt = $conn->prepare("INSERT INTO bike (bike_name, bike_price, bike_img) VALUES (?, ?, ?)");
if (!$stmt) {
    echo 'Prepare failed: ' . htmlspecialchars($conn->error);
    exit;
}
$price_num = (float)$bike_price;
$stmt->bind_param('sds', $bike_name, $price_num, $filename_on_db);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: bike.php?msg=' . urlencode('Bike added.'));
    exit();
} else {
    echo 'Insert error: ' . htmlspecialchars($stmt->error);
    $stmt->close();
    $conn->close();
    exit;
}