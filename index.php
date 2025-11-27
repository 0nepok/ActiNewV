<?php
session_start();


if (empty($_SESSION['username']) || !isset($_SESSION['status']) || $_SESSION['status'] !== "admin") {
    header("Location: login.php");
    exit();
}
?>
