<?php
session_start();
require_once 'connect.php';

// ตรวจสอบสิทธิ์ (ป้องกันการเข้าถึงไฟล์โดยตรง)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่าเป็น Method POST เท่านั้น
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // รับค่าจากฟอร์ม และป้องกัน SQL Injection เบื้องต้น
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
    $position = mysqli_real_escape_string($con, $_POST['position']); // รับค่าตำแหน่ง
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // สร้างคำสั่ง SQL Update
    if (!empty($password)) {
        // กรณี 1: มีการกรอกรหัสผ่านใหม่มา -> ให้อัปเดต password ด้วย
        $sql = "UPDATE customers SET 
                fullname = '$fullname', 
                position = '$position', 
                phone = '$phone', 
                password = '$password' 
                WHERE cus_id = '$id'";
    } else {
        // กรณี 2: ไม่ได้กรอกรหัสผ่านใหม่ (ช่องว่าง) -> อัปเดตเฉพาะข้อมูลอื่น (ไม่แตะต้อง password เดิม)
        $sql = "UPDATE customers SET 
                fullname = '$fullname', 
                position = '$position', 
                phone = '$phone' 
                WHERE cus_id = '$id'";
    }

    // รันคำสั่ง SQL
    if (mysqli_query($con, $sql)) {
        // บันทึกสำเร็จ -> แจ้งเตือนและกลับไปหน้าจัดการ
        echo "<script>
                alert('บันทึกการแก้ไขข้อมูลเรียบร้อยแล้ว'); 
                window.location = 'usermanagement.php';
              </script>";
    } else {
        // บันทึกไม่สำเร็จ
        echo "Error updating record: " . mysqli_error($con);
        echo "<br><br><a href='usermanagement.php'>กลับหน้าหลัก</a>";
    }

} else {
    // ถ้าใครพยายามเข้าไฟล์นี้โดยไม่ผ่านฟอร์ม ให้ดีดกลับหน้าหลัก
    header("Location: usermanagement.php");
    exit();
}
?>