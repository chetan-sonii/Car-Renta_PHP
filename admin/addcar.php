<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: ../login.php');
    exit();
}

include 'connect.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_name = trim($_POST['car_name'] ?? '');
    $car_price = trim($_POST['car_price'] ?? '');

    if ($car_name === '') $errors[] = 'Car name is required.';
    if ($car_price === '' || !is_numeric($car_price)) $errors[] = 'Valid car price is required.';

    $upload_dir = __DIR__ . '/uploads/cars/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $filename_on_db = null;
    if (!empty($_FILES['car_img']['name'])) {
        $f = $_FILES['car_img'];
        $allowed = ['image/jpeg','image/png','image/webp'];
        $maxBytes = 4 * 1024 * 1024; // 4MB for car images

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif (!in_array(mime_content_type($f['tmp_name']), $allowed, true)) {
            $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        } elseif ($f['size'] > $maxBytes) {
            $errors[] = 'Image exceeds 4MB limit.';
        } else {
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $safeName = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($f['name'], PATHINFO_FILENAME));
            $newName = $safeName . '_' . time() . '_' . rand(100,999) . '.' . $ext;
            $dest = $upload_dir . $newName;
            if (!move_uploaded_file($f['tmp_name'], $dest)) {
                $errors[] = 'Failed to move uploaded file.';
            } else {
                $filename_on_db = 'uploads/cars/' . $newName;
            }
        }
    } else {
        $errors[] = 'Please upload a car image.';
    }

    if (empty($errors)) {
        $price_num = (float)$car_price;
        $stmt = $conn->prepare("INSERT INTO car (car_name, car_price, car_img) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $car_name, $price_num, $filename_on_db);
        if ($stmt->execute()) {
            header("Location: car_list.php?msg=" . urlencode('Car added.'));
            exit();
        } else {
            $errors[] = 'Database error: ' . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add Car</title>
<style>
  /* reuse styles from addbike for visual consistency */
  :root{--accent:#2c5364;--muted:#6b7280}
  body{font-family:Inter,Arial;background:linear-gradient(135deg,#0f2027,#2c5364);margin:0;padding:30px;color:#222}
  .wrap{max-width:720px;margin:0 auto;background:#fff;border-radius:12px;padding:22px;box-shadow:0 12px 40px rgba(2,6,23,.45)}
  h1{margin:0 0 12px}
  label{display:block;margin-bottom:6px;color:var(--muted);font-weight:600}
  input[type="text"], input[type="number"], input[type="file"]{width:100%;padding:10px;border-radius:8px;border:1px solid #e5e7eb}
  .actions{display:flex;gap:10px;margin-top:14px}
  .btn{background:var(--accent);color:#fff;padding:10px 14px;border-radius:8px;border:none;cursor:pointer}
  .preview{max-width:180px;margin-top:8px;border-radius:8px}
  .notice{padding:10px;border-radius:8px;margin-bottom:12px}
  .error{background:#ffe5e5;color:#8b1a1a}
</style>
</head>
<body>
<div class="wrap">
  <h1>Add New Car</h1>

  <?php if (!empty($errors)): ?>
    <div class="notice error"><?= htmlspecialchars(implode('<br>', $errors)) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <label for="car_name">Car Name</label>
    <input id="car_name" name="car_name" type="text" required value="<?= isset($car_name) ? htmlspecialchars($car_name) : '' ?>">

    <label for="car_price" style="margin-top:10px">Price (₹)</label>
    <input id="car_price" name="car_price" type="number" step="0.01" min="0" required value="<?= isset($car_price) ? htmlspecialchars($car_price) : '' ?>">

    <label for="car_img" style="margin-top:10px">Car Image</label>
    <input id="car_img" name="car_img" type="file" accept="image/*" required>
    <img id="imgPreview" class="preview" style="display:none" alt="preview">

    <div class="actions">
      <button class="btn" type="submit">Add Car</button>
      <a class="btn" href="car_list.php" style="text-decoration:none;display:inline-block">Back to list</a>
    </div>
  </form>
</div>

<script>
document.getElementById('car_img').addEventListener('change', function(e){
  const file = e.target.files[0]; if(!file) return;
  const img = document.getElementById('imgPreview'); img.src = URL.createObjectURL(file); img.style.display = 'block';
});
</script>
</body>
</html>