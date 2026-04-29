<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "umak_hsu"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query database
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        header("Location: homepage.html");
        exit();
    } else {
        // Store error to display above form
        $error = "Invalid username or password.";
    }
}

$conn->close();
?>