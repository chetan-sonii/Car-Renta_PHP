<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // You should hash the password securely before saving it to the database

    // Hash the password (example using bcrypt - recommended for secure password hashing)
   

    // Prepare and execute SQL to insert admin data into the database
    $sql = "INSERT INTO user (name,email,password) VALUES ('$name','$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo " signed up successfully";
        // Redirect to the admin login page after successful signup
        header("Location: login.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
