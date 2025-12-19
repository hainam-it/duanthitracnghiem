<?php
session_start();
include 'includes/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách đề thi từ CSDL (Mới nhất lên đầu)
$sql = "SELECT * FROM exams ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đề thi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php 
        $page = 'exams'; // Khai báo đây là trang Exams
        include 'includes/sidebar.php'; 
        ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Danh sách đề thi</h2>
                    <p>Quản lý tất cả bài kiểm tra của bạn</p>
                </div>
                <a href="create_exam.php" class="btn-create">
                    <i class="fa-solid fa-plus"></i> Tạo đề thi
                </a>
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
                                    <td><?php echo $stt++; ?></td>
                                    <td style="font-weight: 600; color: #1a2c5b;">
                                        <?php echo htmlspecialchars($row['title']); ?>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?>
                                    </td>
                                    <td>
                                <a href="toggle_status.php?id=<?php echo $row['id']; ?>" style="text-decoration: none;">
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge success">
                                    <i class="fa-solid fa-unlock"></i> Đang mở
                                    </span>
                                <?php else: ?>
                                    <span class="badge danger">
                                    <i class="fa-solid fa-lock"></i> Đã đóng
                                    </span>
                                    <?php endif; ?>
                                </a>
</td>
                                    <td>
                                        <a href="exam_detail.php?id=<?php echo $row['id']; ?>" class="btn-action view" title="Soạn câu hỏi">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
    
                                        <a href="delete_exam.php?id=<?php echo $row['id']; ?>" class="btn-action delete" title="Xóa" 
                                            onclick="return confirm('CẢNH BÁO: Xóa đề thi sẽ xóa hết câu hỏi bên trong. Bạn chắc chắn chứ?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 20px;">
                                    Chưa có đề thi nào. Hãy tạo mới!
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