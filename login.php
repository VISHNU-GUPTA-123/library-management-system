<?php
session_start();
include 'db.php';

$user = $_POST['user_id'];
$pass = $_POST['password'];
$role = $_POST['role'];

$result = $conn->query("SELECT * FROM users 
WHERE user_id='$user' AND password='$pass' AND role='$role'");

if ($result->num_rows > 0) {
    if ($role == "admin") {
        header("Location: admin-home.html");
    } else {
        header("Location: home.html");
    }
} else {
    echo "Invalid Login";
}
?>