<?php
session_start();
include 'includes/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- PHẦN LOGIC PHP: Lấy thống kê dữ liệu ---
// 1. Đếm số lượng đề thi
$sql_exams = "SELECT COUNT(*) as total FROM exams";
$result_exams = $conn->query($sql_exams);
$total_exams = $result_exams->fetch_assoc()['total'];

// 2. Đếm số lượng lớp học
$sql_classes = "SELECT COUNT(*) as total FROM classes";
$result_classes = $conn->query($sql_classes);
$total_classes = $result_classes->fetch_assoc()['total'];

// 3. Đếm số lượng học sinh (Giả sử đếm tất cả user là student)
$sql_students = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";
$result_students = $conn->query($sql_students);
$total_students = $result_students->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Azota System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php 
        $page = 'home'; // Khai báo đây là trang Home để sidebar biết mà tô màu
        include 'includes/sidebar.php'; 
        ?>
        <div class="main-content">
            <div class="header">
                <h2>Tổng quan hệ thống</h2>
                <div class="user-info">
                    <button class="btn-primary"><i class="fa-solid fa-gem"></i> Nâng VIP</button>
                    <i class="fa-regular fa-bell notification"></i>
                    <div class="profile">
                        <img src="images/<?php echo $_SESSION['avatar']; ?>" alt="Avatar">
                        <div class="text">
                            <span class="name"><?php echo $_SESSION['fullname']; ?></span>
                            <a href="logout.php" class="logout-link">
                                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <div class="icon-box blue"><i class="fa-regular fa-file-lines"></i></div>
                    <h3>Đề thi</h3>
                    <p class="stat-number"><?php echo $total_exams; ?> đề</p>
                </div>

                <div class="card">
                    <div class="icon-box green"><i class="fa-solid fa-layer-group"></i></div>
                    <h3>Lớp học</h3>
                    <p class="stat-number"><?php echo $total_classes; ?> lớp</p>
                </div>

                <div class="card">
                    <div class="icon-box orange"><i class="fa-solid fa-users"></i></div>
                    <h3>Học sinh</h3>
                    <p class="stat-number"><?php echo $total_students; ?> em</p>
                </div>

                <div class="card">
                    <div class="icon-box purple"><i class="fa-solid fa-building-columns"></i></div>
                    <h3>Ngân hàng câu hỏi</h3>
                    <p class="stat-desc">Quản lý câu hỏi</p>
                </div>

                <div class="card">
                    <div class="icon-box red"><i class="fa-solid fa-book-open"></i></div>
                    <h3>Kho nội dung</h3>
                    <p class="stat-desc">Tài liệu chung</p>
                </div>
            </div>
            
            <div class="footer-banner">
                <i class="fa-solid fa-school"></i> Hệ thống thi trắc nghiệm trực tuyến
            </div>
        </div>
    </div>
</body>
</html>