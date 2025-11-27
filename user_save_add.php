<?php
session_start();
require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $password = $_POST['password']; // ควรใช้ password_hash($password, PASSWORD_DEFAULT) เพื่อความปลอดภัย
    $phone = $_POST['phone'];

    $sql = "INSERT INTO customers (fullname, username, password, phone) VALUES ('$fullname', '$username', '$password', '$phone')";

    if (mysqli_query($con, $sql)) {
        header("Location: usermanagement.php");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }
}
?>