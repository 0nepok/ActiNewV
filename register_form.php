<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            background-color: rgba(255, 255, 255, 0.95);
        }
        .btn-primary {
            background-color: #764ba2;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #5a3780;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #764ba2;
        }
        .form-floating label {
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7 col-sm-10">
            <div class="card p-4 p-md-5">
                <div class="card-body">
                    
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary" style="color: #764ba2 !important;">สร้างบัญชีใหม่</h2>
                        <p class="text-muted">กรอกข้อมูลเพื่อเริ่มต้นใช้งาน</p>
                    </div>

                    <?php if(isset($_SESSION['error_register'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <?php echo $_SESSION['error_register']; unset($_SESSION['error_register']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="register_save.php" method="POST">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="ชื่อ-นามสกุล" required>
                            <label for="fullname"><i class="bi bi-person-fill me-1"></i> ชื่อ-นามสกุล</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                            <label for="username"><i class="bi bi-person-badge-fill me-1"></i> Username</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="เบอร์โทรศัพท์">
                            <label for="phone"><i class="bi bi-telephone-fill me-1"></i> เบอร์โทรศัพท์</label>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required>
                                    <label for="password"><i class="bi bi-lock-fill me-1"></i> รหัสผ่าน</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="confirm_password" name="password_confirm" placeholder="ยืนยันรหัสผ่าน" required>
                                    <label for="confirm_password"><i class="bi bi-check-circle-fill me-1"></i> ยืนยัน</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus-fill me-2"></i> สมัครสมาชิก
                            </button>
                        </div>

                        <p class="text-center mt-4 text-muted">
                            มีบัญชีอยู่แล้ว? <a href="login.php" class="text-decoration-none fw-bold" style="color: #764ba2;">เข้าสู่ระบบ</a>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>