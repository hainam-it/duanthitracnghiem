<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách bài tập
$sql = "SELECT * FROM assignments ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách Bài tập</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container">
        <?php $page = 'exercises'; include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="page-header">
                <div class="title-section">
                    <h2>Bài tập về nhà</h2>
                    <p>
                        <?php if($_SESSION['role'] == 'student'): ?>
                            Hoàn thành bài tập đúng hạn nhé!
                        <?php else: ?>
                            Quản lý giao bài tập cho lớp.
                        <?php endif; ?>
                    </p>
                </div>
                
                <?php if($_SESSION['role'] != 'student'): ?>
                    <a href="create_exercise.php" class="btn-create">
                        <i class="fa-solid fa-upload"></i> Giao bài mới
                    </a>
                <?php endif; ?>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên bài tập</th>
                            <th>File đề bài</th>
                            <th>Hạn nộp</th>
                            <th>Trạng thái / Thao tác</th> </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php $stt = 1; while($row = $result->fetch_assoc()): ?>
                                
                                <?php
                                    // --- LOGIC KIỂM TRA ĐÃ NỘP BÀI CHƯA ---
                                    $assignment_id = $row['id'];
                                    $check_sql = "SELECT * FROM assignment_submissions WHERE assignment_id = $assignment_id AND user_id = $user_id";
                                    $check_res = $conn->query($check_sql);
                                    $submission = $check_res->fetch_assoc();
                                    $is_submitted = ($check_res->num_rows > 0);
                                ?>

                                <tr>
                                    <td><?php echo $stt++; ?></td>
                                    <td>
                                        <div style="font-weight: 600; color: #4667d2ff;"><?php echo htmlspecialchars($row['title']); ?></div>
                                        <div style="font-size: 12px; color: #888;"><?php echo htmlspecialchars($row['description']); ?></div>
                                    </td>
                                    <td>
                                        <?php if($row['file_path']): ?>
                                            <a href="<?php echo $row['file_path']; ?>" target="_blank" class="badge" style="background:#f0f2f5; color:#333; text-decoration:none;">
                                                <i class="fa-solid fa-download"></i> Tải đề
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #ccc; font-size:12px;">Không có file</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            $deadline = strtotime($row['deadline']);
                                            $now = time();
                                            // Logic hiển thị hạn nộp
                                            if ($now > $deadline) {
                                                echo '<span style="color: red; font-weight:bold; font-size:13px;">' . date('H:i d/m', $deadline) . ' (Hết hạn)</span>';
                                            } else {
                                                echo '<span style="color: green; font-size:13px;">' . date('H:i d/m', $deadline) . '</span>';
                                            }
                                        ?>
                                    </td>
                                    
                                    <td>
                                        <?php if($_SESSION['role'] == 'student'): ?>
                                            
                                            <?php if($is_submitted): ?>
                                                <div style="display:flex; flex-direction:column; gap:5px;">
                                                    <span class="badge success">
                                                        <i class="fa-solid fa-check"></i> Đã nộp
                                                    </span>
                                                    <span style="font-size: 11px; color: #888;">
                                                        Lúc: <?php echo date('H:i d/m', strtotime($submission['submitted_at'])); ?>
                                                    </span>
                                                    <a href="submit_exercise.php?id=<?php echo $row['id']; ?>" style="font-size: 12px; color: #1e88e5;">
                                                        Nộp lại?
                                                    </a>
                                                </div>

                                            <?php else: ?>
                                                <?php if($now > $deadline): ?>
                                                    <span class="badge danger"><i class="fa-solid fa-ban"></i> Đã đóng</span>
                                                <?php else: ?>
                                                    <a href="submit_exercise.php?id=<?php echo $row['id']; ?>" class="btn-primary" 
                                                       style="padding: 6px 12px; font-size: 13px; text-decoration: none;">
                                                        <i class="fa-solid fa-cloud-arrow-up"></i> Nộp bài
                                                    </a>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <a href="view_submissions.php?id=<?php echo $row['id']; ?>" class="btn-action view" title="Xem bài nộp">
                                                <i class="fa-solid fa-users-viewfinder"></i>
                                            </a>
                                            <a href="delete_exercise.php?id=<?php echo $row['id']; ?>" class="btn-action delete" title="Xóa"
                                               onclick="return confirm('Xóa bài tập này?');">
                                               <i class="fa-solid fa-trash"></i>
                                            </a>
                                        <?php endif; ?>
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