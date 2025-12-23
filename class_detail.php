<?php
session_start();
include 'includes/db.php';

if (!isset($_GET['id'])) { header("Location: classes.php"); exit(); }
$class_id = $_GET['id'];

// 1. Lấy thông tin lớp
$class_info = $conn->query("SELECT * FROM classes WHERE id = $class_id")->fetch_assoc();

// 2. Lấy danh sách Học sinh
$students = $conn->query("SELECT * FROM users WHERE class_id = $class_id AND role = 'student'");

// 3. Lấy Đề thi của lớp này
$exams = $conn->query("SELECT * FROM exams WHERE class_id = $class_id ORDER BY created_at DESC");

// 4. Lấy Bài tập của lớp này
$assignments = $conn->query("SELECT * FROM assignments WHERE class_id = $class_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lớp: <?php echo htmlspecialchars($class_info['class_name']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* CSS riêng cho trang này */
        .section-title { font-size: 16px; font-weight: bold; color: #1a2c5b; margin: 25px 0 15px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #eee; padding-bottom: 5px; }
        .mini-list { list-style: none; }
        .mini-list li { background: white; padding: 15px; margin-bottom: 10px; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 5px rgba(0,0,0,0.03); }
        .mini-list li:hover { transform: translateX(5px); transition: 0.2s; }
        .tag { padding: 4px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .tag.exam { background: #e3f2fd; color: #1565c0; }
        .tag.hw { background: #f3e5f5; color: #7b1fa2; }
    </style>
</head>
<body>
    <div class="container">
        <?php $page = 'classes'; include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2><i class="fa-solid fa-chalkboard-user"></i> <?php echo htmlspecialchars($class_info['class_name']); ?></h2>
                    <p>Chi tiết hoạt động của lớp</p>
                </div>
                <a href="classes.php" class="btn-create" style="background:#888;">Quay lại</a>
            </div>

            <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; gap: 30px;">
                
                <div>
                    <div class="section-title"><i class="fa-solid fa-users"></i> Danh sách Học sinh (<?php echo $students->num_rows; ?>)</div>
                    <ul class="mini-list">
                        <?php if($students->num_rows > 0): ?>
                            <?php while($st = $students->fetch_assoc()): ?>
                                <li>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <img src="images/<?php echo $st['avatar']; ?>" style="width:35px; height:35px; border-radius:50%;">
                                        <b><?php echo htmlspecialchars($st['fullname']); ?></b>
                                    </div>
                                    <span style="color:#888; font-size:13px;"><?php echo $st['username']; ?></span>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="color:#999; font-style:italic;">Chưa có học sinh nào.</p>
                        <?php endif; ?>
                    </ul>
                </div>

                <div>
                    <div class="section-title"><i class="fa-regular fa-file-lines"></i> Đề thi đã giao</div>
                    <ul class="mini-list">
                        <?php if($exams->num_rows > 0): ?>
                            <?php while($ex = $exams->fetch_assoc()): ?>
                                <li>
                                    <div>
                                        <span class="tag exam">Đề thi</span>
                                        <span style="margin-left:8px; font-weight:600;"><?php echo htmlspecialchars($ex['title']); ?></span>
                                    </div>
                                    <?php if($ex['status']==1): ?>
                                        <i class="fa-solid fa-unlock" style="color:green;"></i>
                                    <?php else: ?>
                                        <i class="fa-solid fa-lock" style="color:red;"></i>
                                    <?php endif; ?>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="color:#999; font-style:italic;">Chưa có đề thi nào cho lớp này.</p>
                        <?php endif; ?>
                    </ul>

                    <div class="section-title" style="margin-top: 30px;"><i class="fa-solid fa-book"></i> Bài tập về nhà</div>
                    <ul class="mini-list">
                        <?php if($assignments->num_rows > 0): ?>
                            <?php while($hw = $assignments->fetch_assoc()): ?>
                                <li>
                                    <div>
                                        <span class="tag hw">Bài tập</span>
                                        <span style="margin-left:8px; font-weight:600;"><?php echo htmlspecialchars($hw['title']); ?></span>
                                    </div>
                                    <span style="font-size:12px; color:#888;">
                                        Hạn: <?php echo date('d/m', strtotime($hw['deadline'])); ?>
                                    </span>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p style="color:#999; font-style:italic;">Chưa giao bài tập nào.</p>
                        <?php endif; ?>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</body>
</html>