<?php
session_start();
require_once 'connect.php';

$fullname = $_POST['fullname'] ?? '';
$username = $_POST['username'] ?? '';
$phone = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if(empty($fullname) || empty($username) || empty($password) || empty($password_confirm)){
    $_SESSION['error_register'] = "กรุณากรอกทุกช่องให้ครบ";
    header("Location: register_form.php");
    exit();
}

if($password !== $password_confirm){
    $_SESSION['error_register'] = "รหัสผ่านไม่ตรงกัน";
    header("Location: register_form.php");
    exit();
}

// ตรวจสอบ username ซ้ำ
$sql_check = "SELECT cus_id FROM customers WHERE username=?";
$stmt_check = mysqli_prepare($con, $sql_check);
mysqli_stmt_bind_param($stmt_check, "s", $username);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if(mysqli_stmt_num_rows($stmt_check) > 0){
    $_SESSION['error_register'] = "Username นี้ถูกใช้งานแล้ว";
    header("Location: register_form.php");
    exit();
}

// Hash password
$password_hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert ลง DB
$sql_insert = "INSERT INTO customers (fullname, username, phone, password) VALUES (?, ?, ?, ?)";
$stmt_insert = mysqli_prepare($con, $sql_insert);
mysqli_stmt_bind_param($stmt_insert, "ssss", $fullname, $username, $phone, $password_hashed);

if(mysqli_stmt_execute($stmt_insert)){
    $_SESSION['success_register'] = "สมัครสมาชิกสำเร็จ สามารถล็อกอินได้เลย";
    header("Location: login.php");
    exit();
} else {
    $_SESSION['error_register'] = "เกิดข้อผิดพลาด กรุณาลองใหม่";
    header("Location: register_form.php");
    exit();
}
