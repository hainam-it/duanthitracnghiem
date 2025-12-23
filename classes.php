<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách lớp + Đếm số học sinh trong lớp đó
// Kỹ thuật LEFT JOIN để đếm
$sql = "SELECT c.*, COUNT(u.id) as student_count 
        FROM classes c 
        LEFT JOIN users u ON c.id = u.class_id 
        GROUP BY c.id 
        ORDER BY c.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Lớp học</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'classes'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Danh sách Lớp học</h2>
                    <p>Quản lý các lớp và sĩ số học sinh</p>
                </div>
                <a href="create_class.php" class="btn-create">
                    <i class="fa-solid fa-plus"></i> Thêm lớp mới
                </a>
            </div>

            <div class="dashboard-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="card" style="align-items: flex-start; height: auto; padding: 20px;">
                            <div style="display:flex; justify-content:space-between; width:100%;">
                                <div class="icon-box green" style="width: 50px; height: 50px; font-size: 20px;">
                                    <i class="fa-solid fa-users-rectangle"></i>
                                </div>
                                <a href="delete_class.php?id=<?php echo $row['id']; ?>" 
                                   class="btn-delete-mini" 
                                   onclick="return confirm('Xóa lớp này sẽ khiến học sinh trong lớp bị mất lớp. Tiếp tục?');">
                                   <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                            
                            <h3 style="font-size: 18px; margin-top: 10px;"><?php echo htmlspecialchars($row['class_name']); ?></h3>
                            <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
                                Sĩ số: <strong><?php echo $row['student_count']; ?></strong> học sinh
                            </p>
                            
                            <a href="class_detail.php?id=<?php echo $row['id']; ?>" class="btn-primary" style="width: 100%; text-align: center; font-size: 13px;">
                            Xem chi tiết lớp
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="margin-left: 20px; color: #666;">Chưa có lớp học nào.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>