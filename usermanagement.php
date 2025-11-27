<?php
session_start();
require_once 'connect.php'; 

// ตรวจสอบการ Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);

// ดึงข้อมูลลูกค้า เรียงตามชื่อ
$sql = "SELECT * FROM customers ORDER BY fullname ASC"; 
$result = mysqli_query($con, $sql);

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>รายชื่อสมาชิก | Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { 
            font-family: 'Prompt', sans-serif; 
            background-color: #f0f2f5; 
        }
        .navbar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand { font-weight: 600; letter-spacing: 1px; }
        .card-table {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .table thead th {
            background-color: #f8f9fa;
            color: #666;
            font-weight: 600;
            border-bottom: 2px solid #e9ecef;
            padding: 15px;
            vertical-align: middle;
        }
        .table tbody td {
            vertical-align: middle;
            padding: 15px;
        }
        .avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #764ba2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-layers-fill me-2"></i>My App
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"> <a class="nav-link" href="dashboard.php">หน้าหลัก</a> </li>
                <li class="nav-item"> <a class="nav-link" href="profile.php">โปรไฟล์</a> </li>
                <li class="nav-item"> <a class="nav-link active" href="usermanagement.php">รายชื่อสมาชิก</a> </li>
                <li class="nav-item"> <a class="nav-link" href="settings.php">ตั้งค่า</a> </li>
            </ul>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 d-none d-lg-block">Admin: <?php echo $username; ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm px-3 rounded-pill">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold text-secondary">
                <i class="bi bi-people-fill me-2"></i>รายชื่อสมาชิกทั้งหมด
            </h3>
            <p class="text-muted mb-0">จัดการข้อมูลสมาชิกและตำแหน่งงาน</p>
        </div>
        <a href="user_form_add.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> เพิ่มสมาชิกใหม่
        </a>
    </div>

    <div class="card card-table bg-white">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>ตำแหน่ง</th> <th>Username</th>
                        <th>เบอร์โทร</th>
                        <th class="text-center" style="width: 150px;">การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        $i = 1; 
                        while($row = mysqli_fetch_assoc($result)) { 
                            // ดึงค่าและป้องกัน Error
                            $id = $row['cus_id']; // ใช้ cus_id ตาม DB จริง
                            $phone = !empty($row['phone']) ? $row['phone'] : '-';
                            // เช็คว่ามี key 'position' หรือไม่ (กัน Error ถ้ายลืมเพิ่มใน DB)
                            $position = isset($row['position']) && !empty($row['position']) ? $row['position'] : '-';
                    ?>
                    <tr>
                        <td class="ps-4 text-muted"><?php echo $i++; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm">
                                    <?php echo mb_substr($row['fullname'], 0, 1); ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['fullname']); ?></div>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            <?php if($position != '-'): ?>
                                <span class="badge bg-info bg-opacity-10 text-primary border border-info px-2">
                                    <?php echo htmlspecialchars($position); ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                @<?php echo htmlspecialchars($row['username']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($phone); ?></td>
                        
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="user_form_edit.php?id=<?php echo $id; ?>" class="btn btn-warning btn-sm text-white" title="แก้ไข">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="user_delete.php?id=<?php echo $id; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   title="ลบ"
                                   onclick="return confirm('ยืนยันการลบคุณ <?php echo htmlspecialchars($row['fullname']); ?> ?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>

                    </tr>
                    <?php 
                        } 
                    } else {
                        echo '<tr><td colspan="6" class="text-center py-5 text-muted">ยังไม่มีข้อมูลสมาชิกในระบบ</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>