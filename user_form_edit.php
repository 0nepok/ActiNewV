<?php
session_start();
require_once 'connect.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่ามี ID ส่งมาหรือไม่
if (!isset($_GET['id'])) {
    header("Location: usermanagement.php");
    exit();
}

$id = mysqli_real_escape_string($con, $_GET['id']);

// [สำคัญ] ใช้ cus_id ในการค้นหา
$sql = "SELECT * FROM customers WHERE cus_id = '$id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

// ถ้าไม่เจอข้อมูลให้เด้งกลับ
if (!$row) {
    echo "<script>alert('ไม่พบข้อมูลสมาชิก'); window.location='usermanagement.php';</script>";
    exit();
}

// เช็คค่า position เพื่อป้องกัน Error กรณีใน DB ยังว่างอยู่
$position_val = isset($row['position']) ? $row['position'] : '';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>แก้ไขข้อมูลสมาชิก</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Prompt', sans-serif; background-color: #f8f9fa; }
        .card-form { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 15px; }
        .card-header { background-color: #ffc107; color: #000; font-weight: bold; border-radius: 15px 15px 0 0 !important; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-form">
                <div class="card-header py-3">
                    <i class="bi bi-pencil-square me-2"></i>แก้ไขข้อมูลสมาชิก
                </div>
                <div class="card-body p-4">
                    
                    <form action="user_save_update.php" method="POST">
                        
                        <input type="hidden" name="id" value="<?php echo $row['cus_id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">ชื่อ-นามสกุล</label>
                            <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($row['fullname']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ตำแหน่ง</label>
                            <input type="text" name="position" class="form-control" 
                                   value="<?php echo htmlspecialchars($position_val); ?>" 
                                   placeholder="เช่น Manager, HR, IT Support">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($row['phone']); ?>">
                        </div>

                        <hr class="my-4 text-muted">

                        <div class="mb-3">
                            <label class="form-label text-muted">Username (แก้ไขไม่ได้)</label>
                            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($row['username']); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านใหม่ <small class="text-muted">(เว้นว่างไว้ถ้าไม่ต้องการเปลี่ยน)</small></label>
                            <input type="password" name="password" class="form-control" placeholder="กรอกเฉพาะเมื่อต้องการเปลี่ยนรหัสผ่าน">
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">บันทึกการเปลี่ยนแปลง</button>
                            <a href="usermanagement.php" class="btn btn-outline-secondary">ยกเลิก</a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>