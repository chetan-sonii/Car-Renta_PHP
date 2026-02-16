<?php
session_start();
if(!isset($_SESSION['uid'])){
    header("location:../login.php");
    exit();
}

include("../connect.php");

// Total Bookings
$bookingResult = $conn->query("SELECT COUNT(*) as total FROM bookings");
$totalBooking = $bookingResult->fetch_assoc()['total'];

// Total Users
$userResult = $conn->query("SELECT COUNT(*) as total FROM user");
$totalUsers = $userResult->fetch_assoc()['total'];

// Total Cars (if car table exists)

// Revenue Calculation (₹1000 per booking)
$revenue = $totalBooking * 1000;

// Latest 5 bookings
$latestBookings = $conn->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/kaiadmin.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background:#f4f6f9;
}
.card-stats{
    border-radius:15px;
    transition:0.3s;
}
.card-stats:hover{
    transform:translateY(-5px);
}
.table{
    background:white;
}
</style>
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Welcome, <?php echo $_SESSION['uid']; ?> 👋</h3>
        <a href="../logout.php" class="btn btn-danger">Logout</a>
    </div>

    <!-- Stats Cards -->
    <div class="row">

        <div class="col-md-3">
            <div class="card card-stats shadow text-center p-3">
                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                <h4><?php echo $totalUsers; ?></h4>
                <p>Total Users</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-stats shadow text-center p-3">
                <i class="fas fa-car fa-2x text-success mb-2"></i>
                <h4><?php echo $totalBooking; ?></h4>
                <p>Total Bookings</p>
            </div>
        </div>

        

        <div class="col-md-3">
            <div class="card card-stats shadow text-center p-3">
                <i class="fas fa-rupee-sign fa-2x text-danger mb-2"></i>
                <h4>₹<?php echo $revenue; ?></h4>
                <p>Total Revenue</p>
            </div>
        </div>

    </div>

    <!-- Latest Bookings -->
    <div class="card shadow mt-5">
        <div class="card-header bg-primary text-white">
            Latest 5 Bookings
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Car</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $latestBookings->fetch_assoc()){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['car_name']; ?></td>
                        <td><?php echo $row['starting_city']; ?></td>
                        <td><?php echo $row['end_city']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <a href="view_bookings.php" class="btn btn-success">
                View All Bookings
            </a>
        </div>
    </div>

</div>

</body>
</html>


