<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: ../login.php'); // adjust path if needed
    exit();
}

include 'connect.php'; // adjust path if connect.php is elsewhere

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bike_name = trim($_POST['bike_name'] ?? '');
    $bike_price = trim($_POST['bike_price'] ?? '');

    if ($bike_name === '') $errors[] = 'Bike name is required.';
    if ($bike_price === '' || !is_numeric($bike_price)) $errors[] = 'Valid bike price is required.';

    // handle file
    $upload_dir = __DIR__ . '/uploads/bikes/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

    $filename_on_db = null;
    if (!empty($_FILES['bike_img']['name'])) {
        $f = $_FILES['bike_img'];
        $allowed = ['image/jpeg','image/png','image/webp'];
        $maxBytes = 2 * 1024 * 1024; // 2MB

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Image upload failed.';
        } elseif (!in_array(mime_content_type($f['tmp_name']), $allowed, true)) {
            $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        } elseif ($f['size'] > $maxBytes) {
            $errors[] = 'Image exceeds 2MB limit.';
        } else {
            $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
            $safeName = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($f['name'], PATHINFO_FILENAME));
            $newName = $safeName . '_' . time() . '_' . rand(100,999) . '.' . $ext;
            $dest = $upload_dir . $newName;
            if (!move_uploaded_file($f['tmp_name'], $dest)) {
                $errors[] = 'Failed to move uploaded file.';
            } else {
                $filename_on_db = 'uploads/bikes/' . $newName; // relative path for src
            }
        }
    } else {
        $errors[] = 'Please upload a bike image.';
    }

    if (empty($errors)) {
        $price_num = (float)$bike_price;
        $stmt = $conn->prepare("INSERT INTO bike (bike_name, bike_price, bike_img) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $bike_name, $price_num, $filename_on_db);
        if ($stmt->execute()) {
            $success = 'Bike added successfully.';
            header("Location: bike.php?msg=" . urlencode($success));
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
<title>Add Bike</title>
<style>
  :root{--accent:#2c5364;--accent-2:#0f9b8e;--muted:#7a7a7a}
  body{font-family:Inter,system-ui,Arial; background:linear-gradient(135deg,#0f2027,#2c5364); color:#222; margin:0; padding:30px}
  .wrap{max-width:720px;margin:0 auto;background:#fff;border-radius:12px;padding:22px;box-shadow:0 12px 40px rgba(2,6,23,.45)}
  h1{margin:0 0 12px;font-size:20px}
  .row{display:flex;gap:12px;flex-wrap:wrap}
  label{font-weight:600;font-size:13px;color:var(--muted);display:block;margin-bottom:6px}
  input[type="text"], input[type="number"], input[type="file"]{width:100%;padding:10px;border:1px solid #e5e7eb;border-radius:8px}
  .col{flex:1 1 200px;min-width:180px}
  .actions{display:flex;gap:10px;align-items:center;margin-top:14px}
  .btn{background:var(--accent);color:white;border:none;padding:10px 14px;border-radius:8px;cursor:pointer}
  .btn.secondary{background:#6b7280}
  .notice{padding:10px;border-radius:8px;margin-bottom:12px}
  .error{background:#ffe5e5;color:#8b1a1a}
  .success{background:#e6ffef;color:#0b6b2f}
  .preview{max-width:180px;border-radius:8px;margin-top:8px;box-shadow:0 6px 20px rgba(2,6,23,.08)}
  @media (max-width:600px){.row{flex-direction:column}}
</style>
</head>
<body>
<div class="wrap">
  <h1>Add New Bike</h1>

  <?php if (!empty($errors)): ?>
    <div class="notice error"><?= htmlspecialchars(implode(' <br> ', $errors)) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="notice success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" novalidate>
    <div class="row">
      <div class="col">
        <label for="bike_name">Bike Name</label>
        <input id="bike_name" name="bike_name" type="text" required value="<?= isset($bike_name) ? htmlspecialchars($bike_name) : '' ?>">
      </div>

      <div class="col">
        <label for="bike_price">Price (₹)</label>
        <input id="bike_price" name="bike_price" type="number" step="0.01" min="0" required value="<?= isset($bike_price) ? htmlspecialchars($bike_price) : '' ?>">
      </div>
    </div>

    <div style="margin-top:12px">
      <label for="bike_img">Bike Image</label>
      <input id="bike_img" name="bike_img" type="file" accept="image/*" required>
      <img id="imgPreview" class="preview" style="display:none" alt="preview">
    </div>

    <div class="actions">
      <button class="btn" type="submit">Add Bike</button>
      <a class="btn secondary" href="bike.php" style="text-decoration:none;display:inline-block">Back to list</a>
    </div>
  </form>
</div>

<script>
document.getElementById('bike_img').addEventListener('change', function(e){
  const f = e.target.files[0];
  if(!f) return;
  const url = URL.createObjectURL(f);
  const img = document.getElementById('imgPreview');
  img.src = url;
  img.style.display = 'block';
});
</script>
</body>
</html>