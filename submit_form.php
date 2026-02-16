<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "rental";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $scity = $_POST['scity'];
    $ecity = $_POST['ecity'];
    $carname = $_POST['car_name'];

    // Insert query
    $sql = "INSERT INTO bookings (name, email, phone, starting_city, end_city, car_name)
            VALUES ('$name', '$email', '$phone', '$scity', '$ecity', '$carname')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Booking Successful ✅</h2>";
        echo "<a href='car.html'>Visit More Cars 🚗</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
