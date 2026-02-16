<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: ../login.php');
    exit();
}

include 'connect.php';

// Delete (safe)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM bike WHERE bike_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: bike.php?msg=" . urlencode('Deleted.'));
    exit();
}

// Fetch
$res = $conn->query("SELECT * FROM bike ORDER BY bike_id DESC");
$msg = $_GET['msg'] ?? '';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bike Inventory</title>
<style>
  :root{--accent:#2c5364;--muted:#6b7280}
  body{font-family:Inter,Arial;background:linear-gradient(135deg,#0f2027,#2c5364);margin:0;padding:28px;color:#fff}
  .wrap{max-width:1100px;margin:0 auto}
  .bar{display:flex;gap:12px;align-items:center;margin-bottom:18px}
  .search{flex:1;padding:10px;border-radius:8px;border:0;min-width:180px}
  .btn{padding:10px 12px;border-radius:8px;border:none;background:var(--accent);color:#fff;text-decoration:none}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
  .card{background:#fff;color:#111;border-radius:10px;padding:12px;box-shadow:0 6px 20px rgba(2,6,23,.2)}
  .card img{width:100%;height:140px;object-fit:cover;border-radius:8px}
  .meta{display:flex;justify-content:space-between;align-items:center;margin-top:8px}
  .meta .price{font-weight:700;color:var(--accent)}
  .actions{margin-top:10px;display:flex;gap:8px}
  .danger{background:#e11d2d;color:#fff;padding:8px 10px;border-radius:8px;text-decoration:none;border:none;cursor:pointer}
  .muted{color:#6b7280;font-size:13px}
  .msg{background:#e6ffef;color:#0b6b2f;padding:8px;border-radius:8px;margin-bottom:12px}
  @media (max-width:700px){body{padding:16px}}
</style>
</head>
<body>
<div class="wrap">
  <div class="bar">
    <input id="q" class="search" placeholder="Search bikes by name or price..." />
    <a href="addbike.php" class="btn">+ Add Bike</a>
    <a href="addcar.php" class="btn">+ Add Car</a>
  </div>

  <?php if ($msg): ?><div class="msg"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <div class="grid" id="grid">
    <?php while ($row = $res->fetch_assoc()): ?>
      <div class="card" data-name="<?= htmlspecialchars(strtolower($row['bike_name'])) ?>" data-price="<?= htmlspecialchars($row['bike_price']) ?>">
        <?php if (!empty($row['bike_img']) && file_exists(__DIR__ . '/' . $row['bike_img'])): ?>
          <img src="<?= htmlspecialchars($row['bike_img']) ?>" alt="<?= htmlspecialchars($row['bike_name']) ?>">
        <?php else: ?>
          <img src="https://via.placeholder.com/400x300?text=No+Image" alt="no image">
        <?php endif; ?>

        <h3 style="margin:8px 0 4px"><?= htmlspecialchars($row['bike_name']) ?></h3>
        <div class="meta">
          <div class="muted">ID: <?= (int)$row['bike_id'] ?></div>
          <div class="price">₹<?= number_format($row['bike_price'],2) ?></div>
        </div>

        <div class="actions">
          <a class="btn" href="edit_bike.php?id=<?= (int)$row['bike_id'] ?>">Edit</a>
          <a class="danger" href="?delete=<?= (int)$row['bike_id'] ?>" onclick="return confirm('Delete this bike?')">Delete</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script>
const q = document.getElementById('q');
const grid = document.getElementById('grid');
q.addEventListener('input', function() {
  const v = this.value.trim().toLowerCase();
  Array.from(grid.children).forEach(card => {
    const name = card.dataset.name || '';
    const price = card.dataset.price || '';
    const match = name.includes(v) || price.includes(v);
    card.style.display = match ? '' : 'none';
  });
});
</script>
</body>
</html>

<?php $conn->close(); ?>