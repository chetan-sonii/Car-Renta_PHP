<?php
session_start();
if (!isset($_SESSION['uid'])) {
    header("location:../login.php");
    exit();
}

include("../connect.php");

// Delete Booking Safely
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_bookings.php");
    exit();
}

$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
        }

        .wrapper {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow-x: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .search-box {
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 250px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #2c5364;
            color: white;
            padding: 12px;
        }

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr {
            transition: 0.3s;
        }

        tr:hover {
            background: #f4f8fb;
        }

        .delete-btn {
            background: #e63946;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #c1121f;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #2c5364;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #1b3947;
        }

        .fade-out {
            opacity: 0;
            transform: scale(0.95);
            transition: 0.4s ease;
        }
    </style>
</head>

<body>

<div class="wrapper">

    <h2>Booking Management Panel</h2>

    <div class="card">

        <div class="top-bar">
            <input type="text" id="searchInput" class="search-box" placeholder="Search bookings...">
        </div>

        <table id="bookingTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Car</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['starting_city']); ?></td>
                    <td><?php echo htmlspecialchars($row['end_city']); ?></td>
                    <td><?php echo htmlspecialchars($row['car_name']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a class="delete-btn" href="?delete=<?php echo $row['id']; ?>" 
                           onclick="return confirmDelete(this)">
                           Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <a class="back-btn" href="admindashboard.php">Back to Dashboard</a>

    </div>
</div>

<script>
// Search filter
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#bookingTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
});

// Smooth delete animation
function confirmDelete(link) {
    if(confirm("Are you sure you want to delete this booking?")) {
        const row = link.closest("tr");
        row.classList.add("fade-out");
        setTimeout(() => {
            window.location = link.href;
        }, 300);
        return false;
    }
    return false;
}
</script>

</body>
</html>

<?php $conn->close(); ?>