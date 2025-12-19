<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách bài tập, sắp xếp hạn nộp gần nhất lên đầu
$sql = "SELECT * FROM assignments ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Bài tập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php $page = 'exercises'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Danh sách Bài tập về nhà</h2>
                    <p>Quản lý bài tập và file đính kèm</p>
                </div>
                <a href="create_exercise.php" class="btn-create">
                    <i class="fa-solid fa-upload"></i> Giao bài tập mới
                </a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên bài tập</th>
                            <th>File đề bài</th>
                            <th>Hạn nộp</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $stt = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $stt++; ?></td>
                                    <td>
                                        <div style="font-weight: 600; color: #1a2c5b;"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <div style="font-size: 12px; color: #888;"><?php echo htmlspecialchars($row['description']); ?></div>
                                    </td>
                                    <td>
                                        <?php if($row['file_path']): ?>
                                            <a href="<?php echo $row['file_path']; ?>" target="_blank" class="badge success" style="text-decoration:none;">
                                                <i class="fa-solid fa-download"></i> Tải đề
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #ccc;">Không có file</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            $deadline = strtotime($row['deadline']);
                                            $now = time();
                                            // Nếu quá hạn thì hiện màu đỏ, chưa quá hạn hiện màu xanh
                                            if ($now > $deadline) {
                                                echo '<span style="color: red; font-weight:bold;">' . date('H:i d/m/Y', $deadline) . ' (Đã hết hạn)</span>';
                                            } else {
                                                echo '<span style="color: green;">' . date('H:i d/m/Y', $deadline) . '</span>';
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="#" class="btn-action view" title="Xem bài nộp của HS"><i class="fa-solid fa-users-viewfinder"></i></a>
                                        <a href="delete_exercise.php?id=<?php echo $row['id']; ?>" 
                                           class="btn-action delete" title="Xóa"
                                           onclick="return confirm('Bạn chắc chắn muốn xóa bài tập này?');">
                                           <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align:center; padding: 20px;">Chưa có bài tập nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>