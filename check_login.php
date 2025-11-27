<?php
session_start();
require_once 'connect.php';

// เปิดแสดง error สำหรับ debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// รับค่า POST
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบว่าว่างไหม
if (empty($username) || empty($password)) {
    $_SESSION['error'] = "กรุณากรอก Username และ Password ให้ครบ";
    header("Location: login.php");
    exit();
}

// เตรียม SQL ตรวจสอบผู้ใช้
$sql = "SELECT cus_id, username, password, fullname FROM customers WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    $_SESSION['error'] = "SQL Prepare Error: " . mysqli_error($con);
    header("Location: login.php");
    exit();
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// ตรวจสอบผลลัพธ์
if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        // Login สำเร็จ
        $_SESSION['user_id'] = $row['cus_id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['fullname'] = $row['fullname'];

        mysqli_stmt_close($stmt);
        mysqli_close($con);

        header("Location: profile.php"); // หน้าโปรไฟล์หลัง login
        exit();
    } else {
        $_SESSION['error'] = "Username หรือ Password ไม่ถูกต้อง";
    }
} else {
    $_SESSION['error'] = "Username หรือ Password ไม่ถูกต้อง";
}

mysqli_stmt_close($stmt);
mysqli_close($con);

// กลับไปหน้า login พร้อมแสดง error
header("Location: login.php");
exit();
