<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "025cn";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
