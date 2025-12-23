<?php
session_start();
include 'includes/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách đề thi (Mới nhất lên đầu)
$sql = "SELECT * FROM exams ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Đề thi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php 
        $page = 'exams'; 
        include 'includes/sidebar.php'; 
        ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Danh sách đề thi</h2>
                    <p>
                        <?php if($_SESSION['role'] == 'student'): ?>
                            Chọn đề thi đang mở để bắt đầu làm bài.
                        <?php else: ?>
                            Quản lý các bài kiểm tra của bạn.
                        <?php endif; ?>
                    </p>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <a href="import_exam.php" class="btn-create" style="background: #27ae60;">
                        <i class="fa-solid fa-file-word"></i> Nhập từ Word
                    </a>
                    <a href="create_exam.php" class="btn-create">
                        <i class="fa-solid fa-plus"></i> Tạo thủ công
                    </a>
</div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên đề thi</th>
                            <th>Ngày tạo</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $stt = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:bold; color:#9ca3af; text-align:center;">
                                        <?php echo str_pad($stt++, 2, '0', STR_PAD_LEFT); ?>
                                    </td>

                                    <td>
                                        <span class="exam-title"><?php echo htmlspecialchars($row['title']); ?></span>
                                        <span class="exam-id">ID: #<?php echo $row['id']; ?></span>
                                    </td>

                                    <td>
                                        <div class="date-info">
                                            <i class="fa-regular fa-calendar-days"></i>
                                            <?php echo date('d/m/Y', strtotime($row['created_at'])); ?>
                                            <span style="font-size:12px; opacity:0.7; margin-left:5px;">
                                                (<?php echo date('H:i', strtotime($row['created_at'])); ?>)
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="toggle_status.php?id=<?php echo $row['id']; ?>">
                                            <?php if($row['status'] == 1): ?>
                                                <span class="badge success"><i class="fa-solid fa-circle-check"></i> Đang mở</span>
                                            <?php else: ?>
                                                <span class="badge danger"><i class="fa-solid fa-lock"></i> Đã đóng</span>
                                            <?php endif; ?>
                                        </a>
                                    </td>
                                            
                                    <td>
                                        <?php if ($_SESSION['role'] != 'student'): ?>
                                            <div style="display: flex;">
                                                <a href="exam_detail.php?id=<?php echo $row['id']; ?>" class="btn-action view" title="Sửa đề thi">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                                <a href="delete_exam.php?id=<?php echo $row['id']; ?>" class="btn-action delete" title="Xóa đề thi" 
                                                   onclick="return confirm('Bạn có chắc chắn muốn xóa không?');">
                                                    <i class="fa-solid fa-trash"></i>
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <?php if($row['status'] == 1): ?>
                                                <a href="take_exam.php?id=<?php echo $row['id']; ?>" class="btn-take-exam">
                                                    <i class="fa-solid fa-play"></i> Làm bài
                                                </a>
                                            <?php else: ?>
                                                <span style="color:#9ca3af; font-size:13px; font-style:italic;">
                                                    <i class="fa-solid fa-ban"></i> Chưa mở
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png">
                                    <p>Chưa có đề thi nào được tạo.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                                    </table>
            </div>
        </div>
    </div>
</body>
</html>