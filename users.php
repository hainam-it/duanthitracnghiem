<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Lấy danh sách user và tên lớp tương ứng
$sql = "SELECT u.*, c.class_name 
        FROM users u 
        LEFT JOIN classes c ON u.class_id = c.id 
        ORDER BY u.role ASC, u.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'users'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Danh sách Giáo viên & Học sinh</h2>
                    <p>Quản lý tài khoản và phân lớp</p>
                </div>
                <a href="create_user.php" class="btn-create">
                    <i class="fa-solid fa-user-plus"></i> Thêm tài khoản
                </a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Avatar</th>
                            <th>Họ và tên</th>
                            <th>Tài khoản</th>
                            <th>Vai trò</th>
                            <th>Lớp</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <img src="images/<?php echo $row['avatar']; ?>" 
                                             style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
                                    </td>
                                    <td style="font-weight:bold; color: #4667d2ff;">
                                        <?php echo htmlspecialchars($row['fullname']); ?>
                                        <div style="font-size:12px; color: #9897abff; font-weight:normal;">
                                            <?php echo htmlspecialchars($row['email']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td>
                                        <?php if($row['role'] == 'admin'): ?>
                                            <span class="badge" style="background:#333; color:white;">Admin</span>
                                        <?php elseif($row['role'] == 'teacher'): ?>
                                            <span class="badge success">Giáo viên</span>
                                        <?php else: ?>
                                            <span class="badge" style="background:#e3f2fd; color:#5c71a4ff;">Học sinh</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo $row['class_name'] ? $row['class_name'] : '-'; ?>
                                    </td>
                                    <td>
                                        <?php if($row['username'] != 'admin'): // Không cho xóa admin chính ?>
                                            <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
                                               class="btn-action delete"
                                               onclick="return confirm('Xóa tài khoản này?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>