<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$fullname = isset($_SESSION['fullname']) ? htmlspecialchars($_SESSION['fullname']) : 'Guest';
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'N/A';
$page_title = 'หน้าโปรไฟล์';
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f0f2f5;
        }

        /* Navbar Customization */
        .navbar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Profile Card */
        .card-profile {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            background: white;
        }

        .profile-header {
            background-color: #667eea;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .avatar-container {
            margin-top: -50px;
            text-align: center;
        }

        .avatar-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
            background-color: #ddd;
        }

        .data-label {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .data-value {
            font-size: 1.1rem;
            font-weight: 500;
            color: #333;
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
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">หน้าหลัก</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">โปรไฟล์</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="usermanagement.php">จัดการผู้ใช้</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">ตั้งค่า</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3 d-none d-lg-block">ยินดีต้อนรับ, <?php echo $username; ?></span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm px-3 rounded-pill">ออกจากระบบ</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="card card-profile animate__animated animate__fadeInUp">
                    <div class="profile-header"></div>

                    <div class="card-body pt-0">
                        <div class="avatar-container mb-3">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($fullname); ?>&background=random&size=128" alt="Profile" class="avatar-img shadow-sm">
                        </div>

                        <div class="text-center mb-4">
                            <h4 class="mb-0"><?php echo $fullname; ?></h4>
                            <span class="badge bg-light text-primary mt-1">User Member</span>
                        </div>

                        <hr class="my-4">

                        <div class="px-3">
                            <div class="row mb-3">
                                <div class="col-sm-4 d-flex align-items-center">
                                    <i class="bi bi-person-badge text-primary fs-4 me-3"></i>
                                    <p class="data-label">Username</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="data-value"><?php echo $username; ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 d-flex align-items-center">
                                    <i class="bi bi-card-text text-primary fs-4 me-3"></i>
                                    <p class="data-label">ชื่อ-นามสกุล</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="data-value"><?php echo $fullname; ?></p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 d-flex align-items-center">
                                    <i class="bi bi-shield-check text-primary fs-4 me-3"></i>
                                    <p class="data-label">สถานะ</p>
                                </div>
                                <div class="col-sm-8">
                                    <span class="text-success fw-bold"><i class="bi bi-dot"></i> ใช้งานปกติ</span>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <a href="logout.php" class="btn btn-outline-danger rounded-pill">
                                <i class="bi bi-box-arrow-right me-2"></i>ออกจากระบบ
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>