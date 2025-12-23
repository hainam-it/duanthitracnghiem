<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. Lấy số liệu thống kê
$total_exams = $conn->query("SELECT COUNT(*) as total FROM exams")->fetch_assoc()['total'];
$total_classes = $conn->query("SELECT COUNT(*) as total FROM classes")->fetch_assoc()['total'];
$total_students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'student'")->fetch_assoc()['total'];
$total_questions = $conn->query("SELECT COUNT(*) as total FROM questions")->fetch_assoc()['total'];

// 2. Lấy 5 đề thi mới nhất để hiển thị ở "Hoạt động gần đây"
$recent_exams = $conn->query("SELECT * FROM exams ORDER BY created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hệ thống thi trắc nghiệm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container">
        <?php $page = 'home'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="header">
                <div class="welcome-text">
                    <h2>Tổng quan hệ thống</h2>
                    <p>Chào mừng quay trở lại, <b><?php echo $_SESSION['fullname']; ?></b>!</p>
                </div>
                
                <div class="user-info">
                    <button class="btn-vip"><i class="fa-solid fa-crown"></i> Nâng VIP</button>
                    <div class="notification">
                        <i class="fa-regular fa-bell"></i>
                        <span class="badge-dot"></span>
                    </div>
                    <div class="profile">
                        <img src="images/<?php echo $_SESSION['avatar']; ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo $_SESSION['fullname']; ?>&background=random'" alt="Avatar">
                        <div class="text">
                            <span class="name"><?php echo $_SESSION['fullname']; ?></span>
                            <span style="font-size: 12px; color: #888;">
                                <?php echo ($_SESSION['role'] == 'teacher') ? 'Giáo viên' : (($_SESSION['role'] == 'admin') ? 'Admin' : 'Học sinh'); ?>
                            </span>
                        </div>

                        <div class="dropdown-menu">
                            <ul>
                                <li><a href="profile.php"><i class="fa-regular fa-user"></i> Tài khoản</a></li>
                                <li><a href="#"><i class="fa-regular fa-gem"></i> Nâng cấp VIP</a></li>

                                <?php if($_SESSION['role'] == 'teacher'): ?>
                                    <li><a href="#"><i class="fa-solid fa-arrow-right-arrow-left"></i> Vào màn học sinh</a></li>
                                    <li><a href="#"><i class="fa-solid fa-shield-halved"></i> Bỏ quyền giáo viên</a></li>
                                <?php endif; ?>
                                
                                <li>
                                    <a href="javascript:void(0)" id="darkModeBtn" onclick="toggleDarkMode()">
                                        <i class="fa-regular fa-moon"></i> <span>Chế độ tối</span>
                                    </a>
                                </li>
                                <li><a href="index.php"><i class="fa-solid fa-rotate"></i> Refresh</a></li>
                                
                                <li class="dropdown-divider"></li> <li><a href="#"><i class="fa-solid fa-qrcode"></i> QR đăng nhập</a></li>
                                <li><a href="logout.php" style="color: #d63031;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card stat-card">
                    <div class="icon-box blue"><i class="fa-regular fa-file-lines"></i></div>
                    <div class="info">
                        <h3>Đề thi</h3>
                        <p class="number"><?php echo $total_exams; ?> đề</p>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="icon-box green"><i class="fa-solid fa-layer-group"></i></div>
                    <div class="info">
                        <h3>Lớp học</h3>
                        <p class="number"><?php echo $total_classes; ?> lớp</p>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="icon-box orange"><i class="fa-solid fa-users"></i></div>
                    <div class="info">
                        <h3>Học sinh</h3>
                        <p class="number"><?php echo $total_students; ?> em</p>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="icon-box purple"><i class="fa-solid fa-database"></i></div>
                    <div class="info">
                        <h3>Câu hỏi</h3>
                        <p class="number"><?php echo $total_questions; ?> câu</p>
                    </div>
                </div>
            </div>

            <div class="content-split" style="margin-top: 25px;">
                <div class="left-panel" style="flex: 2;">
                    <div class="card chart-container" style="height: 100%;">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-chart-simple"></i> Thống kê dữ liệu</h3>
                        </div>
                        <canvas id="myChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>

                <div class="right-panel" style="flex: 1;">
                    <div class="card recent-list">
                        <div class="card-header">
                            <h3><i class="fa-solid fa-clock-rotate-left"></i> Vừa tạo gần đây</h3>
                            <a href="exams.php">Xem tất cả</a>
                        </div>
                        <ul>
                            <?php if ($recent_exams->num_rows > 0): ?>
                                <?php while($exam = $recent_exams->fetch_assoc()): ?>
                                    <li>
                                        <div class="exam-icon"><i class="fa-solid fa-file-pen"></i></div>
                                        <div class="exam-info">
                                            <span class="title"><?php echo htmlspecialchars($exam['title']); ?></span>
                                            <span class="date"><?php echo date('H:i d/m', strtotime($exam['created_at'])); ?></span>
                                        </div>
                                        <span class="status-dot <?php echo ($exam['status'] == 1) ? 'active' : ''; ?>"></span>
                                    </li>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <li style="text-align: center; color: #999;">Chưa có hoạt động nào.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-banner">
                <i class="fa-solid fa-shield-halved"></i> Hệ thống thi trắc nghiệm trực tuyến - Bảo mật & An toàn
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Đề thi', 'Lớp học', 'Học sinh', 'Câu hỏi'],
                datasets: [{
                    label: 'Số lượng',
                    data: [<?php echo $total_exams; ?>, <?php echo $total_classes; ?>, <?php echo $total_students; ?>, <?php echo $total_questions; ?>],
                    backgroundColor: ['#36A2EB', '#4BC0C0', '#FF9F40', '#9966FF'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</body>
</html>