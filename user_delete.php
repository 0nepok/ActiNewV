<?php
session_start();
require_once 'connect.php';

// ตรวจสอบสิทธิ์ Admin (ถ้ามี)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    
    $sql = "DELETE FROM customers WHERE cus_id = '$id'"; // ตรวจสอบชื่อตารางให้ตรง (customers หรือ user)
    
    if (mysqli_query($con, $sql)) {
        echo "<script>alert('ลบข้อมูลสำเร็จ'); window.location='usermanagement.php';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    header("Location: usermanagement.php");
}
?>