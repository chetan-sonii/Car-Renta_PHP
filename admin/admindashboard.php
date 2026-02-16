<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit();
}

include("../connect.php");

// Helper: safe fetch count (handles missing tables)
function safe_count($conn, $table) {
    $res = @$conn->query("SELECT COUNT(*) AS total FROM `$table`");
    if ($res && $row = $res->fetch_assoc()) return (int)$row['total'];
    return 0;
}

// Total Bookings
$totalBooking = safe_count($conn, 'bookings');

// Total Users
$totalUsers = safe_count($conn, 'user');

// Total Cars (maybe table is named 'car' or 'cars' — try both)
$totalCars = 0;
$res = @$conn->query("SELECT COUNT(*) AS total FROM `car`");
if ($res && $row = $res->fetch_assoc()) {
    $totalCars = (int)$row['total'];
} else {
    $res2 = @$conn->query("SELECT COUNT(*) AS total FROM `cars`");
    if ($res2 && $row2 = $res2->fetch_assoc()) $totalCars = (int)$row2['total'];
}

// Revenue: prefer sum of price/amount column if present, otherwise fallback to estimate
$revenue = 0;
$revenueComputed = false;
// Revenue Calculation (₹1000 per booking)
$revenue = $totalBooking * 1000;
$revenueComputed = true;

// fallback

// Latest bookings (limit 10) — safe fetch, ignore query failure
$latestBookings = [];
$q = @$conn->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 10");
if ($q) {
    while ($r = $q->fetch_assoc()) $latestBookings[] = $r;
}

// Latest users (limit 5)
$latestUsers = [];
$q2 = @$conn->query("SELECT id, name, email, created_at FROM `user` ORDER BY id DESC LIMIT 5");
if ($q2) {
    while ($r = $q2->fetch_assoc()) $latestUsers[] = $r;
}

// Bookings per day (last 7 days) for chart
$chartLabels = [];
$chartData = [];
$q3 = @$conn->query("
    SELECT DATE(created_at) as dt, COUNT(*) as cnt
    FROM bookings
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(created_at)
    ORDER BY DATE(created_at) ASC
");
if ($q3) {
    // Build a map for last 7 days to ensure zeros are present
    $map = [];
    $start = new DateTime();
    $start->modify('-6 days');
    for ($i=0;$i<7;$i++){
        $d = $start->format('Y-m-d');
        $map[$d] = 0;
        $start->modify('+1 day');
    }
    while ($r = $q3->fetch_assoc()) {
        $d = $r['dt'];
        if (isset($map[$d])) $map[$d] = (int)$r['cnt'];
    }
    foreach ($map as $d => $c) {
        $chartLabels[] = $d;
        $chartData[] = $c;
    }
} else {
    // If query failed (no table), show last 7 days zeros
    $dt = new DateTime();
    $dt->modify('-6 days');
    for ($i=0;$i<7;$i++){
        $chartLabels[] = $dt->format('Y-m-d');
        $chartData[] = 0;
        $dt->modify('+1 day');
    }
}

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
  --card-radius:12px;
  --accent: #2c5364;
  --accent-2: #0f9b8e;
}
body{background:#f4f6f9;font-family:Inter,Arial,Helvetica,sans-serif;color:#222}
.container { max-width:1100px; }
.header-row { margin:28px 0; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
.card-stats { border-radius:var(--card-radius); transition:transform .18s ease, box-shadow .18s ease; padding:18px; }
.card-stats:hover{ transform:translateY(-6px); box-shadow: 0 14px 40px rgba(20,40,60,.08); }
.stat-icon { font-size:28px; opacity:.92; }
.small-muted { font-size:13px; color:#6b6f76; margin:0; }
.table { background:white; border-radius:10px; overflow:hidden; }
.card .card-header { background: linear-gradient(90deg,var(--accent),var(--accent-2)); color:white; border-radius:8px 8px 0 0; }
.table thead th { background:transparent; color:#333; border-bottom:1px solid #e9eef3; }
.search-input { width:320px; max-width:100%; }
.users-list { background:white; padding:12px; border-radius:12px; box-shadow: 0 8px 20px rgba(10,20,30,.04); }
.legend { font-size:13px; color:#5f6b73; }
.small-card { background:white; border-radius:10px; padding:12px; box-shadow:0 8px 30px rgba(10,20,30,.04); }
@media (max-width:768px){ .header-row { flex-direction:column; align-items:flex-start; } .stats-grid{display:grid; grid-template-columns:repeat(2,1fr); gap:12px;} }
</style>

</head>
<body>

<div class="container mt-4">

    <div class="header-row">
        <div>
            <h3 style="margin:0">Welcome, <?php echo htmlspecialchars($_SESSION['uid']); ?> 👋</h3>
            <p class="small-muted">Admin dashboard • Overview & quick actions</p>
        </div>
        <div style="display:flex;gap:10px;align-items:center">
            <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row stats-grid mb-4">
        <div class="col-md-3">
            <div class="card-stats small-card text-center">
                <div class="stat-icon text-primary"><i class="fas fa-users"></i></div>
                <h4 style="margin:6px 0;"><?php echo (int)$totalUsers; ?></h4>
                <p class="small-muted">Total Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stats small-card text-center">
                <div class="stat-icon text-success"><i class="fas fa-car-side"></i></div>
                <h4 style="margin:6px 0;"><?php echo (int)$totalCars; ?></h4>
                <p class="small-muted">Total Cars</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stats small-card text-center">
                <div class="stat-icon text-info"><i class="fas fa-calendar-check"></i></div>
                <h4 style="margin:6px 0;"><?php echo (int)$totalBooking; ?></h4>
                <p class="small-muted">Total Bookings</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stats small-card text-center">
                <div class="stat-icon text-danger"><i class="fas fa-rupee-sign"></i></div>
                <h4 style="margin:6px 0;">₹<?php echo number_format($revenue, 2); ?></h4>
                <p class="small-muted">Estimated Revenue</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div><strong>Latest Bookings</strong> <span class="legend"> (most recent 10)</span></div>
                    <div class="d-flex align-items-center">
                        <input id="searchBookings" class="form-control form-control-sm search-input" placeholder="Search bookings (name, city, car)...">
                    </div>
                </div>

                <div class="card-body p-0">
                    <div style="overflow:auto">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width:60px">ID</th>
                                    <th>Name</th>
                                    <th>Car</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th style="width:160px">Date</th>
                                </tr>
                            </thead>
                            <tbody id="bookingsTbody">
                                <?php if (empty($latestBookings)): ?>
                                    <tr><td colspan="6" class="text-center small-muted">No bookings found</td></tr>
                                <?php else: foreach ($latestBookings as $row): ?>
                                <tr>
                                    <td><?php echo (int)$row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name'] ?? '—'); ?></td>
                                    <td><?php echo htmlspecialchars($row['car_name'] ?? ($row['car'] ?? '—')); ?></td>
                                    <td><?php echo htmlspecialchars($row['starting_city'] ?? '—'); ?></td>
                                    <td><?php echo htmlspecialchars($row['end_city'] ?? '—'); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at'] ?? ($row['date'] ?? '—')); ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 border-top d-flex justify-content-between align-items-center">
                        <small class="small-muted">Showing latest 10 bookings</small>
                        <a class="btn btn-sm btn-success" href="view_bookings.php">View All Bookings</a>
                    </div>
                </div>
            </div>

            <div class="mt-3 card">
                <div class="card-header"><strong>Bookings (last 7 days)</strong></div>
                <div class="card-body">
                    <canvas id="bookingsChart" height="90"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="users-list mb-3">
                <h6 style="margin:0 0 8px">Recent Users</h6>
                <?php if (empty($latestUsers)): ?>
                    <p class="small-muted">No recent users.</p>
                <?php else: ?>
                    <ul style="list-style:none;padding-left:0;margin:0">
                        <?php foreach ($latestUsers as $u): ?>
                            <li style="padding:10px 0;border-bottom:1px solid #f1f4f6">
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <div>
                                        <strong><?php echo htmlspecialchars($u['name'] ?? '—'); ?></strong><br>
                                        <small class="small-muted"><?php echo htmlspecialchars($u['email'] ?? '—'); ?></small>
                                    </div>
                                    <div style="text-align:right">
                                        <small class="small-muted"><?php echo htmlspecialchars($u['created_at'] ?? '—'); ?></small>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="small-card">
                <h6 style="margin-top:0">Quick Actions</h6>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
                    <a class="btn btn-sm btn-outline-primary" href="addcar.php"><i class="fas fa-plus"></i> Add Car</a>
                    <a class="btn btn-sm btn-outline-primary" href="addbike.php"><i class="fas fa-plus"></i> Add Bike</a>
                    <a class="btn btn-sm btn-outline-secondary" href="view_bookings.php"><i class="fas fa-list"></i> All Bookings</a>
                </div>
                <p class="small-muted" style="margin-top:12px">Tip: add pricing to bookings table (column name 'price' or 'amount') to show true revenue.</p>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Client-side search on latest bookings
document.getElementById('searchBookings').addEventListener('input', function(){
    const v = this.value.trim().toLowerCase();
    Array.from(document.querySelectorAll('#bookingsTbody tr')).forEach(tr=>{
        const text = tr.innerText.toLowerCase();
        tr.style.display = text.includes(v) ? '' : 'none';
    });
});

// Chart: bookings in last 7 days
const chartLabels = <?php echo json_encode($chartLabels); ?>;
const chartData = <?php echo json_encode($chartData); ?>;

const ctx = document.getElementById('bookingsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Bookings',
            data: chartData,
            backgroundColor: 'rgba(44,83,100,0.85)',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { beginAtZero: true, ticks: { precision:0 } }
        }
    }
});
</script>

</body>
</html>

<?php $conn->close(); ?>