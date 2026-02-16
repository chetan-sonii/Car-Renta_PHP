<?php
if (isset($_POST['login'])) {

    session_start();

    // Import database connection
    include("connect.php");

    // Check if connection failed
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Get form data safely
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query
    $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    $count = mysqli_num_rows($result);

    if ($count == 1) {
        $_SESSION['uid'] = $email;
        header("Location: admin/admindashboard.php");
        exit();
    } else {
        echo "Login Failed";
    }

    mysqli_close($conn);
}
?>